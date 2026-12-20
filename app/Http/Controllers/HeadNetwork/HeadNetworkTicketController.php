<?php

namespace App\Http\Controllers\HeadNetwork;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HeadNetworkTicketController extends Controller
{
    /**
     * Daftar tiket: waiting_approval, assigned, in_progress.
     * closed dikeluarkan total dari halaman ini.
     */
    public function index(Request $request)
    {
        $baseStatuses = ['waiting_approval', 'assigned', 'in_progress'];

        // Reuse aturan eskalasi dari HeadNetworkEscalationController
        // (assigned/in_progress, lewat 3 hari, tidak sedang proses replacement)
        $escalationIds = HeadNetworkEscalationController::escalationBaseQuery()
            ->pluck('id')
            ->toArray();

        $query = Ticket::with([
            'user',
            'building',
            'device',
            'assignment.technician',
            'work',
            'escalation'
        ])->whereIn('status', $baseStatuses);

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
                    });

            });
        }

        if ($request->filled('status')) {

            if ($request->status === 'ditinjau') {
                $query->where('status', 'waiting_approval');
            }

            if ($request->status === 'terlambat') {
                $query->whereIn('id', $escalationIds);
            }
        }

        $tickets = $query
            ->latest()
            ->paginate(7)
            ->withQueryString();

        $tickets->through(function ($ticket) use ($escalationIds) {
            $ticket->is_overdue = in_array($ticket->id, $escalationIds);

            if ($ticket->is_overdue) {
                $ticket->days = (int) floor($ticket->created_at->diffInDays(now()));
                $ticket->overdue = max(0, $ticket->days - 3);
            }

            return $ticket;
        });

        $totalTiket = Ticket::whereIn('status', $baseStatuses)->count();

        $totalPerluPersetujuan = Ticket::where('status', 'waiting_approval')->count();

        $totalTerlambat = count($escalationIds);

        return view(
            'headnetwork.tickets.index',
            compact('tickets', 'totalTiket', 'totalPerluPersetujuan', 'totalTerlambat')
        );
    }

    /**
     * Detail ticket untuk Modal Popup.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load([
            'user',
            'building',
            'device',
            'assignment.technician',
            'work',
            'histories.user'
        ]);

        return response()->json([
            'id'             => $ticket->id,
            'ticket_number'  => $ticket->ticket_number,
            'building'       => $ticket->building->nama_bangunan ?? null,
            'device'         => $ticket->device->nama_device ?? null,
            'user'           => $ticket->user->name ?? null,
            'location'       => $ticket->location,
            'description'    => $ticket->description,
            'status'         => $ticket->status,

            'attachment' => $ticket->attachment
                ? asset('storage/' . $ticket->attachment)
                : null,

            'technician_id' => optional($ticket->assignment)->technician_id,

            'technician' => optional($ticket->assignment)->technician?->name,

            'work_description' => optional($ticket->work)->work_description,

            'before_photo' => $ticket->work && $ticket->work->before_photo
                ? asset('storage/' . $ticket->work->before_photo)
                : null,

            'after_photo' => $ticket->work && $ticket->work->after_photo
                ? asset('storage/' . $ticket->work->after_photo)
                : null,

            'completed_at' => optional($ticket->work)->completed_at?->format('d M Y H:i'),

            'histories' => $ticket->histories
        ]);
    }

    /**
     * Approve hasil pekerjaan teknisi.
     */
    public function approve(Request $request, Ticket $ticket)
    {
        if ($ticket->status != 'waiting_approval') {

            return $request->expectsJson()
                ? response()->json(['message' => 'Ticket belum menunggu approval.'], 422)
                : back()->with('error', 'Ticket belum menunggu approval.');
        }

        $ticket->update(['status' => 'closed']);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'action'    => 'approved',
            'notes'     => 'Pekerjaan teknisi telah disetujui Kepala Divisi Jaringan.'
        ]);

        $technician = optional($ticket->assignment)->technician?->name ?? '-';
        $building   = $ticket->building->nama_bangunan ?? '-';

        \App\Services\TicketService::send(
            "✅ <b>Pekerjaan Tiket Disetujui</b>\n\n" .
            "No. Tiket : <b>{$ticket->ticket_number}</b>\n" .
            "Gedung : {$building}\n" .
            "Perangkat : {$ticket->device->nama_device}\n" .
            "Teknisi : <b>{$technician}</b>\n\n" .
            "Status : <b>SELESAI</b>\n" .
            "Disetujui oleh : <b>" . Auth::user()->name . "</b>"
        );

        return $request->expectsJson()
            ? response()->json(['message' => 'Pekerjaan berhasil disetujui.'])
            : back()->with('success', 'Pekerjaan berhasil disetujui.');
    }

    public function revision(Request $request, Ticket $ticket)
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        if ($ticket->status != 'waiting_approval') {

            return $request->expectsJson()
                ? response()->json(['message' => 'Ticket belum menunggu approval.'], 422)
                : back()->with('error', 'Ticket belum menunggu approval.');
        }

        $ticket->update(['status' => 'in_progress']);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'action'    => 'revision',
            'notes'     => $request->notes
        ]);

        $technician = optional($ticket->assignment)->technician?->name ?? '-';
        $building   = $ticket->building->nama_bangunan ?? '-';

        \App\Services\TicketService::send(
            "⚠️ <b>Revisi Pekerjaan Tiket</b>\n\n" .
            "No. Tiket : <b>{$ticket->ticket_number}</b>\n" .
            "Gedung : {$building}\n" .
            "Perangkat : {$ticket->device->nama_device}\n" .
            "Teknisi : <b>{$technician}</b>\n\n" .
            "Status : <b>DIKEMBALIKAN</b>\n\n" .
            "Catatan Kepala Divisi :\n" .
            "{$request->notes}"
        );

        return $request->expectsJson()
            ? response()->json(['message' => 'Pekerjaan dikembalikan ke teknisi.'])
            : back()->with('success', 'Pekerjaan dikembalikan ke teknisi.');
    }
}