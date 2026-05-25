@extends('layouts.app')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center;">

        <h2>Data Customers</h2>

        <a href="/customers/create" class="btn btn-primary">
            + Tambah Customer
        </a>

    </div>

    <table>

        <tr>

            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>

        </tr>

        @foreach($customers as $customer)

        <tr>

            <td>
                {{ $customer->nama_pelanggan }}
            </td>

            <td>
                {{ $customer->no_hp }}
            </td>

            <td>
                {{ $customer->alamat }}
            </td>

            <td>

                <a
                    href="/customers/{{ $customer->id }}/edit"
                    class="btn btn-warning"
                >
                    Edit
                </a>

                <form
                    action="/customers/{{ $customer->id }}"
                    method="POST"
                    style="display:inline-block;"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger"
                        onclick="return confirm('Yakin hapus customer?')"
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