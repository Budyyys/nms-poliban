<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\DeviceReplacement;
use App\Models\DeviceReplacementRequest;
use App\Models\Ticket;
use App\Models\TicketHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class DeviceReplacementController extends Controller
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

    /**
     * Helper Request MikroTik
     */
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

    /**
     * Proses Pergantian Perangkat
     */
    public function replace(
        Request $request,
        DeviceReplacementRequest $replacementRequest
    ) {

        $request->validate([
            'mac_address' => [
                'required',
                'string'
            ],
            'interface' => [
                'required',
                'string'
            ]
        ]);

        /**
         * Pastikan sudah di approve
         */
        if ($replacementRequest->status != 'approved') {

            return back()->with(
                'error',
                'Permohonan belum disetujui Kepala UPA.'
            );
        }

        /**
         * Ambil Device Lama
         */
        $device = Device::findOrFail(
            $replacementRequest->device_id
        );

        /**
         * MAC Baru
         */
        $newMac = strtoupper(
            trim(
                $request->mac_address
            )
        );

        /**
         * Pastikan MAC belum dipakai
         */
        $exists = Device::where(
            'mac_address',
            $newMac
        )
        ->where(
            'id',
            '!=',
            $device->id
        )
        ->exists();

        if ($exists) {

            return back()->with(
                'error',
                'MAC Address sudah digunakan perangkat lain.'
            );
        }

        /**
         * Cari DHCP Lease berdasarkan MAC baru
         */
        $lease = $this->findLeaseByMac(
            $newMac
        );

        if (!$lease) {

            return back()->with(
                'error',
                'MAC Address tidak ditemukan pada DHCP Lease MikroTik.'
            );
        }

        /**
         * Jadikan Static jika masih Dynamic
         */
        $lease = $this->makeStaticLease(
            $lease
        );

        if (!$lease) {

            return back()->with(
                'error',
                'Gagal membuat DHCP Lease menjadi Static.'
            );
        }

        /**
         * Ambil Hostname
         */
        $hostname = $lease['host-name']
            ?? null;

        /**
         * Nama Device
         */
        $deviceName = $request->filled(
            'nama_device'
        )
        ? $request->nama_device
        : (
            $hostname
            ?: $device->nama_device
        );

        /**
         * Mulai Transaction
         */
        DB::beginTransaction();

try {

    /**
     * Hapus Netwatch Lama
     */
    if (!$this->deleteNetwatch($device)) {

        throw new \Exception(
            'Gagal menghapus Netwatch lama.'
        );

    }

    /**
     * Buat Netwatch Baru
     */
    $newNetwatchId = $this->createNetwatch(
        $deviceName,
        $lease['address']
    );

    if (!$newNetwatchId) {

        throw new \Exception(
            'Gagal membuat Netwatch baru.'
        );

    }

    /**
     * Simpan histori pergantian perangkat
     */
    DeviceReplacement::create([

        'device_id' => $device->id,

        'ticket_id' => $replacementRequest->ticket_id,

        'replacement_request_id' => $replacementRequest->id,

        'old_ip_address' => $device->ip_address,

        'new_ip_address' => $lease['address'],

        'old_mac_address' => $device->mac_address,

        'new_mac_address' => $newMac,

        'old_hostname' => $device->hostname,

        'new_hostname' => $hostname,

        'replaced_by' => Auth::id(),

        'replaced_at' => now()

    ]);

    /**
     * Update Device
     */
    $device->update([

        'nama_device' => $deviceName,

        'hostname' => $hostname,

        'ip_address' => $lease['address'],

        'mac_address' => $newMac,

        'interface' => $request->interface,

        'mikrotik_lease_id' => $lease['.id'] ?? null,

        'mikrotik_netwatch_id' => $newNetwatchId,

        'status' => 'down',

        'last_seen_at' => null

    ]);

    /**
     * Update Request
     */
    $replacementRequest->update([

        'status' => 'completed',

        'completed_at' => now(),

        'completed_by' => Auth::id()

    ]);

    /**
     * Ticket History
     */
    TicketHistory::create([

        'ticket_id' => $replacementRequest->ticket_id,

        'user_id' => Auth::id(),

        'action' => 'Pergantian Perangkat',

        'notes' =>
            'Perangkat berhasil diganti.' .

            "\n\nIP Lama : " .
            $device->getOriginal('ip_address') .

            "\nIP Baru : " .
            $lease['address'] .

            "\nMAC Lama : " .
            $device->getOriginal('mac_address') .

            "\nMAC Baru : " .
            $newMac

    ]);

    /**
     * Update Ticket
     */
    Ticket::where(
        'id',
        $replacementRequest->ticket_id
    )->update([

        'status' => 'waiting_review'

    ]);

    /**
 * Kirim Notifikasi Telegram
 */
$ticket = Ticket::with([
    'building',
    'device',
    'assignment.technician'
])->find($replacementRequest->ticket_id);

\App\Services\TicketService::send(

"🛠 <b>Pergantian Perangkat Berhasil</b>\n\n".

"🎫 <b>No. Tiket</b>\n".
$ticket->ticket_number."\n\n".

"🏢 <b>Gedung</b>\n".
($ticket->building->nama_bangunan ?? '-')."\n\n".

"💻 <b>Perangkat</b>\n".
($deviceName)."\n\n".

"👨‍🔧 <b>Teknisi</b>\n".
Auth::user()->name."\n\n".

"🌐 <b>Perubahan Jaringan</b>\n".

"• Hostname Lama : ".
($device->getOriginal('hostname') ?? '-')."\n".

"• Hostname Baru : ".
($hostname ?? '-')."\n\n".

"• IP Lama : ".
$device->getOriginal('ip_address')."\n".

"• IP Baru : ".
$lease['address']."\n\n".

"• MAC Lama : ".
$device->getOriginal('mac_address')."\n".

"• MAC Baru : ".
$newMac."\n\n".

"📡 Interface : ".
$request->interface."\n\n".

"✅ Status : Menunggu Peninjauan Kepala Divisi Jaringan"

);

    DB::commit();

    return back()->with(
        'success',
        'Pergantian perangkat berhasil dilakukan.'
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
     * ======================================================
     * PART 2
     * Method helper akan dibuat pada bagian berikutnya
     * ======================================================
     */
    /**
 * Cari DHCP Lease berdasarkan MAC Address
 */
private function findLeaseByMac(string $macAddress): ?array
{
    $leases = $this->mikrotik(
        'get',
        '/rest/ip/dhcp-server/lease'
    );

    if (!$leases->successful()) {
        return null;
    }

    return collect($leases->json())
        ->first(function ($item) use ($macAddress) {

            return strtoupper(
                trim($item['mac-address'] ?? '')
            ) === strtoupper($macAddress);

        });
}

/**
 * Ubah DHCP Lease menjadi Static
 */
private function makeStaticLease(array $lease): ?array
{
    if (
        isset($lease['dynamic']) &&
        $lease['dynamic'] === true &&
        isset($lease['.id'])
    ) {

        $response = $this->mikrotik(
            'put',
            '/rest/ip/dhcp-server/lease/' .
            urlencode($lease['.id']) .
            '/make-static'
        );

        if (!$response->successful()) {
            return null;
        }

        return $this->mikrotik(
            'get',
            '/rest/ip/dhcp-server/lease/' .
            urlencode($lease['.id'])
        )->json();
    }

    return $lease;
}

/**
 * Hapus Netwatch Lama
 */
private function deleteNetwatch(Device $device): bool
{
    if (!$device->mikrotik_netwatch_id) {
        return true;
    }

    $response = $this->mikrotik(
        'delete',
        '/rest/tool/netwatch/' .
        urlencode($device->mikrotik_netwatch_id)
    );

    return $response->successful();
}

/**
 * Membuat Netwatch Baru
 */
private function createNetwatch(
    string $name,
    string $ip
): ?string
{

    $upScript = '
:local hostIP $"host";
:local hostName [/tool/netwatch/get [find where host=$hostIP] name];

:if ($hostName = "") do={
    :set hostName "Tanpa-Nama";
}

:local botToken "ISI_TOKEN_BOT";
:local chatID "ISI_CHAT_ID";

/tool fetch \
url=("https://api.telegram.org/bot".$botToken."/sendMessage") \
http-method=post \
http-data=("chat_id=".$chatID."&text=UP%20-%20NETWATCH%20ALERT%0AHost:%20".$hostName."%0AIP:%20".$hostIP."%0AStatus:%20ONLINE") \
keep-result=no;

/tool fetch \
url="https://nmspoliban.my.id/api/netwatch" \
http-method=post \
http-header-field="Content-Type: application/x-www-form-urlencoded" \
http-data=("api_key=NMSPOLIBAN2026&ip_address=".$hostIP."&hostname=".$hostName."&status=up") \
output=user;
';

    $downScript = '
:local hostIP $"host";
:local hostName [/tool/netwatch/get [find where host=$hostIP] name];

:if ($hostName = "") do={
    :set hostName "Tanpa-Nama";
}

:local botToken "ISI_TOKEN_BOT";
:local chatID "ISI_CHAT_ID";

/tool fetch \
url=("https://api.telegram.org/bot".$botToken."/sendMessage") \
http-method=post \
http-data=("chat_id=".$chatID."&text=DOWN%20-%20NETWATCH%20ALERT%0AHost:%20".$hostName."%0AIP:%20".$hostIP."%0AStatus:%20OFFLINE") \
keep-result=no;

/tool fetch \
url="https://nmspoliban.my.id/api/netwatch" \
http-method=post \
http-header-field="Content-Type: application/x-www-form-urlencoded" \
http-data=("api_key=NMSPOLIBAN2026&ip_address=".$hostIP."&hostname=".$hostName."&status=down") \
output=user;
';

    $create = $this->mikrotik(
        'put',
        '/rest/tool/netwatch',
        [
            'name' => $name,
            'host' => $ip,
            'interval' => '10s',
            'timeout' => '3s',
            'up-script' => $upScript,
            'down-script' => $downScript
        ]
    );

    if (!$create->successful()) {
        return null;
    }

    sleep(1);

    $list = $this->mikrotik(
        'get',
        '/rest/tool/netwatch'
    );

    if (!$list->successful()) {
        return null;
    }

    $netwatch = collect($list->json())
        ->first(function ($item) use ($ip) {

            return ($item['host'] ?? '') === $ip;

        });

    return $netwatch['.id'] ?? null;
}

}