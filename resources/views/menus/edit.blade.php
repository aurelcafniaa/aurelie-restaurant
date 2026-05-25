@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Edit Menu</h2>

    <br>

    <form
        action="/menus/{{ $menu->id }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-group">

            <label>Nama Menu</label>

            <input
                type="text"
                name="nama_menu"
                class="form-control"
                value="{{ $menu->nama_menu }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="{{ $menu->harga }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Kategori</label>

            <select
                name="kategori"
                class="form-control"
            >

                <option
                    value="Makanan"
                    {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}
                >
                    Makanan
                </option>

                <option
                    value="Minuman"
                    {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}
                >
                    Minuman
                </option>

                <option
                    value="Snack"
                    {{ $menu->kategori == 'Snack' ? 'selected' : '' }}
                >
                    Snack
                </option>

            </select>

        </div>

        <div class="form-group">

            <label>Stok</label>

            <input
                type="number"
                name="stok"
                class="form-control"
                value="{{ $menu->stok }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Gambar Sekarang</label>

            <br><br>

            <img
                src="{{ asset('menu_images/' . $menu->gambar) }}"
                class="menu-image"
            >

        </div>

        <div class="form-group">

            <label>Ganti Gambar</label>

            <input
                type="file"
                name="gambar"
                class="form-control"
            >

        </div>

        <button class="btn btn-success">

            Update

        </button>

    </form>

</div>

@endsection