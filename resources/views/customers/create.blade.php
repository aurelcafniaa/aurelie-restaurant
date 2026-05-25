@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Tambah Customer</h2>

    <br>

    <form action="/customers" method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Customer</label>

            <input
                type="text"
                name="nama_pelanggan"
                class="form-control"
                required
            >

        </div>

        <div class="form-group">

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                class="form-control"
                required
            >

        </div>

        <div class="form-group">

            <label>Alamat</label>

            <textarea
                name="alamat"
                class="form-control"
            ></textarea>

        </div>

        <button class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

@endsection