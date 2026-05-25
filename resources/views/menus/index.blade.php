@extends('layouts.app')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center;">

        <h2>Data Menu</h2>

        <a href="/menus/create" class="btn btn-primary">
            + Tambah Menu
        </a>

    </div>

    <table>

        <tr>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($menus as $menu)

        <tr>

            <td>

                <img
                    src="{{ asset('menu_images/' . $menu->gambar) }}"
                    class="menu-image"
                >

            </td>

            <td>
                {{ $menu->nama_menu }}
            </td>

            <td>
                Rp {{ number_format($menu->harga) }}
            </td>

            <td>
                {{ $menu->kategori }}
            </td>

            <td>
                {{ $menu->stok }}
            </td>

            <td>

                <a
                    href="/menus/{{ $menu->id }}/edit"
                    class="btn btn-warning"
                >
                    Edit
                </a>

                <form
                    action="/menus/{{ $menu->id }}"
                    method="POST"
                    style="display:inline-block;"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger"
                        onclick="return confirm('Yakin hapus menu?')"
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