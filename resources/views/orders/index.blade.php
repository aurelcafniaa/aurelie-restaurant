@extends('layouts.app')

@section('content')

<div class="card">

    <div
        style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        "
    >

        <h2>Data Orders</h2>

        <a href="/orders/create" class="btn btn-primary">
            + Tambah Order
        </a>

    </div>

    <!-- SEARCH -->

    <input
        type="text"
        id="searchInput"
        class="form-control"
        placeholder="Cari pesanan..."
    >

    <table>

        <tr>

            <th>No Pesanan</th>
            <th>Customer</th>
            <th>Koki</th>
            <th>Jenis</th>
            <th>No Meja</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>

        </tr>

        @foreach($orders as $order)

        <tr>

            <td>{{ $order->no_pesanan }}</td>

            <td>
                {{ $order->customer->nama_pelanggan }}
            </td>

            <td>
                {{ $order->koki->nama_koki ?? '-' }}
            </td>

            <td>
                {{ $order->jenis_pesanan }}
            </td>

            <td>
                {{ $order->table->nomor_meja ?? '-' }}
            </td>

            <td>
                Rp {{ number_format($order->total_harga) }}
            </td>

            <td>

                <span class="status {{ $order->status }}">
                    {{ $order->status }}
                </span>

            </td>

            <td>

                @if($order->status == 'waiting')

                    <a
                        href="/orders/proses/{{ $order->id }}"
                        class="btn btn-warning"
                    >
                        Proses
                    </a>

                @elseif($order->status == 'diproses')

                    <a
                        href="/orders/siap/{{ $order->id }}"
                        class="btn btn-primary"
                    >
                        Siap
                    </a>

                @elseif($order->status == 'siap_disajikan')

                    <a
                        href="/orders/antar/{{ $order->id }}"
                        class="btn btn-warning"
                    >
                        Antar
                    </a>

                @elseif($order->status == 'diantar')

                    <a
                        href="/orders/selesai/{{ $order->id }}"
                        class="btn btn-success"
                    >
                        Selesai
                    </a>

                @else

                    <button
                        class="btn"
                        style="background:gray; color:white;"
                        disabled
                    >
                        Selesai
                    </button>

                @endif

            </td>

        </tr>

        @endforeach

    </table>

</div>

<!-- SEARCH REALTIME -->

<script>

const searchInput =
    document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

    const filter =
        searchInput.value.toLowerCase();

    const rows =
        document.querySelectorAll('table tr');

    rows.forEach((row, index) => {

        if(index === 0) return;

        const text =
            row.innerText.toLowerCase();

        row.style.display =
            text.includes(filter)
            ? ''
            : 'none';
    });

});

</script>

@endsection