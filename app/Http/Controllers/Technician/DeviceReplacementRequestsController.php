<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceReplacementRequest;
use App\Models\Ticket;
use App\Models\TicketHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DeviceReplacementRequestsController extends Controller
{
    /**
     * Menampilkan daftar permohonan pergantian perangkat
     */
    public function index()
    {
        $requests = DeviceReplacementRequests::with([
            'ticket',
            'device',
            'requester',
            'approver'
        ])
        ->where('requested_by', Auth::id())
        ->latest()
        ->paginate(10);

        return view(
            'technician.replacement-requests.index',
            compact('requests')
        );
    }

    /**
     * Mengajukan permohonan pergantian perangkat
     */
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([

            'reason' => [
                'required',
                'string',
                'max:1000'
            ]

        ]);

        if (!in_array($ticket->status, [

            'assigned',
            'in_progress'

        ])) {

            return back()->with(
                'error',
                'Ticket tidak dapat diajukan pergantian perangkat.'
            );
        }

        if ($ticket->replacementRequest) {

            return back()->with(
                'error',
                'Permohonan sudah pernah dibuat.'
            );
        }

        DB::beginTransaction();

try {

    $replacement = DeviceReplacementRequest::create([
        'ticket_id'     => $ticket->id,
        'device_id'     => $ticket->device_id,
        'requested_by'  => Auth::id(),
        'reason'        => $request->reason,
        'status'        => 'pending',
    ]);

    TicketHistory::create([
        'ticket_id' => $ticket->id,
        'user_id'   => Auth::id(),
        'action'    => 'replacement_request',
        'notes'     => 'Teknisi mengajukan permohonan pergantian perangkat.'
    ]);

    // ===========================
    // TELEGRAM NOTIFICATION
    // ===========================

    $building = $ticket->building->nama_bangunan ?? '-';
    $device   = $ticket->device->nama_device ?? '-';
    $technician = Auth::user()->name;

    \App\Services\TicketService::send(

        "🔧 <b>Permohonan Pergantian Perangkat</b>\n\n".

        "Nomor Tiket : <b>{$ticket->ticket_number}</b>\n".

        "Teknisi : <b>{$technician}</b>\n".

        "Gedung : {$building}\n".

        "Perangkat : {$device}\n".

        "Lokasi : {$ticket->location}\n\n".

        "<b>Alasan Pergantian</b>\n".

        $request->reason."\n\n".

        "Status : <b>MENUNGGU PERSETUJUAN KEPALA UPA TIK</b>"
    );

    DB::commit();

    return back()->with(
        'success',
        'Permohonan berhasil dikirim.'
    );

} catch (\Exception $e) {

    DB::rollBack();

    return back()->with(
        'error',
        $e->getMessage()
    );
}
    }

    /**
     * Detail permohonan
     */
    public function show(DeviceReplacementRequests $replacementRequest)
    {
        $replacementRequest->load([

            'ticket',

            'device',

            'requester',

            'approver'

        ]);

        return response()->json($replacementRequest);
    }

    /**
     * Batalkan permohonan jika masih pending
     */
    public function destroy(DeviceReplacementRequests $replacementRequest)
    {
        if (
            $replacementRequest->status != 'pending'
        ) {

            return back()->with(
                'error',
                'Permohonan sudah diproses.'
            );
        }

        TicketHistory::create([

            'ticket_id' => $replacementRequest->ticket_id,

            'user_id'   => Auth::id(),

            'action'    => 'replacement_cancel',

            'notes'     => 'Permohonan pergantian perangkat dibatalkan.'

        ]);

        $replacementRequest->delete();

        return back()->with(
            'success',
            'Permohonan berhasil dibatalkan.'
        );
    }
}