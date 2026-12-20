<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;

class MikrotikController extends Controller
{
    /**
     * Mengambil dan menggabungkan data ARP & DHCP Lease dari MikroTik.
     *
     * @return JsonResponse
     */
    public function getArpWithHostname(): JsonResponse
    {
        // 1. Ambil kredensial dari file .env
        $host = env('MIKROTIK_HOST');
        $user = env('MIKROTIK_USERNAME');
        $pass = env('MIKROTIK_PASSWORD');

        // Validasi jika konfigurasi .env belum diisi
        if (!$host || !$user || !$pass) {
            return response()->json([
                'status' => 'error',
                'message' => 'Konfigurasi .env untuk MikroTik belum lengkap.'
            ], 500);
        }

        try {
            // 2. Siapkan HTTP Client dengan Basic Auth dan bypass SSL (withoutVerifying)
            $client = Http::withBasicAuth($user, $pass)
                ->withoutVerifying()
                ->timeout(10); // timeout 10 detik jika router mati

            // 3. Request data ARP dan DHCP Lease secara paralel / bergantian
            $arpResponse = $client->get("{$host}/rest/ip/arp");
            $leaseResponse = $client->get("{$host}/rest/ip/dhcp-server/lease");

            // Pastikan kedua request sukses (status code 200)
            if ($arpResponse->failed() || $leaseResponse->failed()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal terhubung atau mengambil data dari MikroTik REST API.'
                ], 502);
            }

            $arpList = $arpResponse->json();
            $leaseList = $leaseResponse->json();

            // 4. Petakan data DHCP Lease ke dalam bentuk Key-Value (MAC Address => Host Name)
            // Menggunakan properti 'host-name' atau 'active-host-name' sebagai fallback
            $leaseMap = [];
            foreach ($leaseList as $lease) {
                if (isset($lease['mac-address'])) {
                    $leaseMap[$lease['mac-address']] = $lease['host-name'] 
                        ?? $lease['active-host-name'] 
                        ?? 'Unknown';
                }
            }

            // 5. Gabungkan data ARP dengan Host Name dari array $leaseMap
            $result = [];
            foreach ($arpList as $arp) {
                $mac = $arp['mac-address'] ?? null;
                
                $result[] = [
                    'ip_address'  => $arp['address'] ?? null,
                    'mac_address' => $mac,
                    'interface'   => $arp['interface'] ?? null,
                    'status'      => $arp['status'] ?? null,
                    'host_name'   => $mac ? ($leaseMap[$mac] ?? 'Unknown') : 'Unknown',
                ];
            }

            // 6. Kembalikan data dalam bentuk JSON response
            return response()->json([
                'status' => 'success',
                'count'  => count($result),
                'data'   => $result
            ]);

        } catch (\Exception $e) {
            // Handle error jika koneksi time out atau router tidak terjangkau
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }
}