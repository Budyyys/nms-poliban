<?php

namespace App\Http\Controllers\Management;

use App\Models\Building;
use App\Models\DeviceLog;
use App\Models\NetworkStatistic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Ticket;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        $data = $this->getRealtimeData();

        $devices = Device::with(['building', 'latestStatistic'])->paginate(8);

        $publicReports = Ticket::where('status', 'open')
            ->whereDate('created_at', today())
            ->latest()
            ->paginate(8, ['*'], 'reports_page');

        return view('dashboard', array_merge($data, [
            'devices'       => $devices,
            'publicReports' => $publicReports,
        ]));
    }

    // ini adalah fungsi stream() yang sebelumnya digunakan untuk streaming data real-time ke dashboard. Namun, karena beberapa perangkat mungkin tidak mendukung SSE (Server-Sent Events), fitur ini dinonaktifkan sementara.
    // {
    //     session_write_close();

    //     $response = new StreamedResponse(function () {
    //         set_time_limit(0);

    //         while (ob_get_level() > 0) {
    //             ob_end_flush();
    //         }
    //         ob_implicit_flush(true);

    //         $maxIterations = 60; // 60 x 5 detik = 5 menit
    //         $i = 0;

    //         while ($i < $maxIterations) {
    //             if (connection_aborted()) {
    //                 break;
    //             }

    //             $data = $this->getRealtimeData();

    //             echo "event: dashboard-update\n";
    //             echo 'data: ' . json_encode($data) . "\n\n";

    //             // Dorong sisa memori langsung ke jaringan klien
    //             flush();

    //             sleep(5);
    //             $i++;
    //         }
    //     });

    //     $response->headers->set('Content-Type', 'text/event-stream');
    //     $response->headers->set('Cache-Control', 'no-cache');
    //     $response->headers->set('X-Accel-Buffering', 'no');
    //     $response->headers->set('Connection', 'keep-alive');

    //     return $response;
    // }

    private function getRealtimeData(): array
    {
        /*
        |--------------------------------------------------------------------------
        | CARD DASHBOARD
        |--------------------------------------------------------------------------
        */
        $latestStatistics = NetworkStatistic::query()
            ->selectRaw('device_id, MAX(id) as latest_id')
            ->groupBy('device_id');

        $statistics = NetworkStatistic::whereIn(
            'id',
            $latestStatistics->pluck('latest_id')
        )->get();

        $bandwidth  = $statistics->sum('download_bps');
        $traffic    = $statistics->sum('upload_bps');
        $packetLoss = round($statistics->avg('packet_loss'), 2);
        $latency    = round($statistics->avg('latency'), 2);
        $totalUsers = $statistics->max('active_users') ?? 0;

        /*
        |--------------------------------------------------------------------------
        | LOG NOTIFIKASI
        |--------------------------------------------------------------------------
        */
        $logs = DeviceLog::with(['device.building'])
            ->whereDate('created_at', today())
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($log) {
                return [
                    'building' => $log->device?->building?->nama_bangunan ?? '-',
                    'device'   => $log->device?->nama_device ?? $log->device?->hostname ?? '-',
                    'status'   => $log->status,
                    'time'     => $log->created_at->format('H.i'),
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | CHART TRAFFIC HARI INI (per 5 menit)
        |--------------------------------------------------------------------------
        */
        $trafficChart = NetworkStatistic::selectRaw("
                (HOUR(created_at) * 12 + FLOOR(MINUTE(created_at) / 5)) as slot,
                device_id,
                AVG(download_bps) as avg_download,
                AVG(upload_bps) as avg_upload
            ")
            ->whereDate('created_at', today())
            ->groupBy('slot', 'device_id')
            ->get()
            ->groupBy('slot')
            ->map(function ($rows, $slot) {
                return [
                    'slot'     => (int) $slot,
                    'download' => $rows->sum('avg_download'),
                    'upload'   => $rows->sum('avg_upload'),
                ];
            })
            ->sortBy('slot')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | TOP 5 GEDUNG DENGAN LAPORAN TERBANYAK (BULAN INI)
        |--------------------------------------------------------------------------
        */
        $topReportedBuildings = Ticket::select('building_id')
            ->selectRaw('COUNT(*) as total')
            ->whereNotNull('building_id')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('building_id')
            ->orderByDesc('total')
            ->with('building')
            ->take(5)
            ->get()
            ->map(function ($row) {
                return [
                    'name'  => $row->building?->nama_bangunan ?? '-',
                    'total' => (int) $row->total,
                ];
            });

        return [
            'bandwidth'            => $bandwidth,
            'traffic'              => $traffic,
            'packetLoss'           => $packetLoss,
            'latency'              => $latency,
            'totalUsers'           => $totalUsers,
            'logs'                 => $logs,
            'trafficChart'         => $trafficChart,
            'topReportedBuildings' => $topReportedBuildings,
        ];
    }
}