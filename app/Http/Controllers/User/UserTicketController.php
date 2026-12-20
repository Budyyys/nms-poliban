<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Device;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class UserTicketController extends Controller
{
    public function index(Request $request)
    {
        $buildingsRaw = Building::with('devices')->orderBy('nama_bangunan')->get();

        $buildings = $buildingsRaw->map(function ($building) {
                $devices       = $building->devices;
                $totalDevice   = $devices->count();
                $onlineDevice  = $devices->where('status', 'up')->count();
                $offlineDevice = $totalDevice - $onlineDevice;

                if ($totalDevice == 0) {
                    $status = 'mati';
                } elseif ($onlineDevice > $offlineDevice) {
                    $status = 'lancar';
                } elseif ($offlineDevice > $onlineDevice) {
                    $status = 'mati';
                } else {
                    $status = 'bermasalah'; // seri
                }

                $building->derived_status = $status;
                return $building;
            })
            // Hanya tampilkan gedung yang sedang bermasalah/mati — gedung 'lancar' tidak perlu dilaporkan
            ->whereIn('derived_status', ['bermasalah', 'mati'])
            ->values();

        // Perangkat yang statusnya down/mati saja
        $devices = Device::where('status', '!=', 'up')
            ->with('building')
            ->orderBy('nama_device')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Batasi 1 Router Hanya Boleh 1 Laporan Aktif
        |--------------------------------------------------------------------------
        |
        | Tandai perangkat yang sudah punya laporan aktif (status 'open' atau
        | 'assigned') supaya form pelaporan bisa menonaktifkan/memberi label
        | pada perangkat tsb. Pengecekan KERAS tetap dilakukan di store().
        */
        $devicesWithActiveReport = Ticket::whereIn('status', ['open', 'assigned'])
            ->pluck('device_id')
            ->unique();

        $devices = $devices->map(function ($device) use ($devicesWithActiveReport) {
            $device->has_active_report = $devicesWithActiveReport->contains($device->id);
            return $device;
        });

        // ── Filter status (tab) & pencarian dilakukan di query, bukan di JS,
        //    supaya pagination mengikuti jumlah data HASIL FILTER, bukan semua data ──
        $statusFilter = trim((string) $request->get('status', ''));
        $search       = trim((string) $request->get('search', ''));

        $ticketsQuery = Ticket::with(['building', 'device'])
            ->where('user_id', Auth::id());

        if ($statusFilter !== '') {
            $statuses = array_filter(array_map('trim', explode(',', $statusFilter)));
            if (!empty($statuses)) {
                $ticketsQuery->whereIn('status', $statuses);
            }
        }

        if ($search !== '') {
            $ticketsQuery->where(function ($q) use ($search) {
                $q->whereHas('building', function ($q2) use ($search) {
                        $q2->where('nama_bangunan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('device', function ($q2) use ($search) {
                        $q2->where('nama_device', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignment.admin', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignment.technician', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $tickets = $ticketsQuery->latest()
            ->paginate(5)
            ->withQueryString();

        return view(
            'user.tickets.index',
            compact(
                'buildings',
                'devices',
                'tickets',
                'statusFilter',
                'search'
            )
        );
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'user') {
        abort(403, 'Anda tidak diizinkan mengakses fitur ini.');
        }
        $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'device_id'   => 'required|exists:devices,id',
            'location'    => 'required|string|max:255',
            'description' => 'required|string',
            'attachment'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Batasi maksimal 2 tiket aktif per hari per user
        $activeTicketsToday = Ticket::where('user_id', Auth::id())
            ->whereDate('created_at', today())
            ->whereNotIn('status', ['closed', 'rejected'])
            ->count();

        if ($activeTicketsToday >= 2) {
            return redirect()
                ->route('user.tickets.index')
                ->with(
                    'error',
                    'Anda sudah mencapai batas maksimal 2 laporan aktif hari ini. Silakan coba lagi besok atau tunggu laporan sebelumnya selesai diproses.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Batasi 1 Router Hanya Boleh 1 Laporan Aktif
        |--------------------------------------------------------------------------
        |
        | Satu perangkat/router (device_id) hanya boleh punya SATU laporan yang
        | masih aktif (status 'open' atau 'assigned' — belum mulai dikerjakan
        | teknisi) di waktu yang sama. Kalau sudah ada, laporan baru untuk
        | device yang sama ditolak keras supaya tidak terjadi laporan duplikat
        | untuk masalah yang sama.
        |
        | NOTE: sengaja tidak termasuk 'in_progress'/'waiting_approval' di sini
        | karena sesuai keputusan: begitu laporan sudah mulai dikerjakan
        | (in_progress), device tsb dianggap tidak lagi "menunggu" sehingga
        | tidak diblokir oleh rule ini.
        */
        $hasActiveReportForDevice = Ticket::where('device_id', $request->device_id)
            ->whereIn('status', ['open', 'assigned'])
            ->exists();

        if ($hasActiveReportForDevice) {
            return redirect()
                ->route('user.tickets.index')
                ->withInput()
                ->with(
                    'error',
                    'Perangkat ini sudah memiliki laporan aktif yang sedang menunggu/diproses. Silakan tunggu laporan sebelumnya selesai sebelum membuat laporan baru.'
                );
        }

        $attachment = null;

        if ($request->hasFile('attachment')) {
            $attachment = $request
                ->file('attachment')
                ->store('tickets', 'public');
        }

        $ticket = Ticket::create([
            'ticket_number' => $this->generateTicketNumber(),
            'building_id'   => $request->building_id,
            'device_id'     => $request->device_id,
            'user_id'       => Auth::id(),
            'location'      => $request->location,
            'description'   => $request->description,
            'attachment'    => $attachment,
            'status'        => 'open',
        ]);

        $ticket->load([
            'user',
            'building',
            'device'
        ]);

$this->sendTelegramNotification($ticket);

        return redirect()
            ->route('user.tickets.index')
            ->with(
                'success',
                'Laporan berhasil dikirim.'
            );
    }

    public function show(Ticket $ticket)
    {
        abort_if($ticket->user_id !== Auth::id(), 403);

        $ticket->load(['building', 'device', 'histories', 'assignment.technician', 'assignment.admin', 'work']);

        return response()->json($ticket);
    }

    private function sendTelegramNotification(Ticket $ticket)
{
    try {
        $token  = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        $message = "
        🚨 *LAPORAN BARU*

        🎫 Ticket : {$ticket->ticket_number}
        👤 Pelapor : {$ticket->user->name}
        🏢 Gedung : {$ticket->building->nama_bangunan}
        💻 Perangkat : {$ticket->device->nama_device}
        📍 Lokasi : {$ticket->location}

        📝 Deskripsi:
        {$ticket->description}

        🕒 " . now()->format('d-m-Y H:i:s');

        Http::post(
            "https://api.telegram.org/bot{$token}/sendMessage",
            [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]
        );
    } catch (\Exception $e) {
        Log::error('Telegram Error : '.$e->getMessage());
    }
}

    private function generateTicketNumber()
    {
        return 'TCK-' . now()->format('YmdHis');
    }
}