<?php

namespace App\Http\Controllers\HeadNetwork;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\TicketEscalation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HeadNetworkEscalationController extends Controller
{
    public static function escalationBaseQuery()
    {
        return Ticket::whereIn('status', [
                'assigned',
                'in_progress'
            ])
            ->whereDoesntHave('replacementRequests', function ($q) {
                $q->whereIn('status', ['pending', 'approved']);
            })
            ->where('created_at', '<=', Carbon::now()->subDays(3));
    }

    /**
     * Laporan Eskalasi Tiket
     */
    public function index(Request $request)
    {
        $query = self::escalationBaseQuery()
            ->with([
                'user',
                'building',
                'device.deviceType',
                'assignment.technician'
            ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('building', function ($q) use ($search) {
                        $q->where('nama_bangunan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('device', function ($q) use ($search) {
                        $q->where('nama_device', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignment.technician', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status') && $request->status != 'semua') {
            $query->where('status', $request->status);
        }

        $tickets = $query
            ->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Tambah informasi lama pengerjaan
        |--------------------------------------------------------------------------
        */

        $tickets->through(function ($ticket) {
                $ticket->days = (int) floor($ticket->created_at->diffInDays(now()));
                $ticket->estimated_days = 3;
                $ticket->overdue = max(0, $ticket->days - 3);
            return $ticket;
        });

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */

        $totalEscalation = self::escalationBaseQuery()->count();

        $assigned = self::escalationBaseQuery()
            ->where('status', 'assigned')
            ->count();

        $progress = self::escalationBaseQuery()
            ->where('status', 'in_progress')
            ->count();

        $oldest = self::escalationBaseQuery()
            ->orderBy('created_at')
            ->first();

        $oldestDays = $oldest
            ? (int) floor($oldest->created_at->diffInDays(now()))
            : 0;

        return view(
            'headnetwork.escalations.index', // sesuaikan sesuai opsi B kamu
            compact(
                'tickets',
                'totalEscalation',
                'assigned',
                'progress',
                'oldestDays'
            )
        );
    }

    /**
     * Detail Ticket
     */
    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user',
            'building',
            'device.deviceType',
            'assignment.technician',
            'work',
            'histories.user'
        ]);

        return response()->json([
            'ticket_number' => $ticket->ticket_number,
            'building' => optional($ticket->building)->nama_bangunan,
            'device' => optional($ticket->device)->nama_device,
            'device_type' => optional(optional($ticket->device)->deviceType)->nama_type,
            'user' => optional($ticket->user)->name,
            'technician' => optional($ticket->assignment)->technician?->name,
            'location' => $ticket->location,
            'description' => $ticket->description,
            'status' => $ticket->status,
            'attachment' => $ticket->attachment
                ? asset('storage/' . $ticket->attachment)
                : null,
            'before_photo' => optional($ticket->work)->before_photo
                ? asset('storage/' . $ticket->work->before_photo)
                : null,
            'after_photo' => optional($ticket->work)->after_photo
                ? asset('storage/' . $ticket->work->after_photo)
                : null,
            'created_at' => $ticket->created_at->format('d M Y H:i'),
            'days' => (int) floor($ticket->created_at->diffInDays(now())),
            'histories' => $ticket->histories
        ]);
    }

    /**
     * Buat Laporan Eskalasi (AJAX / JSON)
     */
    public function report(Request $request, Ticket $ticket)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        if (!in_array($ticket->status, ['assigned', 'in_progress'])) {
            return response()->json([
                'message' => 'Ticket tidak dapat dieskalasi.'
            ], 422);
        }

        if ($ticket->created_at->diffInDays(now()) < 3) {
            return response()->json([
                'message' => 'Ticket belum melewati estimasi.'
            ], 422);
        }

        if ($ticket->escalation) {
            return response()->json([
                'message' => 'Laporan eskalasi sudah pernah dibuat.'
            ], 422);
        }

        DB::beginTransaction();

        try {

            $daysSinceCreated = (int) floor($ticket->created_at->diffInDays(now()));
            $overdueDays = max(0, $daysSinceCreated - 3);

            TicketEscalation::create([
                'ticket_id' => $ticket->id,
                'reported_by' => Auth::id(),
                'reason' => $request->reason,
                'reported_at' => now(),
                'overdue_days' => $overdueDays
            ]);

            \App\Models\TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'action' => 'escalation',
                'notes' => 'Laporan eskalasi dibuat oleh Kepala Divisi Jaringan.'
            ]);

            $technician = optional($ticket->assignment)->technician?->name ?? '-';

            \App\Services\TicketService::send(
                "🚨 <b>Laporan Eskalasi Tiket</b>\n\n" .
                "No Tiket : <b>{$ticket->ticket_number}</b>\n" .
                "Gedung : {$ticket->building->nama_bangunan}\n" .
                "Perangkat : {$ticket->device->nama_device}\n" .
                "Teknisi : {$technician}\n" .
                "Status : " . strtoupper($ticket->status) . "\n" .
                "Durasi : " . (int) floor($ticket->created_at->diffInDays(now())) . " Hari\n\n" .
                "Alasan Eskalasi :\n" .
                $request->reason
            );

            DB::commit();

            return response()->json([
                'message' => 'Laporan eskalasi berhasil dibuat.'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
}