@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Jenis Device</h3>

    <form
        action="{{ route('management.device-types.store') }}"
        method="POST">

        @csrf

        <div class="row">

            <div class="col-md-6">

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Nama Jenis Device">

            </div>

            <div class="col-md-2">

                <button
                    class="btn btn-success">
                    Simpan
                </button>

            </div>

        </div>

    </form>

    <hr>

    <table class="table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @foreach($deviceTypes as $type)

            <tr>
                <td>{{ $type->id }}</td>
                <td>{{ $type->nama }}</td>
                <td>
                    <div class="btn-action-group">
                    <form action="{{ route('device-types.destroy', $type->id) }}" method="POST"
                            onsubmit="return confirm('Hapus jenis device ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" title="Hapus">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 2v6M14 11v6"/>
                        </svg>
                        </button>
                    </form>
                    </div>
                </td>
            </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection