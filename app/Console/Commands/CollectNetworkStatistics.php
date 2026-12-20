<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\NetworkStatistic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CollectNetworkStatistics extends Command
{
    protected $signature = 'network:collect';

    protected $description = 'Collect Network Statistic';

    public function handle(): int
    {
        $host = rtrim(env('MIKROTIK_HOST'), '/');

        $user = env('MIKROTIK_USERNAME');

        $pass = env('MIKROTIK_PASSWORD');

        /*
        |--------------------------------------------------------------------------
        | ACTIVE USERS
        |--------------------------------------------------------------------------
        | Digabung dari 2 sumber biar lebih akurat:
        | - DHCP lease dengan status 'bound'   -> IP yang terdaftar/di-assign
        | - ARP table dengan status 'reachable' -> IP yang beneran kelihatan aktif sekarang
        |
        | IP yang sama di kedua sumber dihitung 1x (dedup).
        | IP yang sudah terdaftar sebagai Device (infrastruktur, bukan user client)
        | di-skip supaya tidak ikut menaikkan jumlah user.
        */

        $leases = Http::withBasicAuth($user, $pass)
            ->withoutVerifying()
            ->timeout(10)
            ->get($host . '/rest/ip/dhcp-server/lease');

        $leaseIps = collect();

        if ($leases->successful()) {

            $leaseIps = collect($leases->json())
                ->where('status', 'bound')
                ->pluck('address')
                ->filter();
        } else {

            $this->error('Gagal mengambil data DHCP lease.');
        }

        $arp = Http::withBasicAuth($user, $pass)
            ->withoutVerifying()
            ->timeout(10)
            ->get($host . '/rest/ip/arp');

        $arpIps = collect();

        if ($arp->successful()) {

            $arpIps = collect($arp->json())
                ->where('status', 'reachable')
                ->pluck('address')
                ->filter();
        } else {

            $this->error('Gagal mengambil data ARP table.');
        }

        $deviceIps = Device::pluck('ip_address')
            ->filter();

        $activeUsers = $leaseIps
            ->merge($arpIps)
            ->unique()
            ->diff($deviceIps)
            ->count();

        Cache::put(
            'total_users',
            $activeUsers,
            now()->addMinutes(5)
        );

        /*
        |--------------------------------------------------------------------------
        | INTERFACE
        |--------------------------------------------------------------------------
        */

        $interfaces = Http::withBasicAuth($user, $pass)
            ->withoutVerifying()
            ->get($host . '/rest/interface');

        if (!$interfaces->successful()) {

            $this->error('Gagal mengambil data interface.');

            return self::FAILURE;
        }

        $interfaces = collect(
            $interfaces->json()
        );

        /*
        |--------------------------------------------------------------------------
        | LOOP DEVICE
        |--------------------------------------------------------------------------
        */

        foreach (Device::all() as $device) {

            $interface = $interfaces
                ->firstWhere(
                    'name',
                    $device->interface
                );

            if (!$interface) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | DOWNLOAD & UPLOAD
            |--------------------------------------------------------------------------
            */

            $currentRx = (int) ($interface['rx-byte'] ?? 0);

            $currentTx = (int) ($interface['tx-byte'] ?? 0);

            $previousRx = Cache::get(
                'rx_'.$device->id,
                $currentRx
            );

            $previousTx = Cache::get(
                'tx_'.$device->id,
                $currentTx
            );

            $download = max(
                0,
($currentTx - $previousTx) * 8
            );

            $upload = max(
                0,
                ($currentRx - $previousRx) * 8
            );

            Cache::put(
                'rx_'.$device->id,
                $currentRx,
                now()->addHour()
            );

            Cache::put(
                'tx_'.$device->id,
                $currentTx,
                now()->addHour()
            );

            /*
            |--------------------------------------------------------------------------
            | LATENCY & PACKET LOSS
            |--------------------------------------------------------------------------
            */

            $latency = 0;

            $packetLoss = 100;

            $ping = Http::withBasicAuth($user, $pass)
                ->withoutVerifying()
                ->post(
                    $host . '/rest/ping',
                    [
                        "address" => $device->ip_address,
                        "count"   => 4,
                    ]
                );

            if ($ping->successful()) {

                $result = collect(
                    $ping->json()
                );

                $success = $result
                    ->filter(function ($row) {

                        return empty(
                            $row['status'] ?? null
                        );
                    });

                if ($success->count() > 0) {

                    $latency = round(
                        $success
                            ->map(function ($row) {

                                return $this->parseRouterosTime(
                                    $row['time']
                                );
                            })
                            ->avg(),
                        2
                    );

                    $packetLoss = round(
                        (
                            ($result->count() - $success->count())
                            /
                            $result->count()
                        ) * 100,
                        2
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE
            |--------------------------------------------------------------------------
            */

            NetworkStatistic::create([

                'device_id'     => $device->id,

                'download_bps'  => $download,

                'upload_bps'    => $upload,

                'latency'       => $latency,

                'packet_loss'   => $packetLoss,

                // Kalau device gagal di-ping (packet_loss 100%), device dianggap
                // unreachable -> tidak masuk akal mencatat ada user aktif lewat
                // device ini, jadi di-nol-kan saja.
                'active_users'  => $packetLoss < 100 ? $activeUsers : 0,
            ]);

            $this->line(
                "{$device->nama_device} | {$latency} ms | {$packetLoss}%"
            );
        }

        $this->info('Network Statistic Saved.');

        return self::SUCCESS;
    }
    private function parseRouterosTime(string $time): float
    {
        $ms = 0.0;
        preg_match_all('/(\d+)(us|ms|s)/', $time, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {

            $value = (float) $match[1];

            $ms += match ($match[2]) {
                's'  => $value * 1000,
                'ms' => $value,
                'us' => $value / 1000,
            };
        }

        return $ms;
    }
}