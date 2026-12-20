<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\TicketAssignment; // Wajib diimpor untuk penugasan
use App\Models\User;             // Wajib diimpor untuk memanggil data teknisi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Wajib diimpor untuk Auth::id()

class ReportController extends Controller
{
    /**
     * Status yang dianggap "Disetujui" (laporan sudah diverifikasi & jadi tiket).
     */
    private const APPROVED_STATUSES = ['assigned', 'in_progress', 'waiting_approval', 'closed'];

    /**
     * Menampilkan daftar laporan.
     * Mendukung filter tab: semua (default/open), diterima (approved), ditolak (rejected).
     */
    public function index(Request $request)
    {
        // 1. Filter tab aktif
        $filter = $request->get('filter', 'semua');
        if (!in_array($filter, ['semua', 'diterima', 'ditolak'])) {
            $filter = 'semua';
        }

        $query = Ticket::with([
            'user',
            'building',
            'device'
        ]);

        // 2. Terapkan filter status sesuai tab yang dipilih
        match ($filter) {
            'diterima' => $query->whereIn('status', self::APPROVED_STATUSES),
            'ditolak'  => $query->where('status', 'rejected'),
            default    => $query->where('status', 'open'),
        };

        // 3. Logika Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('building', function ($q) use ($search) {
                        // FIX: tabel `buildings` cuma punya kolom `nama_bangunan`,
                        // tidak ada kolom `name` -> hapus fallback yang tidak ada.
                        $q->where('nama_bangunan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('device', function ($q) use ($search) {
                        // FIX: tabel `devices` cuma punya kolom `nama_device`,
                        // tidak ada kolom `name` -> hapus fallback yang tidak ada.
                        $q->where('nama_device', 'like', "%{$search}%");
                    });
            });
        }

        $reports = $query
            ->latest()
            ->paginate(8)
            ->withQueryString();

        // 4. Ambil daftar teknisi untuk dikirim ke Modal "Jadikan Tiket"
        $technicians = User::where('role', 'technician')->orderBy('name')->get();

        // 5. Statistik kartu (dihitung dari seluruh data, tidak terpengaruh filter/pencarian)
        $stats = [
            'total'     => Ticket::count(),
            'disetujui' => Ticket::whereIn('status', self::APPROVED_STATUSES)->count(),
            'ditolak'   => Ticket::where('status', 'rejected')->count(),
        ];

        return view(
            'admin.reports.index', // Pastikan path view ini sesuai dengan struktur folder Anda
            compact('reports', 'technicians', 'stats', 'filter')
        );
    }

    /**
     * Mengirim detail laporan untuk modal popup.
     */
    public function show(Ticket $report)
    {
        $report->load([
            'user',
            'building',
            'device',
            'histories'
        ]);

        return response()->json([
            'id'            => $report->id,
            'ticket_number' => $report->ticket_number,
            'building'      => $report->building,
            'device'        => $report->device,
            'user'          => $report->user,
            'location'      => $report->location,
            'description'   => $report->description,
            'attachment'    => $report->attachment
                ? asset('storage/' . $report->attachment)
                : null,
            'status'        => $report->status,
            'created_at'    => $report->created_at->format('d M Y H:i'),
            'histories'     => $report->histories
        ]);
    }

    /**
     * Jadikan laporan menjadi ticket (Assign ke Teknisi).
     */
    public function assign(Request $request, Ticket $report)
    {
        if ($report->status != 'open') {
            return back()->with(
                'error',
                'Laporan sudah diproses sebelumnya.'
            );
        }

        $request->validate([
            'technician_id' => 'required|exists:users,id',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan penugasan teknisi
        |--------------------------------------------------------------------------
        */
        TicketAssignment::create([
            'ticket_id'      => $report->id,
            'technician_id'  => $request->technician_id,
            'assigned_by'    => Auth::id(),
            'assigned_at'    => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update status ticket
        |--------------------------------------------------------------------------
        */
        $report->update([
            'status' => 'assigned',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan riwayat ticket
        |--------------------------------------------------------------------------
        */
        TicketHistory::create([
            'ticket_id' => $report->id,
            'user_id'   => Auth::id(), // Diubah menggunakan Auth::id() sebagai pencatat riwayat (Admin)
            'action'    => 'assigned',
            'notes'     => 'Ticket telah diverifikasi admin dan ditugaskan ke teknisi.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Kirim notifikasi ke grup Telegram Admin/Teknisi
        |--------------------------------------------------------------------------
        */
        $technicianName = \App\Models\User::find($request->technician_id)?->name ?? '-';
        $buildingName   = $report->building->nama_bangunan ?? $report->building->name ?? '-';

        \App\Services\TicketService::send(
            "🎫 <b>Tiket Baru Ditugaskan</b>\n\n" .
            "No. Tiket: <b>{$report->ticket_number}</b>\n" .
            "Gedung: {$buildingName}\n" .
            "Lokasi: " . ($report->location ?? '-') . "\n" .
            "Deskripsi: " . \Illuminate\Support\Str::limit($report->description, 150) . "\n" .
            "Ditugaskan ke: <b>{$technicianName}</b>"
        );

        return redirect()
            ->route('tickets.index') // Pastikan rute 'tickets.index' sudah terdaftar di web.php
            ->with(
                'success',
                'Laporan berhasil divalidasi dan ditugaskan kepada teknisi.'
            );
    }

    /**
     * Tolak laporan.
     */
    public function reject(Ticket $report)
    {
        if ($report->status != 'open') {
            return back()->with(
                'error',
                'Laporan sudah diproses sebelumnya.'
            );
        }

        $report->update([
            'status' => 'rejected'
        ]);

        TicketHistory::create([
            'ticket_id' => $report->id,
            'user_id'   => Auth::id(), // Pencatat riwayat adalah Admin yang menolak
            'action'    => 'rejected',
            'notes'     => 'Laporan ditolak oleh Admin.'
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Laporan berhasil ditolak dan dihentikan.'
            );
    }
}