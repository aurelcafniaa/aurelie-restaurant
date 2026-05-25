@extends('layouts.app')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center;">

        <h2>Data Koki</h2>

        <a href="/kokis/create" class="btn btn-primary">
            + Tambah Koki
        </a>

    </div>

    <table>

        <tr>

            <th>Nama Koki</th>
            <th>No HP</th>
            <th>Shift</th>
            <th>Aksi</th>

        </tr>

        @foreach($kokis as $koki)

        <tr>

            <td>{{ $koki->nama_koki }}</td>

            <td>{{ $koki->no_hp }}</td>

            <td>{{ $koki->shift }}</td>

            <td>

                <a
                    href="/kokis/{{ $koki->id }}/edit"
                    class="btn btn-warning"
                >
                    Edit
                </a>

                <form
                    action="/kokis/{{ $koki->id }}"
                    method="POST"
                    style="display:inline-block;"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger"
                        onclick="return confirm('Yakin hapus koki?')"
                    >
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

</div>

@endsection