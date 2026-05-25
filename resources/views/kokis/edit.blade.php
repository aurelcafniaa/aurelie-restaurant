@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Edit Koki</h2>

    <br>

    <form
        action="/kokis/{{ $koki->id }}"
        method="POST"
    >

        @csrf
        @method('PUT')

        <div class="form-group">

            <label>Nama Koki</label>

            <input
                type="text"
                name="nama_koki"
                class="form-control"
                value="{{ $koki->nama_koki }}"
                required
            >

        </div>

        <div class="form-group">

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                class="form-control"
                value="{{ $koki->no_hp }}"
            >

        </div>

        <div class="form-group">

            <label>Shift</label>

            <select
                name="shift"
                class="form-control"
            >

                <option
                    value="Pagi"
                    {{ $koki->shift == 'Pagi' ? 'selected' : '' }}
                >
                    Pagi
                </option>

                <option
                    value="Siang"
                    {{ $koki->shift == 'Siang' ? 'selected' : '' }}
                >
                    Siang
                </option>

                <option
                    value="Malam"
                    {{ $koki->shift == 'Malam' ? 'selected' : '' }}
                >
                    Malam
                </option>

            </select>

        </div>

        <button class="btn btn-success">

            Update

        </button>

    </form>

</div>

@endsection