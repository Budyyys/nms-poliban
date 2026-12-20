<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\MikrotikService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class RealtimeTrafficController extends Controller
{
    /**
     * TTL cache dalam detik. Data real-time di-cache sebentar supaya
     * beberapa user yang buka dashboard bersamaan tidak membombardir
     * Mikrotik dengan request monitor-traffic secara paralel.
     */
    private const CACHE_TTL_SECONDS = 10;

    public function __invoke(MikrotikService $mikrotik): JsonResponse
    {
        $devices = Device::all();

        $totalRxBps = 0;
        $totalTxBps = 0;

        $perDevice = $devices->map(function (Device $device) use ($mikrotik, &$totalRxBps, &$totalTxBps) {

            // Cache raw bps (bukan mbps yang sudah dibulatkan), supaya
            // total agregat di bawah tetap akurat, tidak terakumulasi
            // dari angka yang sudah dibulatkan per device.
            $raw = Cache::remember(
                'realtime_traffic_raw_'.$device->id,
                now()->addSeconds(self::CACHE_TTL_SECONDS),
                function () use ($mikrotik, $device) {

                    $result = $mikrotik->monitorTraffic($device->interface);

                    return [
                        'rx_bps' => (int) ($result[0]['rx-bits-per-second'] ?? 0),
                        'tx_bps' => (int) ($result[0]['tx-bits-per-second'] ?? 0),
                    ];
                }
            );

            $totalRxBps += $raw['rx_bps'];
            $totalTxBps += $raw['tx_bps'];

            return [
                'device_id'   => $device->id,
                'nama_device' => $device->nama_device,
                'interface'   => $device->interface,
                'traffic'     => [
                    'download_mbps' => round($raw['rx_bps'] / 1_000_000, 2),
                    'upload_mbps'   => round($raw['tx_bps'] / 1_000_000, 2),
                    'total_mbps'    => round(($raw['rx_bps'] + $raw['tx_bps']) / 1_000_000, 2),
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'totals'  => [
                // Nama key ('bandwidth'/'traffic') disamakan dengan yang
                // dipakai statBandwidth & statTraffic di dashboard.
                'bandwidth_bps' => $totalRxBps,
                'traffic_bps'   => $totalTxBps,
            ],
            'devices' => $perDevice,
        ]);
    }
}