<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Device;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeviceController extends Controller
{
    protected string $host;
    protected string $username;
    protected string $password;

    public function __construct()
    {
        $this->host = rtrim(env('MIKROTIK_HOST'), '/');
        $this->username = env('MIKROTIK_USERNAME');
        $this->password = env('MIKROTIK_PASSWORD');
    }

    private function mikrotik(
        string $method,
        string $endpoint,
        array $data = []
    ) {
        return Http::withBasicAuth(
            $this->username,
            $this->password
        )
        ->withoutVerifying()
        ->acceptJson()
        ->{$method}(
            $this->host . $endpoint,
            $data
        );
    }

    public function index(Request $request)
{
    $devices = Device::with([
        'building',
        'deviceType'
    ])->latest()
        ->paginate(5, ['*'], 'devicePage')
        ->withQueryString();

    $buildings = Building::all();

    // Daftar lengkap, dipakai untuk dropdown "Tipe Perangkat" di modal Tambah/Edit Device
    $deviceTypes = DeviceType::all();

    $deviceTypesPaginated = DeviceType::orderBy('id')
        ->paginate(5, ['*'], 'typePage')
        ->withQueryString();

    $interfacesResponse = $this->mikrotik(
        'get',
        '/rest/interface'
    );

    $interfaces = $interfacesResponse->successful()
        ? collect($interfacesResponse->json())
            ->filter(fn ($item) =>
                in_array($item['type'] ?? '', ['ether', 'wlan', 'vlan', 'bridge', 'loopback']) &&
                ($item['disabled'] ?? 'true') === 'false'
            )
            ->pluck('name')
            ->values()
        : collect();

    return view(
        'management.devices.index',
        compact(
            'devices',
            'buildings',
            'deviceTypes',
            'deviceTypesPaginated',
            'interfaces'
        )
    );
}

    public function store(Request $request)
{
    $request->validate([
        'building_id' => 'required|exists:buildings,id',
        'device_type_id' => 'required|exists:device_types,id',
        'mac_address' => 'required',
        'interface' => 'required|string'
    ]);

    $macAddress = strtoupper(
        trim($request->mac_address)
    );

    if (
        Device::where(
            'mac_address',
            $macAddress
        )->exists()
    ) {
        return back()->with(
            'error',
            'MAC Address sudah terdaftar'
        );
    }

    $leases = $this->mikrotik(
        'get',
        '/rest/ip/dhcp-server/lease'
    );

    if (!$leases->successful()) {

        return back()->with(
            'error',
            'Gagal mengambil DHCP Lease MikroTik'
        );
    }

    $lease = collect(
        $leases->json()
    )->first(function ($item)
    use ($macAddress) {

        return strtoupper(
            trim(
                $item['mac-address']
                ?? ''
            )
        ) === $macAddress;
    });

    if (!$lease) {

        return back()->with(
            'error',
            'MAC Address tidak ditemukan pada DHCP Lease MikroTik'
        );
    }
    
    // Ubah lease menjadi static jika masih dynamic
if (
    isset($lease['dynamic']) &&
    $lease['dynamic'] === true &&
    isset($lease['.id'])
) {

    $makeStatic = $this->mikrotik(
        'put',
        '/rest/ip/dhcp-server/lease/' .
        urlencode($lease['.id']) .
        '/make-static'
    );

    if (!$makeStatic->successful()) {

        return back()->with(
            'error',
            'Gagal mengubah DHCP Lease menjadi Static'
        );
    }

    // Ambil ulang data lease agar mendapatkan informasi terbaru
    $lease = $this->mikrotik(
        'get',
        '/rest/ip/dhcp-server/lease/' .
        urlencode($lease['.id'])
    )->json();
}

    $hostname =
        $lease['host-name']
        ?? null;

    $deviceName =
        $request->filled('nama_device')
        ? $request->nama_device
        : (
            $hostname
            ?: 'Unknown Device'
        );

    $device = Device::create([

        'building_id' =>
            $request->building_id,

        'device_type_id' =>
            $request->device_type_id,

        'nama_device' =>
            $deviceName,

        'hostname' =>
            $hostname,

        'ip_address' =>
            $lease['address'],

        'mac_address' =>
            $macAddress,

        'interface' =>
            $request->interface,

        'status' =>
            'down',

        'last_seen_at' =>
            null,

        'mikrotik_lease_id' =>
            $lease['.id']
            ?? null,
    ]);

    $upScript = '
:local hostIP $"host";
:local hostName [/tool/netwatch/get [find where host=$hostIP] name];

:if ($hostName = "") do={
    :set hostName "Tanpa-Nama";
}

:local botToken "8755055036:AAHNRL2-B5wzjzTQGOH-2zm10N1XO3RjDkM";
:local chatID "-5219053463";

/tool fetch \
url=("https://api.telegram.org/bot" . $botToken . "/sendMessage") \
http-method=post \
http-data=("chat_id=" . $chatID . "&text=UP%20-%20NETWATCH%20ALERT%0AHost:%20" . $hostName . "%0AIP:%20" . $hostIP . "%0AStatus:%20ONLINE") \
keep-result=no;

/tool fetch \
url="https://nmspoliban.my.id/api/netwatch" \
http-method=post \
http-header-field="Content-Type: application/x-www-form-urlencoded" \
http-data=("api_key=NMSPOLIBAN2026&ip_address=" . $hostIP . "&hostname=" . $hostName . "&status=up") \
output=user;

:log info ("Netwatch UP : " . $hostName);
';

$downScript = '
:local hostIP $"host";
:local hostName [/tool/netwatch/get [find where host=$hostIP] name];

:if ($hostName = "") do={
    :set hostName "Tanpa-Nama";
}

:local botToken "8755055036:AAHNRL2-B5wzjzTQGOH-2zm10N1XO3RjDkM";
:local chatID "-5219053463";

/tool fetch \
url=("https://api.telegram.org/bot" . $botToken . "/sendMessage") \
http-method=post \
http-data=("chat_id=" . $chatID . "&text=DOWN%20-%20NETWATCH%20ALERT%0AHost:%20" . $hostName . "%0AIP:%20" . $hostIP . "%0AStatus:%20OFFLINE") \
keep-result=no;

/tool fetch \
url="https://nmspoliban.my.id/api/netwatch" \
http-method=post \
http-header-field="Content-Type: application/x-www-form-urlencoded" \
http-data=("api_key=NMSPOLIBAN2026&ip_address=" . $hostIP . "&hostname=" . $hostName . "&status=down") \
output=user;

:log error ("Netwatch DOWN : " . $hostName);
';

    $netwatch = $this->mikrotik(
        'put',
        '/rest/tool/netwatch',
        [
            'name' => 
                $device->nama_device,

            'host' =>
                $device->ip_address,

            'interval' =>
                '10s',

            'timeout' =>
                '3s',

            'up-script' =>
                $upScript,

            'down-script' =>
                $downScript
        ]
    );

   if (!$netwatch->successful()) {

    dd([
        'status' => $netwatch->status(),
        'body'   => $netwatch->body(),
        'json'   => $netwatch->json()
    ]);
}

    sleep(1);

    $netwatchList = $this->mikrotik(
        'get',
        '/rest/tool/netwatch'
    );

    if ($netwatchList->successful()) {

        $netwatchData = collect(
            $netwatchList->json()
        )->first(function ($item)
        use ($device) {

            return (
                $item['host']
                ?? ''
            ) === $device->ip_address;
        });

        if ($netwatchData) {

            $device->update([

                'mikrotik_netwatch_id' =>
                    $netwatchData['.id']
                    ?? null

            ]);
        }
    }

    return back()->with(
        'success',
        'Device berhasil ditambahkan'
    );
}

    public function update(
        Request $request,
        Device $device
    ) {
        $request->validate([
            'nama_device' => 'required',
            'ip_address' => 'required|ip'
        ]);

        $device->update([
            'nama_device' =>
                $request->nama_device,
            'ip_address' =>
                $request->ip_address
        ]);

        if (
            $device->mikrotik_netwatch_id
        ) {

            $this->mikrotik(
                'patch',
                '/rest/tool/netwatch/' .
                $device->mikrotik_netwatch_id,
                [
                    'name' =>
                        $request->nama_device,
                    'host' =>
                        $request->ip_address
                ]
            );
        }

        return back()->with(
            'success',
            'Device berhasil diupdate'
        );
    }

    public function destroy(Device $device)
    {
        if (
            $device->mikrotik_netwatch_id
        ) {

            $this->mikrotik(
                'delete',
                '/rest/tool/netwatch/' .
                $device->mikrotik_netwatch_id
            );
        }

        $device->delete();

        return back()->with(
            'success',
            'Device berhasil dihapus'
        );
    }

    // public function syncStatus()
    // {
    //     $netwatchs = $this->mikrotik(
    //         'get',
    //         '/rest/tool/netwatch'
    //     );

    //     if (!$netwatchs->successful()) {
    //         return;
    //     }

    //     $netwatchCollection = collect(
    //         $netwatchs->json()
    //     );

    //     foreach (
    //         Device::all()
    //         as $device
    //     ) {

    //         $netwatch = $netwatchCollection
    //             ->firstWhere(
    //                 '.id',
    //                 $device->mikrotik_netwatch_id
    //             );

    //         if (!$netwatch) {
    //             continue;
    //         }

    //         $status =
    //             ($netwatch['status'] ?? '')
    //             === 'up'
    //             ? 'up'
    //             : 'down';

    //         $device->update([
    //             'status' => $status,
    //             'last_seen_at' => now()
    //         ]);
    //     }
    // }

    // public function totalUsers()
    // {
    //     $arp = $this->mikrotik(
    //         'get',
    //         '/rest/ip/arp'
    //     );

    //     if (!$arp->successful()) {
    //         return 0;
    //     }

    //     return collect(
    //         $arp->json()
    //     )
    //     ->where('dynamic', true)
    //     ->count();
    // }
}