<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\NetworkStatistic;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class UserBuildingController extends Controller
{
    public function index(Request $request)
    {
        // 0. Tentukan rentang waktu untuk filter periode section "Gedung dengan koneksi paling cepat"
        //    (Hari ini / 7 Hari / 30 Hari). HANYA dipakai untuk Chart & kartu summary bawah,
        //    TIDAK memengaruhi List Gedung maupun Peta.
        $period = $request->get('period', 'today'); // today | 7d | 30d

        switch ($period) {
            case '7d':
                $periodStart = Carbon::now()->subDays(7);
                break;
            case '30d':
                $periodStart = Carbon::now()->subDays(30);
                break;
            default:
                $period = 'today';
                $periodStart = Carbon::today(); // mulai 00:00 hari ini
                break;
        }

        // 1. Ambil Building + Devices (relasi 'devices' yang sudah ada, tidak ada Model yang diubah)
        $buildingsRaw = Building::with('devices')->get();
        $deviceIds    = $buildingsRaw->pluck('devices')->flatten()->pluck('id');

        // 1a. Statistik "SAAT INI": baris NetworkStatistic PALING BARU per device, tanpa terikat periode.
        //     Dipakai untuk List Gedung & Peta, supaya TIDAK ikut berubah saat pill 7 Hari/30 Hari diklik.
        $latestStatsByDevice = NetworkStatistic::whereIn('device_id', $deviceIds)
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('device_id')
            ->map(fn ($stats) => $stats->take(1));

        // 1b. Statistik dalam RENTANG PERIODE terpilih ($period).
        //     Dipakai HANYA untuk Chart & kartu summary "Gedung dengan koneksi paling cepat".
        $periodStatsByDevice = NetworkStatistic::whereIn('device_id', $deviceIds)
            ->where('created_at', '>=', $periodStart)
            ->get()
            ->groupBy('device_id');

        // Helper: bentuk collection Building jadi objek siap pakai Blade, berdasarkan
        // sumber statistik ($statsByDevice) yang dioper — supaya logic-nya tidak duplikat.
        $buildMappedBuildings = function ($statsByDevice) use ($buildingsRaw) {
            return $buildingsRaw->map(function ($building) use ($statsByDevice) {
                $devices      = $building->devices;
                $totalDevice  = $devices->count();
                $onlineDevice = $devices->where('status', 'up')->count();

                // Logika Status Jaringan — berdasarkan mayoritas AP Up vs Down (selalu dari status device saat ini)
                $offlineDevice = $totalDevice - $onlineDevice;

                if ($totalDevice == 0) {
                    $status = 'mati'; // Tidak ada perangkat sama sekali
                } elseif ($onlineDevice > $offlineDevice) {
                    $status = 'lancar'; // AP Up > Down -> status Up
                } elseif ($offlineDevice > $onlineDevice) {
                    $status = 'mati'; // AP Down > Up -> status Down
                } else {
                    // ASUMSI: kalau jumlah Up == Down (seri), dianggap 'bermasalah'.
                    $status = 'bermasalah';
                }

                $download  = 0;
                $upload    = 0;
                $latencies = [];

                foreach ($devices as $device) {
                    $deviceStats = $statsByDevice->get($device->id, collect());

                    if ($deviceStats->isNotEmpty()) {
                        $download += $deviceStats->avg('download_bps') ?? 0;
                        $upload   += $deviceStats->avg('upload_bps') ?? 0;

                        $avgLatencyDevice = $deviceStats->avg('latency');
                        if (!is_null($avgLatencyDevice)) {
                            $latencies[] = $avgLatencyDevice;
                        }
                    }
                }

                $deviceNames = $devices->map(function ($d) {
                    return $d->nama_device ?? $d->name;
                })->filter()->implode(', ');

                // Wajib di-cast menjadi (object) agar Blade bisa memanggil dengan ->
                return (object) [
                    'id'             => $building->id,
                    'nama_bangunan'  => $building->nama_bangunan ?? $building->name,
                    'device_names'   => $deviceNames ?: 'Belum ada perangkat',
                    'latitude'       => $building->latitude,
                    'longitude'      => $building->longitude,
                    'status'         => $status,
                    'online_devices' => $onlineDevice,
                    'total_devices'  => $totalDevice,
                    'download_speed' => round($download / 1000000, 2),
                    'upload_speed'   => round($upload / 1000000, 2),
                    'latency'        => count($latencies)
                                        ? round(array_sum($latencies) / count($latencies), 2)
                                        : 0,
                    'updated_at'     => $building->updated_at,
                ];
            });
        };

        // Data "SAAT INI" -> dipakai List & Peta. TIDAK terpengaruh $period.
        $allMappedBuildings = $buildMappedBuildings($latestStatsByDevice);
        $filteredBuildings  = $allMappedBuildings;

        // 2. Terapkan Logika Pencarian (Search) — hanya untuk list/pagination bawah
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $filteredBuildings = $filteredBuildings->filter(function ($b) use ($search) {
                return str_contains(strtolower($b->nama_bangunan), $search);
            });
        }

        // 3. Terapkan Logika Filter Status (Lancar / Bermasalah / Semua) — hanya untuk list/pagination bawah
        if ($request->filled('status')) {
            $filterStatus = strtolower($request->status);
            $filteredBuildings = $filteredBuildings->filter(function ($b) use ($filterStatus) {
                return strtolower($b->status) === $filterStatus;
            });
        }

        // 4. Kalkulasi Kartu Statistik Atas (Global) — pakai data "SAAT INI", tanpa filter search/status/period
        $apTotal  = $allMappedBuildings->sum('total_devices');
        $apActive = $allMappedBuildings->sum('online_devices');

        $latestNetworkStat = NetworkStatistic::latest()->first();
        $activeUsers = $latestNetworkStat?->active_users ?? 0;
        $avgLatency  = round($latestNetworkStat?->latency ?? 0, 1);

        $apOffline = $apTotal - $apActive;

        // Internet Status berdasarkan MAYORITAS AP Up vs Down (konsisten dengan logic status gedung)
        if ($apTotal == 0) {
            $internetStatus = 'Problem'; // Tidak ada AP sama sekali
        } elseif ($apActive > $apOffline) {
            $internetStatus = 'Up';
        } elseif ($apOffline > $apActive) {
            $internetStatus = 'Problem'; // Mayoritas AP Down -> status Down
        } else {
            $internetStatus = 'Problem';
        }

        $stats = [
            'ap_active'       => $apActive,
            'ap_total'        => $apTotal,
            'active_users'    => $activeUsers,
            'internet_status' => $internetStatus,
            'avg_latency'     => $avgLatency,
        ];

        // 5. Data khusus PERIODE ($period) -> HANYA untuk Chart & Summary "Gedung dengan koneksi paling cepat"
        $periodMappedBuildings = $buildMappedBuildings($periodStatsByDevice);

        $topLocation = $periodMappedBuildings->sortByDesc('download_speed')->first();
        $summary = [
            'period'         => $period, // dikirim ke view kalau perlu highlight pill aktif
            'total_download' => $periodMappedBuildings->sum('download_speed'),
            'total_upload'   => $periodMappedBuildings->sum('upload_speed'),
            'top_location'   => $topLocation ? $topLocation->nama_bangunan : '-',
            'top_speed'      => $topLocation ? $topLocation->download_speed : 0,
        ];

        // Top 5 gedung dengan download_speed TERTINGGI untuk Chart, diurutkan tinggi -> rendah,
        // mengikuti $period yang dipilih.
        $chartBuildings = $periodMappedBuildings->sortByDesc('download_speed')->take(5)->values();

        // 6. Buat Paginasi Manual dari Collection (Untuk List di Bawah Peta) — data "SAAT INI" + filter search/status
        $perPage = 5; // Tampilkan 5 gedung per halaman
        $page = $request->get('page', 1);

        $paginatedBuildings = new LengthAwarePaginator(
            $filteredBuildings->forPage($page, $perPage),
            $filteredBuildings->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // 7. Kirim data ke View
        return view('user.buildings.index', [
            'buildings'      => $paginatedBuildings,  // List: data "saat ini" + filter search/status (TIDAK terpengaruh period)
            'allBuildings'   => $allMappedBuildings,   // Peta: data "saat ini", tanpa filter apapun
            'stats'          => $stats,                // Kartu atas: Global, data "saat ini"
            'summary'        => $summary,              // Kartu bawah: Global, mengikuti $period
            'chartBuildings' => $chartBuildings,        // Chart: top 5 tercepat, mengikuti $period
        ]);
    }
}