@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Tambah Menu</h2>

    <br>

    <form
        action="/menus"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="form-group">

            <label>Nama Menu</label>

            <input
                type="text"
                name="nama_menu"
                class="form-control"
                required
            >

        </div>

        <div class="form-group">

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                class="form-control"
                required
            >

        </div>

        <div class="form-group">

            <label>Kategori</label>

            <select
                name="kategori"
                class="form-control"
            >

                <option value="Makanan">
                    Makanan
                </option>

                <option value="Minuman">
                    Minuman
                </option>

                <option value="Snack">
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
                required
            >

        </div>

        <div class="form-group">

            <label>Gambar</label>

            <input
                type="file"
                name="gambar"
                class="form-control"
                required
            >

        </div>

        <button class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

@endsection