<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\NetworkStatistic;
use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\TicketWork;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Facades\Excel;

class RecapController extends Controller
{
    private const SESSION_KEY = 'recap_draft';

    private function recapTypes(): array
    {
        return [
            'ticket' => [
                'label'       => 'Recap Tiket',
                'judul_surat' => 'REKAPITULASI DATA TIKET',
            ],
            'public_report' => [
                'label'       => 'Recap Laporan dari Publik',
                'judul_surat' => 'REKAPITULASI LAPORAN DARI PUBLIK',
            ],
            'technician_work' => [
                'label'       => 'Recap Durasi Pengerjaan per Teknisi',
                'judul_surat' => 'REKAPITULASI DURASI PENGERJAAN TIKET PER TEKNISI',
            ],
            'building_report' => [
                'label'       => 'Recap Bangunan Sering Dilaporkan',
                'judul_surat' => 'REKAPITULASI BANGUNAN DENGAN LAPORAN TERBANYAK',
            ],
            'network_activity' => [
                'label'       => 'Recap Aktivitas Jaringan per Bangunan',
                'judul_surat' => 'REKAPITULASI AKTIVITAS JARINGAN PER BANGUNAN',
            ],
        ];
    }

    public function index()
    {
        return view('recap.index', [
            'types' => $this->recapTypes(),
        ]);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'type'   => 'required|in:ticket,public_report,technician_work,building_report,network_activity',
            'period' => 'required|in:1,3,6',
        ]);

        $type   = $validated['type'];
        $months = (int) $validated['period'];

        $end   = Carbon::now()->endOfDay();
        $start = Carbon::now()->subMonths($months)->startOfDay();

        [$headings, $rows] = $this->buildData($type, $start, $end);

        $meta = $this->recapTypes()[$type];

        // Format surat resmi (kop, judul, ttd) — TIDAK ditampilkan di halaman,
        // hanya dipakai belakangan untuk preview PDF & export PDF/Excel.
        $html = view('recap.templates.base', [
            'judul_surat'   => $meta['judul_surat'],
            'periode_label' => $start->translatedFormat('d F Y') . ' s/d ' . $end->translatedFormat('d F Y'),
            'headings'      => $headings,
            'rows'          => $rows,
            'dibuat_pada'   => Carbon::now()->translatedFormat('d F Y'),
        ])->render();

        Session::put(self::SESSION_KEY, [
            'type'         => $type,
            'label'        => $meta['label'],
            'period'       => $months,
            'period_start' => $start->toDateString(),
            'period_end'   => $end->toDateString(),
            'headings'     => $headings,
            'rows'         => $rows,
            'content'      => $html,
        ]);

        // Response ke browser hanya headings/rows -> dipakai frontend untuk
        // membangun tabel polos. Format surat tetap di session saja.
        return response()->json([
            'label'    => $meta['label'],
            'headings' => $headings,
            'rows'     => $rows,
        ]);
    }

    /**
     * Menampilkan PDF secara inline (untuk di-embed di <iframe> modal preview),
     * bukan men-download. Dipakai oleh tombol "Preview PDF" sebelum admin
     * benar-benar export. Tetap pakai format surat resmi dari session.
     */
    public function previewPdf()
    {
        $draft = Session::get(self::SESSION_KEY);
        abort_unless($draft, 404, 'Belum ada draft recap. Silakan generate ulang.');

        $pdf = Pdf::loadHTML($draft['content'])->setPaper('a4', 'portrait');

        $filename = 'Preview-' . $draft['type'] . '.pdf';

        // stream() -> Content-Disposition: inline, cocok untuk iframe.
        return $pdf->stream($filename);
    }

    public function exportPdf()
    {
        $draft = Session::get(self::SESSION_KEY);
        abort_unless($draft, 404, 'Belum ada draft recap. Silakan generate ulang.');

        $pdf = Pdf::loadHTML($draft['content'])->setPaper('a4', 'portrait');

        $filename = 'Recap-Laporan-' . $draft['type'] . '-' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel()
    {
        $draft = Session::get(self::SESSION_KEY);
        abort_unless($draft, 404, 'Belum ada draft recap. Silakan generate ulang.');

        $headings = $draft['headings'];
        $rows     = $draft['rows'];
        $title    = $draft['label'];

        $export = new class($rows, $headings, $title) implements FromArray, WithHeadings, WithTitle {
            public function __construct(
                private array $rows,
                private array $headings,
                private string $title
            ) {}

            public function array(): array
            {
                return $this->rows;
            }

            public function headings(): array
            {
                return $this->headings;
            }

            public function title(): string
            {
                return substr($this->title, 0, 31);
            }
        };

        $filename = 'Recap-Laporan-' . $draft['type'] . '-' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download($export, $filename);
    }

    private function buildData(string $type, Carbon $start, Carbon $end): array
    {
        return match ($type) {
            'ticket'           => $this->buildTicketRecap($start, $end),
            'public_report'    => $this->buildPublicReportRecap($start, $end),
            'technician_work'  => $this->buildTechnicianWorkRecap($start, $end),
            'building_report'  => $this->buildBuildingReportRecap($start, $end),
            'network_activity' => $this->buildNetworkActivityRecap($start, $end),
        };
    }

    private function buildTicketRecap(Carbon $start, Carbon $end): array
    {
        $tickets = Ticket::with(['building', 'device', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $headings = ['No', 'No. Tiket', 'Bangunan', 'Device', 'Pelapor', 'Status', 'Tanggal Dibuat'];

        $rows = $tickets->values()->map(function (Ticket $t, int $i) {
            return [
                $i + 1,
                $t->ticket_number,
                $t->building->nama_bangunan ?? '-',
                $t->device->nama_device ?? '-',
                $t->user->name ?? '-',
                $this->statusLabel($t->status),
                optional($t->created_at)->translatedFormat('d M Y H:i'),
            ];
        })->toArray();

        return [$headings, $rows];
    }

    private function buildPublicReportRecap(Carbon $start, Carbon $end): array
    {
        $tickets = Ticket::with(['building', 'device', 'user'])
            ->where('status', 'open')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        $headings = ['No', 'No. Tiket', 'Bangunan', 'Lokasi', 'Pelapor', 'Deskripsi', 'Tanggal Lapor'];

        $rows = $tickets->values()->map(function (Ticket $t, int $i) {
            return [
                $i + 1,
                $t->ticket_number,
                $t->building->nama_bangunan ?? '-',
                $t->location ?? '-',
                $t->user->name ?? '-',
                \Illuminate\Support\Str::limit($t->description, 80),
                optional($t->created_at)->translatedFormat('d M Y H:i'),
            ];
        })->toArray();

        return [$headings, $rows];
    }

    private function buildTechnicianWorkRecap(Carbon $start, Carbon $end): array
    {
        $works = TicketWork::with(['technician', 'ticket.assignment'])
            ->whereBetween('completed_at', [$start, $end])
            ->get();

        $grouped = $works->groupBy(fn ($w) => $w->technician->name ?? 'Tidak diketahui');

        $headings = ['No', 'Teknisi', 'Jumlah Tiket Selesai', 'Total Durasi (jam)', 'Rata-rata Durasi (jam)'];

        $rows = [];
        $i = 1;
        foreach ($grouped as $technicianName => $items) {
            $durations = $items->map(function ($w) {
                $assignedAt = $w->ticket?->assignment?->assigned_at;
                if (!$assignedAt || !$w->completed_at) {
                    return null;
                }
                return Carbon::parse($assignedAt)->diffInMinutes(Carbon::parse($w->completed_at)) / 60;
            })->filter();

            $rows[] = [
                $i++,
                $technicianName,
                $items->count(),
                round($durations->sum(), 2),
                $durations->count() ? round($durations->avg(), 2) : 0,
            ];
        }

        return [$headings, $rows];
    }

    private function buildBuildingReportRecap(Carbon $start, Carbon $end): array
    {
        $data = Ticket::with('building')
            ->whereBetween('created_at', [$start, $end])
            ->get()
            ->groupBy('building_id')
            ->map(function ($items) {
                return [
                    'nama'   => $items->first()->building->nama_bangunan ?? '-',
                    'kode'   => $items->first()->building->kode_bangunan ?? '-',
                    'jumlah' => $items->count(),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

        $headings = ['No', 'Kode Bangunan', 'Nama Bangunan', 'Jumlah Laporan'];

        $rows = $data->map(function ($item, $i) {
            return [$i + 1, $item['kode'], $item['nama'], $item['jumlah']];
        })->toArray();

        return [$headings, $rows];
    }

    private function buildNetworkActivityRecap(Carbon $start, Carbon $end): array
    {
        $stats = NetworkStatistic::with('device.building')
            ->whereBetween('created_at', [$start, $end])
            ->get()
            ->filter(fn ($s) => $s->device?->building)
            ->groupBy(fn ($s) => $s->device->building_id);

        $headings = [
            'No', 'Bangunan', 'Rata-rata Download (Mbps)', 'Rata-rata Upload (Mbps)',
            'Rata-rata Latency (ms)', 'Rata-rata Packet Loss (%)', 'Rata-rata Pengguna Aktif',
        ];

        $rows = [];
        $i = 1;
        foreach ($stats as $items) {
            $building = $items->first()->device->building;

            $rows[] = [
                $i++,
                $building->nama_bangunan ?? '-',
                round($items->avg('download_bps') / 1_000_000, 2),
                round($items->avg('upload_bps') / 1_000_000, 2),
                round($items->avg('latency'), 2),
                round($items->avg('packet_loss'), 2),
                round($items->avg('active_users'), 1),
            ];
        }

        return [$headings, $rows];
    }

    private function statusLabel(?string $status): string
    {
        return match ($status) {
            'open'             => 'Terbuka',
            'assigned'         => 'Ditugaskan',
            'in_progress'      => 'Dikerjakan',
            'waiting_approval' => 'Menunggu Persetujuan',
            'rejected'         => 'Ditolak',
            'closed'           => 'Selesai',
            default            => $status ?? '-',
        };
    }
}