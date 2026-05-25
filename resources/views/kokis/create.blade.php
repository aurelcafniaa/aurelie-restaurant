@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Tambah Koki</h2>

    <br>

    <form action="/kokis" method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Koki</label>

            <input
                type="text"
                name="nama_koki"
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
            >

        </div>

        <div class="form-group">

            <label>Shift</label>

            <select
                name="shift"
                class="form-control"
            >

                <option value="Pagi">Pagi</option>
                <option value="Siang">Siang</option>
                <option value="Malam">Malam</option>

            </select>

        </div>

        <button class="btn btn-success">

            Simpan

        </button>

    </form>

</div>

@endsection