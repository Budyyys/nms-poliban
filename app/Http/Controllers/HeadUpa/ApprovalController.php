<?php

namespace App\Http\Controllers\HeadUpa;

use App\Http\Controllers\Controller;
use App\Models\DeviceReplacementRequest;
use App\Models\TicketEscalation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TicketHistory;

class ApprovalController extends Controller
{
    /**
     * Daftar gabungan permohonan pergantian perangkat + eskalasi tiket
     */
    public function index(Request $request)
    {
        $requests = DeviceReplacementRequest::with([
                'ticket',
                'device',
                'requester',
                'approver'
            ])
            ->when($request->status, function ($query) use ($request) {
                $query->where(
                    'status',
                    $request->status
                );
            })
            ->latest()
            ->get()
            ->each(function ($item) {
                $item->type = 'replacement';
            });

        $escalations = TicketEscalation::with([
                'ticket.building',
                'ticket.device',
                'reporter'
            ])
            ->latest('reported_at')
            ->get()
            ->each(function ($item) {
                $item->type = 'escalation';
            });

        // Gabungkan kedua koleksi lalu urutkan berdasarkan tanggal terbaru
        $merged = $requests->concat($escalations)
            ->sortByDesc(function ($item) {
                return $item->type === 'replacement'
                    ? $item->created_at
                    : $item->reported_at;
            })
            ->values();

        // Paginasi manual karena data berasal dari 2 sumber berbeda
        $perPage = 10;
        $page = $request->get('page', 1);

        $items = new \Illuminate\Pagination\LengthAwarePaginator(
            $merged->forPage($page, $perPage)->values(),
            $merged->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Statistik gabungan (permohonan pergantian + eskalasi)
        $totalMenunggu = DeviceReplacementRequest::where('status', 'pending')->count()
            + TicketEscalation::whereIn('status', ['sent', 'reviewed'])->count();

        $totalSelesai = DeviceReplacementRequest::where('status', 'approved')->count()
            + TicketEscalation::where('status', 'escalated')->count();

        $totalDitolak = DeviceReplacementRequest::where('status', 'rejected')->count();

        return view(
            'head-upa.replacement.index',
            compact(
                'items',
                'totalMenunggu',
                'totalSelesai',
                'totalDitolak'
            )
        );
    }

    /**
     * Detail permohonan
     */
    public function show(DeviceReplacementRequest $replacementRequest)
    {
        $replacementRequest->load([
            'ticket.user',
            'device.building',
            'device.deviceType',
            'requester',
            'approver'
        ]);

        return view(
            'head-upa.replacement.show',
            compact('replacementRequest')
        );
    }

    /**
     * Approve
     */
    public function approve(
        Request $request,
        DeviceReplacementRequest $replacementRequest
    ) {

        if ($replacementRequest->status != 'pending') {

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Permohonan sudah diproses.'
                ], 422);
            }

