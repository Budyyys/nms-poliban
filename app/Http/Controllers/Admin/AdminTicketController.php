<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminTicketController extends Controller
{
    /**
     * Daftar ticket yang sudah diproses.
     */
    public function index(Request $request)
    {
        $managedStatuses = ['assigned', 'in_progress', 'waiting_approval', 'closed'];

        $query = Ticket::query()
            ->select('tickets.*')
            ->with([
                'user',
                'building',
                'device',
                'assignment.technician',
                'work'
            ])
            // Join dipakai HANYA untuk menghitung priority_weight di level SQL,
            // supaya urutan "Prioritas di atas" berlaku across SEMUA data,
            // bukan cuma di dalam 1 halaman pagination.
            //
            // NOTE: sesuaikan nama tabel 'ticket_assignments' /
            // 'ticket_escalations' di bawah kalau nama tabel asli kamu beda.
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
            ->whereIn('tickets.status', $managedStatuses);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('tickets.ticket_number','like',"%{$search}%")
                    ->orWhere('tickets.location','like',"%{$search}%")
                    ->orWhereHas('building',function($q) use($search){
                        $q->where('nama_bangunan','like',"%{$search}%");
                    })
                    ->orWhereHas('device',function($q) use($search){
                        $q->where('nama_device','like',"%{$search}%");
                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Filter Status
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status') && $request->status !== 'semua') {

            // 'waiting_approval' sekarang jadi grup TERPISAH ('ditinjau'),
            // tidak lagi digabung ke 'menunggu' — supaya konsisten dengan
            // badge ts-ditinjau dan tab "Ditinjau" di tampilan.
            $statusGroups = [
                'menunggu'  => ['assigned'],
                'perbaikan' => ['in_progress'],
                'ditinjau'  => ['waiting_approval'],
                'selesai'   => ['closed'],
            ];

            $statuses = $statusGroups[$request->status] ?? [$request->status];

            $query->whereIn('tickets.status', $statuses);

        }

        $tickets = $query
        ->with(['building', 'escalation']) // tambahkan 'escalation' di sini
        ->orderByDesc('priority_weight')   // Prioritas(3) > Tinggi(2) > Sedang(1) > Rendah(0)
        ->orderBy('tickets.created_at')    // tie-breaker, urutan lama seperti semula
        ->paginate(10)
        ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */

        $totalTiket = Ticket::whereIn('status', $managedStatuses)->count();

        $totalMenunggu = Ticket::where('status', 'assigned')->count();

        $totalPerbaikan = Ticket::where('status', 'in_progress')->count();

        $totalDitinjau = Ticket::where('status', 'waiting_approval')->count();

        $totalSelesai = Ticket::where('status','closed')->count();

        $technicians = User::where('role', 'technician')->orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | Kuota Kerja Harian per Teknisi
        |--------------------------------------------------------------------------
        |
        | Dihitung dari jumlah tiket yang assignment.assigned_at-nya HARI INI
        | untuk masing-masing teknisi. Dipakai supaya dropdown "Assign Teknisi"
        | / "Ganti Teknisi" di view bisa menampilkan sisa kuota & menonaktifkan
        | teknisi yang sudah penuh.
        |
        | NOTE: sesuaikan nama model \App\Models\TicketAssignment kalau nama
        | model relasi assignment() di Ticket kamu beda.
        */
        $dailyQuota = config('nms.daily_ticket_quota', 3);

        $technicianLoadToday = \App\Models\TicketAssignment::whereDate('assigned_at', now()->toDateString())
            ->selectRaw('technician_id, COUNT(*) as cnt')
            ->groupBy('technician_id')
            ->pluck('cnt', 'technician_id');

        $technicians = $technicians->map(function ($tech) use ($technicianLoadToday, $dailyQuota) {
            $tech->today_ticket_count = $technicianLoadToday[$tech->id] ?? 0;
            $tech->daily_quota        = $dailyQuota;
            $tech->is_quota_full      = $tech->today_ticket_count >= $dailyQuota;
            return $tech;
        });

        $openTickets = Ticket::with('building')
            ->where('status', 'open')
            ->whereDoesntHave('assignment')
            ->latest()
            ->get();

        return view(
            'admin.tickets.index',
            compact(
                'tickets',
                'totalTiket',
                'totalMenunggu',
                'totalPerbaikan',
                'totalDitinjau',
                'totalSelesai',
                'technicians',
                'openTickets'
            )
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
                ? asset('storage/'.$ticket->attachment)
                : null,

            'technician_id' => optional(
                $ticket->assignment
            )->technician_id,

            'technician' => optional(
                $ticket->assignment
            )->technician?->name,

            'work_description' => optional(
                $ticket->work
            )->work_description,

            'before_photo' => $ticket->work && $ticket->work->before_photo
                ? asset('storage/'.$ticket->work->before_photo)
                : null,

            'after_photo' => $ticket->work && $ticket->work->after_photo
                ? asset('storage/'.$ticket->work->after_photo)
                : null,

            'completed_at' => optional(
                $ticket->work
            )->completed_at?->format('d M Y H:i'),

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

        $ticket->update([
            'status' => 'closed'
        ]);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            // FIX: sebelumnya $ticket->user_id (pelapor asli), padahal yang
            // melakukan approve adalah Admin yang sedang login -> Auth::id().
            'user_id'   => Auth::id(),
            'action'    => 'approved',
            'notes'     => 'Pekerjaan teknisi telah disetujui Admin.'
        ]);

        return $request->expectsJson()
            ? response()->json(['message' => 'Pekerjaan berhasil diapprove.'])
            : back()->with('success', 'Pekerjaan berhasil diapprove.');
    }

    /**
     * Assign teknisi ke tiket — dipakai untuk 2 skenario:
     *  1) Assign PERTAMA KALI, dari modal "Tambah Tiket" (tiket status 'open').
     *  2) GANTI TEKNISI, dari tombol "Ganti Teknisi" di ticket card
     *     (tiket status 'assigned' atau 'in_progress').
     *
     * Kedua skenario memakai endpoint yang sama; controller membedakan
     * perilakunya berdasarkan status tiket SEBELUM di-assign.
     */
    public function assign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        // Guard: assign/ganti teknisi hanya boleh selagi tiket masih berjalan.
        // Tiket yang sedang 'waiting_approval' (menunggu approval admin) atau
        // sudah 'closed' tidak boleh diutak-atik teknisinya lagi dari sini.
        if (!in_array($ticket->status, ['open', 'assigned', 'in_progress'])) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Tiket tidak dapat diganti teknisinya pada status saat ini.'], 422)
                : back()->with('error', 'Tiket tidak dapat diganti teknisinya pada status saat ini.');
        }

        // Simpan status ASLI sebelum diubah, dipakai untuk menentukan apakah
        // ini assign pertama kali atau ganti teknisi (reassign), serta untuk
        // menyusun pesan history/notifikasi yang sesuai.
        $originalStatus = $ticket->status;

        /*
        |--------------------------------------------------------------------------
        | Cek Kuota Kerja Harian Teknisi
        |--------------------------------------------------------------------------
        |
        | Hitung berapa tiket LAIN yang sudah di-assign ke teknisi ini pada
        | HARI INI (tidak termasuk tiket yang sedang diproses sekarang, supaya
        | tidak salah menolak saat admin memilih ulang teknisi yang sama).
        | Berlaku untuk assign pertama kali maupun ganti teknisi.
        |
        | NOTE: sesuaikan nama model \App\Models\TicketAssignment kalau nama
        | model relasi assignment() di Ticket kamu beda.
        */
        $dailyQuota = config('nms.daily_ticket_quota', 3);

        $todayCountForTechnician = \App\Models\TicketAssignment::where('technician_id', $request->technician_id)
            ->whereDate('assigned_at', now()->toDateString())
            ->where('ticket_id', '!=', $ticket->id)
            ->count();

        if ($todayCountForTechnician >= $dailyQuota) {
            $technicianName = User::find($request->technician_id)?->name ?? 'Teknisi ini';
            $message = "Kuota kerja harian {$technicianName} sudah penuh ({$todayCountForTechnician}/{$dailyQuota} tiket hari ini).";

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $ticket->assignment()->updateOrCreate(
            ['ticket_id' => $ticket->id],
            [
                'technician_id' => $request->technician_id,
                'assigned_by'   => Auth::id(),
                'assigned_at'   => now(),
            ]
        );

        // Aturan status setelah (re)assign:
        // - 'open'        -> 'assigned'  (assign pertama kali dari laporan baru)
        // - 'in_progress' -> 'assigned'  (ganti teknisi, progress direset ke Menunggu
        //                                 supaya teknisi baru mulai dari awal)
        // - 'assigned'    -> tetap 'assigned' (ganti teknisi sebelum mulai kerja)
        if ($originalStatus !== 'assigned') {
            $ticket->update(['status' => 'assigned']);
        }

        $isReassignment = $originalStatus !== 'open';

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'action'    => $isReassignment ? 'reassigned' : 'assigned',
            'notes'     => $isReassignment
                ? ($originalStatus === 'in_progress'
                    ? 'Teknisi diganti oleh admin. Status dikembalikan ke Menunggu.'
                    : 'Teknisi diganti oleh admin.')
                : 'Ditugaskan oleh admin.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Kirim notifikasi ke grup Telegram Admin/Teknisi
        |--------------------------------------------------------------------------
        */
        $technicianName = User::find($request->technician_id)?->name ?? '-';
        $buildingName   = $ticket->building->nama_bangunan ?? $ticket->building->name ?? '-';
        $telegramTitle  = $isReassignment ? '🔄 <b>Teknisi Diganti</b>' : '🎫 <b>Tiket Ditugaskan</b>';

        \App\Services\TicketService::send(
            "{$telegramTitle}\n\n" .
            "No. Tiket: <b>{$ticket->ticket_number}</b>\n" .
            "Gedung: {$buildingName}\n" .
            "Lokasi: " . ($ticket->location ?? '-') . "\n" .
            "Deskripsi: " . \Illuminate\Support\Str::limit($ticket->description, 150) . "\n" .
            "Ditugaskan ke: <b>{$technicianName}</b>"
        );

        return $request->expectsJson()
            ? response()->json(['message' => $isReassignment ? 'Teknisi berhasil diganti.' : 'Teknisi berhasil ditugaskan.'])
            : back()->with('success', $isReassignment ? 'Teknisi berhasil diganti.' : 'Teknisi berhasil ditugaskan.');
    }
}