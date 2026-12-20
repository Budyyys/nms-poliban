<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\NetworkStatistic;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SyncDeviceStatus extends Command
{
    protected $signature = 'devices:sync-status';

    protected $description = 'Sync status dan statistic device';

    public function handle(): int
    {
        $host = rtrim(env('MIKROTIK_HOST'), '/');

        $user = env('MIKROTIK_USERNAME');

        $pass = env('MIKROTIK_PASSWORD');

        /*
        |--------------------------------------------------------------------------
        | NETWATCH
        |--------------------------------------------------------------------------
        */

        $response = Http::withBasicAuth($user, $pass)
            ->withoutVerifying()
            ->get($host.'/rest/tool/netwatch');

        if (!$response->successful()) {

            $this->error('Gagal mengambil Netwatch');

            return self::FAILURE;
        }

        $netwatchs = collect($response->json());

        foreach (Device::all() as $device) {

            $netwatch = $netwatchs->firstWhere(
                '.id',
                $device->mikrotik_netwatch_id
            );

            if (!$netwatch) {
                continue;
            }

            $status = ($netwatch['status'] ?? '') === 'up'
                ? 'up'
                : 'down';

            $device->update([
                'status'       => $status,
                'last_seen_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | HANYA PING JIKA DEVICE ONLINE
            |--------------------------------------------------------------------------
            */

            if ($status === 'down') {

                NetworkStatistic::create([
                    'device_id'     => $device->id,
                    'download_bps'  => 0,
                    'upload_bps'    => 0,
                    'latency'       => null,
                    'packet_loss'   => 100,
                    'active_users'  => 0,
                ]);

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | MIKROTIK PING
            |--------------------------------------------------------------------------
            */

            $ping = Http::withBasicAuth($user,$pass)
                ->withoutVerifying()
                ->post(
                    $host.'/rest/ping',
                    [
                        'address' => $device->ip_address,
                        'count'   => 5
                    ]
                );

            $latency = null;
            $packetLoss = 100;

            if($ping->successful()){

                $result = collect($ping->json())->first();

                $latency = isset($result['avg-rtt'])
                    ? (float) str_replace('ms','',$result['avg-rtt'])
                    : null;

                $packetLoss = isset($result['packet-loss'])
                    ? (float) $result['packet-loss']
                    : 100;
            }

            NetworkStatistic::create([

                'device_id' => $device->id,

                'download_bps' => 0,

                'upload_bps' => 0,

                'latency' => $latency,

                'packet_loss' => $packetLoss,

                'active_users' => 0,
            ]);
        }

        $this->info('Sync selesai.');

        return self::SUCCESS;
    }
}