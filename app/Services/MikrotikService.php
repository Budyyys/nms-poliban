<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MikrotikService
{
    protected string $host;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $this->host = env('MIKROTIK_HOST');
        $this->username = env('MIKROTIK_USERNAME');
        $this->password = env('MIKROTIK_PASSWORD');
    }

    protected function client()
    {
        return Http::withoutVerifying()
            ->withBasicAuth(
                $this->username,
                $this->password
            );
    }

    public function leases()
    {
        return $this->client()
            ->get($this->host.'/rest/ip/dhcp-server/lease')
            ->json();
    }

    public function findLeaseByMac($mac)
    {
        foreach ($this->leases() as $lease) {

            if (
                strtoupper($lease['mac-address']) ==
                strtoupper($mac)
            ) {
                return $lease;
            }
        }

        return null;
    }

    public function createNetwatch(
        string $ip,
        string $name,
        string $upScript,
        string $downScript
    ) {

        return $this->client()
            ->put(
                $this->host.'/rest/tool/netwatch',
                [
                    'host' => $ip,
                    'name' => $name,
                    'interval' => '10s',
                    'timeout' => '3s',
                    'up-script' => $upScript,
                    'down-script' => $downScript
                ]
            )
            ->json();
    }

    public function deleteNetwatch($id)
    {
        return $this->client()
            ->delete(
                $this->host.'/rest/tool/netwatch/'.$id
            )
            ->json();
    }

    /**
     * Ambil kecepatan traffic real-time (bps) pada sebuah interface,
     * dipakai untuk widget dashboard real-time (bukan disimpan ke DB).
     */
    public function monitorTraffic(string $interface)
    {
        return $this->client()
            ->post(
                $this->host.'/rest/interface/monitor-traffic',
                [
                    'interface' => $interface,
                    'once'      => 'true',
                ]
            )
            ->json();
    }
}