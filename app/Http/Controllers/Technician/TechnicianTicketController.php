<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketWork;
use App\Models\TicketHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TechnicianTicketController extends Controller
{
    public function index()
{
    $technicianId = Auth::id();

    $tickets = Ticket::query()
        ->select('tickets.*')
        ->with([
            'building',
            'device',
            'user',
            'assignment',
            'work',
            'escalation'
        ])
        // Join dipakai HANYA untuk menghitung priority_weight di level SQL,
        // supaya urutan "Prioritas di atas" berlaku across SEMUA data teknisi
        // ini, bukan cuma di dalam 1 halaman pagination.
        //
        // NOTE: sesuaikan nama tabel 'ticket_assignments' / 'ticket_escalations'
        // di bawah kalau nama tabel asli kamu beda.
        ->leftJoin('ticket_assignments', 'tickets.id', '=', 'ticket_assignments.ticket_id')
        ->leftJoin('ticket_escalations', 'tickets.id', '=', 'ticket_escalations.ticket_id')
        ->selectRaw("
            CASE
                WHEN ticket_escalations.id IS NOT NULL THEN 3
                WHEN ticket_assignments.assigned_at IS NOT NULL
                     AND CEIL(TIMESTAMPDIFF(HOUR, ticket_assignments.assigned_at, NOW()) / 24) > 3 THEN 2
                WHEN ticket_assignments.assigned_at IS NOT NULL
                     AND CEIL(TIMESTAMPDIFF(HOUR, ticket_assignments.assigned_at, NOW()) / 24) >= 1 THEN 1
                ELSE 0
            END as priority_weight
        ")
        ->whereHas('assignment', function ($query) use ($technicianId) {
            $query->where('technician_id', $technicianId);
        })
        ->orderByDesc('priority_weight')   // Prioritas(3) > Tinggi(2) > Sedang(1) > Rendah(0)
        ->orderByDesc('tickets.created_at') // tie-breaker, sama seperti latest() sebelumnya
        ->paginate(10);

        $stats = [
            'total' => Ticket::whereHas('assignment', function ($query) use ($technicianId) {
                $query->where('technician_id', $technicianId);
            })->count(),

            'waiting' => Ticket::whereHas('assignment', function ($query) use ($technicianId) {
                $query->where('technician_id', $technicianId);
            })
            ->whereIn('status', [
                'open',
                'assigned'
            ])
            ->count(),

            'in_progress' => Ticket::whereHas('assignment', function ($query) use ($technicianId) {
                $query->where('technician_id', $technicianId);
            })
            ->where('status', 'in_progress')
            ->count(),

            'waiting_approval' => Ticket::whereHas('assignment', function ($query) use ($technicianId) {
                $query->where('technician_id', $technicianId);
            })
            ->where('status', 'waiting_approval')
            ->count(),

            'closed' => Ticket::whereHas('assignment', function ($query) use ($technicianId) {
                $query->where('technician_id', $technicianId);
            })
            ->where('status', 'closed')
            ->count(),
        ];

    return view(
        'technician.tickets.index',
        compact(
            'tickets',
            'stats'
        )
    );
}

public function show($id)
{
    $ticket = Ticket::with([
            'building',
            'device',
            'user',
            'assignment.technician',
            'work',
            'histories.user'
        ])
        ->whereHas('assignment', function ($query) {
            $query->where(
                'technician_id',
                Auth::id()
            );
        })
        ->findOrFail($id);

    return response()->json($ticket);
}

public function start($id)
{
    $ticket = Ticket::whereHas('assignment', function ($query) {
            $query->where(
                'technician_id',
                Auth::id()
            );
        })
        ->findOrFail($id);

    if (! in_array($ticket->status, [
        'open',
        'assigned'
    ])) {

        return back()->with(
            'error',
            'Ticket tidak dapat dikerjakan.'
        );
    }

    DB::beginTransaction();

    try {

        $ticket->update([
            'status' => 'in_progress'
        ]);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id'   => $ticket->assignment->assigned_by,
            'action'    => 'Perbaikan Dimulai',
            'notes'     => 'Teknisi mulai mengerjakan ticket.'
        ]);

        DB::commit();

        return back()->with(
            'success',
            'Perbaikan dimulai.'
        );

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with(
            'error',
            $e->getMessage()
        );
    }
}

public function finish(Request $request, $id)
{
    $ticket = Ticket::whereHas('assignment', function ($query) {
            $query->where(
                'technician_id',
                Auth::id()
            );
        })
        ->findOrFail($id);

    $request->validate([
        'work_description' => 'required|string',
    'before_photo' => 'required|mimes:jpg,jpeg,png|max:2048',
    'after_photo'  => 'required|mimes:jpg,jpeg,png|max:2048',
    ]);

    DB::beginTransaction();

    try {

        $beforePhoto = $request
            ->file('before_photo')
            ->store(
                'ticket-work',
                'public'
            );

        $afterPhoto = $request
            ->file('after_photo')
            ->store(
                'ticket-work',
                'public'
            );

        TicketWork::updateOrCreate(

            [
                'ticket_id' => $ticket->id
            ],

            [
                'technician_id'   => Auth::id(),
                'work_description'=> $request->work_description,
                'before_photo'    => $beforePhoto,
                'after_photo'     => $afterPhoto,
                'completed_at'    => now(),
            ]
        );

        $ticket->update([
            'status' => 'waiting_approval'
        ]);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id'   => $ticket->user_id,
            'action'    => 'Pekerjaan Selesai',
            'notes'     => 'Teknisi mengirim hasil pekerjaan dan menunggu persetujuan admin.'
        ]);

        $technicianName = Auth::user()->name ?? '-';
$buildingName   = $ticket->building->nama_bangunan ?? $ticket->building->name ?? '-';
$deviceName     = $ticket->device->nama_device ?? '-';

\App\Services\TicketService::send(
    "✅ <b>Pekerjaan Ticket Selesai</b>\n\n" .
    "No. Tiket: <b>{$ticket->ticket_number}</b>\n" .
    "Teknisi: <b>{$technicianName}</b>\n" .
    "Gedung: {$buildingName}\n" .
    "Perangkat: {$deviceName}\n" .
    "Lokasi: " . ($ticket->location ?? '-') . "\n" .
    "Deskripsi Laporan: " . Str::limit($ticket->description, 100) . "\n" .
    "Pengerjaan: " . Str::limit($request->work_description, 150) . "\n\n" .
    "📌 <b>Status:</b> Menunggu validasi admin."
);
        DB::commit();

        return redirect()
            ->route('technician.tickets.index')
            ->with(
                'success',
                'Bukti pekerjaan berhasil dikirim.'
            );

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with(
            'error',
            $e->getMessage()
        );
    }
}
}