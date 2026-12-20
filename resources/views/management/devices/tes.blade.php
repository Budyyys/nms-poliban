<!DOCTYPE html>
<html>
<head>
    <title>Device</title>
</head>
<body>

<h1>Manajemen Device</h1>

<p>Total Device: {{ $devices->count() }}</p>

<hr>

<form method="POST" action="{{ route('tes.store') }}">
    @csrf

    <p>
        Gedung:
        <select name="building_id" required>
            <option value="">Pilih Gedung</option>

            @foreach($buildings as $building)
                <option value="{{ $building->id }}">
                    {{ $building->nama_bangunan }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        Tipe Device:
        <select name="device_type_id" required>
            <option value="">Pilih Tipe</option>

            @foreach($deviceTypes as $type)
                <option value="{{ $type->id }}">
                    {{ $type->nama }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        Nama Device:
        <input
            type="text"
            name="nama_device">
    </p>

    <p>
        MAC Address:
        <input
            type="text"
            name="mac_address"
            required>
    </p>

    <button type="submit">
        Simpan
    </button>

</form>

<hr>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Nama Device</th>
        <th>IP</th>
        <th>MAC</th>
        <th>Status</th>
    </tr>

    @foreach($devices as $device)

        <tr>

            <td>
                {{ $device->id }}
            </td>

            <td>
                {{ $device->nama_device }}
            </td>

            <td>
                {{ $device->ip_address }}
            </td>

            <td>
                {{ $device->mac_address }}
            </td>

            <td>
                {{ $device->status }}
            </td>

        </tr>

    @endforeach

</table>

</body>
</html>