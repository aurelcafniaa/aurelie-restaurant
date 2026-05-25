@extends('layouts.app')

@section('content')

<div class="card">

    <h2>Tambah Order</h2>

    <br>

    <form action="/orders" method="POST">

        @csrf

        <div class="form-group">

            <label>Customer</label>

            <select
                name="customer_id"
                class="form-control"
            >

                @foreach($customers as $customer)

                <option value="{{ $customer->id }}">
                    {{ $customer->nama_pelanggan }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="form-group">

            <label>Koki</label>

            <select
                name="koki_id"
                class="form-control"
            >

                <option value="">
                    Pilih Koki
                </option>

                @foreach($kokis as $koki)

                <option value="{{ $koki->id }}">
                    {{ $koki->nama_koki }}
                </option>

                @endforeach

            </select>

        </div>

        <div class="form-group">

            <label>Jenis Pesanan</label>

            <select
                name="jenis_pesanan"
                class="form-control"
            >

                <option value="online">
                    Online
                </option>

                <option value="dine_in">
                    Dine In
                </option>

            </select>

        </div>

        <div class="form-group">

    <label>Pilih Meja</label>

    <select
        name="table_id"
        class="form-control"
    >

        <option value="">
            Pilih Meja
        </option>

        @foreach($tables as $table)

        <option value="{{ $table->id }}">

            {{ $table->nomor_meja }}

            -
            {{ $table->lantai }}

            -
            {{ $table->tipe }}

        </option>

        @endforeach

    </select>

</div>
        <hr><br>

        <h3>Menu Pesanan</h3>

        <br>

        @foreach($menus as $menu)

        <div
            class="menu-card"
        >

            <img
                src="{{ asset('menu_images/' . $menu->gambar) }}"
                class="menu-image"
            >

            <div style="flex:1;">

                <h3>{{ $menu->nama_menu }}</h3>

                <p>
                    Rp {{ number_format($menu->harga) }}
                </p>

                <input
                    type="hidden"
                    name="menu_id[]"
                    value="{{ $menu->id }}"
                >

                <input
                    type="hidden"
                    class="harga-menu"
                    value="{{ $menu->harga }}"
                >

                <label>Jumlah</label>

                <input
                    type="number"
                    name="qty[]"
                    class="form-control qty-input"
                    value="0"
                    min="0"
                >

            </div>

        </div>

        @endforeach

        <br>

        <!-- TOTAL -->

        <div class="total-box">

            <h2>
                Total Harga:
            </h2>

            <h1 id="totalHarga">
                Rp 0
            </h1>

        </div>

        <br>

        <button class="btn btn-success">

            Simpan Order

        </button>

    </form>

</div>

<!-- JAVASCRIPT TOTAL -->

<script>

function hitungTotal()
{
    let total = 0;

    const qtyInputs =
        document.querySelectorAll('.qty-input');

    qtyInputs.forEach((input, index) => {

        const qty =
            parseInt(input.value) || 0;

        const harga =
            parseInt(
                document
                .querySelectorAll('.harga-menu')[index]
                .value
            );

        total += qty * harga;
    });

    document.getElementById('totalHarga')
        .innerHTML =
        'Rp ' + total.toLocaleString('id-ID');
}

document
.querySelectorAll('.qty-input')
.forEach(input => {

    input.addEventListener(
        'input',
        hitungTotal
    );

});

</script>

@endsection