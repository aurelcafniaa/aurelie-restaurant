@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">
    Data Meja Restaurant
</h1>

<!-- LANTAI 1 -->

<div class="card">

    <h2>Lantai 1</h2>

    <br>

    <div class="table-grid">

        @foreach($tables->where('lantai', 'Lantai 1') as $table)

        <div
        class="
            meja-card
            {{ strtolower($table->tipe) }}
            {{ $table->status }}
        "
    >

            <h3>
                {{ $table->nomor_meja }}
            </h3>

            <p>
                {{ $table->tipe }}
            </p>

            <span>
                {{ $table->status }}
            </span>

        </div>

        @endforeach

    </div>

</div>

<br>

<!-- LANTAI 2 -->

<div class="card">

    <h2>Lantai 2</h2>

    <br>

    <div class="table-grid">

        @foreach($tables->where('lantai', 'Lantai 2') as $table)

        <div
    class="
        meja-card
        {{ strtolower($table->tipe) }}
        {{ $table->status }}
    "
>

            <h3>
                {{ $table->nomor_meja }}
            </h3>

            <p>
                {{ $table->tipe }}
            </p>

            <span>
                {{ $table->status }}
            </span>

        </div>

        @endforeach

    </div>

</div>

@endsection