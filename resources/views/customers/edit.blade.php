@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Edit Customer</h2>

    <br>

    <form
        action="/customers/{{ $customer->id }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        <div class="form-group">

            <label>Nama Customer</label>

            <input
                type="text"
                name="nama_pelanggan"
                class="form-control"
                value="{{ $customer->nama_pelanggan }}"
                required
            >

        </div>

        <div class="form-group">

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                class="form-control"
                value="{{ $customer->no_hp }}"
                required
            >

        </div>

        <div class="form-group">

            <label>Alamat</label>

            <textarea
                name="alamat"
                class="form-control"
            >{{ $customer->alamat }}</textarea>

        </div>

        <button class="btn btn-success">

            Update

        </button>

    </form>

</div>

@endsection