            return back()->with(
                'error',
                'Permohonan sudah diproses.'
            );

        }


        $replacementRequest->update([

            'status' => 'approved',

            'approved_by' => Auth::id(),

            'approved_at' => now(),

        ]);


        /**
         * Simpan History Ticket
         */
        TicketHistory::create([

            'ticket_id' => $replacementRequest->ticket_id,

            'user_id' => Auth::id(),

            'action' => 'replacement_approved',

            'notes' =>
                'Permohonan pergantian perangkat disetujui Kepala UPA TIK.'

        ]);


        /**
         * Telegram Approval
         */

        $ticket = $replacementRequest->ticket;

        \App\Services\TicketService::send(

            "✅ <b>Permohonan Pergantian Disetujui</b>\n\n".

            "🎫 <b>No. Tiket</b>\n".
            $ticket->ticket_number."\n\n".

            "🏢 <b>Gedung</b>\n".
            ($ticket->building->nama_bangunan ?? '-')."\n\n".

            "💻 <b>Perangkat</b>\n".
            ($replacementRequest->device->nama_device ?? '-')."\n\n".

            "👤 <b>Disetujui Oleh</b>\n".
            Auth::user()->name."\n\n".

            "📌 Status : <b>APPROVED</b>\n\n".

            "Teknisi dapat melakukan proses pergantian perangkat."

        );


        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Permohonan berhasil disetujui.'
            ]);
        }

        return back()->with(
            'success',
            'Permohonan berhasil disetujui.'
        );
    }

    /**
     * Reject
     */
    public function reject(
        Request $request,
        DeviceReplacementRequest $replacementRequest
    ) {

        $request->validate([

            'approval_notes' =>
                'required|string|max:1000'

        ]);


        if ($replacementRequest->status != 'pending') {

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Permohonan sudah diproses.'
                ], 422);
            }

            return back()->with(
                'error',
                'Permohonan sudah diproses.'
            );

        }


        $replacementRequest->update([

            'status' => 'rejected',

            'approved_by' => Auth::id(),

            'approved_at' => now(),

            'approval_notes' =>
                $request->approval_notes

        ]);


        /**
         * Simpan History Ticket
         */
        TicketHistory::create([

            'ticket_id' => $replacementRequest->ticket_id,

            'user_id' => Auth::id(),

            'action' => 'replacement_rejected',

            'notes' =>
                'Permohonan pergantian perangkat ditolak. '.
                $request->approval_notes

        ]);


        /**
         * Telegram Reject
         */

        $ticket = $replacementRequest->ticket;


        \App\Services\TicketService::send(

            "❌ <b>Permohonan Pergantian Ditolak</b>\n\n".

            "🎫 <b>No. Tiket</b>\n".
            $ticket->ticket_number."\n\n".

            "🏢 <b>Gedung</b>\n".
            ($ticket->building->nama_bangunan ?? '-')."\n\n".

            "💻 <b>Perangkat</b>\n".
            ($replacementRequest->device->nama_device ?? '-')."\n\n".

            "👤 <b>Diproses Oleh</b>\n".
            Auth::user()->name."\n\n".

            "📝 <b>Alasan Penolakan</b>\n".
            $request->approval_notes."\n\n".

            "📌 Status : <b>REJECTED</b>"

        );


        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Permohonan berhasil ditolak.'
            ]);
        }

        return back()->with(
            'success',
            'Permohonan berhasil ditolak.'
        );
    }

    /**
     * Detail eskalasi
     */
    public function escalationShow(TicketEscalation $escalation)
    {
        $escalation->load([
            'ticket.user',
            'ticket.building',
            'ticket.device',
            'ticket.histories',
            'reporter',
        ]);

        return response()->json([
            'ticket_number' => $escalation->ticket->ticket_number,
            'building'      => optional($escalation->ticket->building)->nama_bangunan,
            'device'        => optional($escalation->ticket->device)->nama_device,
            'reported_by'   => optional($escalation->reporter)->name,
            'reason'        => $escalation->reason,
            'overdue_days'  => $escalation->overdue_days,
            'status'        => $escalation->status,
            'reported_at'   => $escalation->reported_at->format('d M Y H:i'),
            'histories'     => $escalation->ticket->histories,
        ]);
    }

    /**
     * Tandai eskalasi sudah ditinjau
     */
    public function reviewEscalation(
        Request $request,
        TicketEscalation $escalation
    ) {

        if ($escalation->status != 'sent') {

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Eskalasi ini sudah diproses sebelumnya.'
                ], 422);
            }

            return back()->with(
                'error',
                'Eskalasi ini sudah diproses sebelumnya.'
            );

        }


        $escalation->update([

            'status' => 'reviewed',

        ]);


        /**
         * Simpan History Ticket
         */
        TicketHistory::create([

            'ticket_id' => $escalation->ticket_id,

            'user_id' => Auth::id(),

            'action' => 'escalation_reviewed',

            'notes' =>
                'Laporan eskalasi ditinjau oleh Kepala UPA TIK.'

        ]);


        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Eskalasi ditandai sudah ditinjau.'
            ]);
        }

        return back()->with(
            'success',
            'Eskalasi ditandai sudah ditinjau.'
        );
    }

    /**
     * Tindak lanjuti eskalasi
     */
    public function followUpEscalation(
        Request $request,
        TicketEscalation $escalation
    ) {

        $request->validate([

            'followup_notes' =>
                'required|string|max:1000'

        ]);


        if ($escalation->status != 'reviewed') {

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Eskalasi harus ditinjau terlebih dahulu sebelum ditindaklanjuti.'
                ], 422);
            }

            return back()->with(
                'error',
                'Eskalasi harus ditinjau terlebih dahulu sebelum ditindaklanjuti.'
            );

        }


        $escalation->update([

            'status' => 'escalated',

        ]);


        /**
         * Simpan History Ticket
         */
        TicketHistory::create([

            'ticket_id' => $escalation->ticket_id,

            'user_id' => Auth::id(),

            'action' => 'escalation_followed_up',

            'notes' =>
                'Eskalasi ditindaklanjuti oleh Kepala UPA TIK. '.
                $request->followup_notes

        ]);


        /**
         * Telegram Tindak Lanjut
         */

        $ticket = $escalation->ticket;


        \App\Services\TicketService::send(

            "🔧 <b>Eskalasi Ditindaklanjuti</b>\n\n".

            "🎫 <b>No. Tiket</b>\n".
            $ticket->ticket_number."\n\n".

            "🏢 <b>Gedung</b>\n".
            ($ticket->building->nama_bangunan ?? '-')."\n\n".

            "👤 <b>Ditindaklanjuti Oleh</b>\n".
            Auth::user()->name."\n\n".

            "📝 <b>Catatan</b>\n".
            $request->followup_notes."\n\n".

            "📌 Status : <b>ESCALATED</b>"

        );


        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Eskalasi berhasil ditindaklanjuti.'
            ]);
        }

        return back()->with(
            'success',
            'Eskalasi berhasil ditindaklanjuti.'
        );
    }
}