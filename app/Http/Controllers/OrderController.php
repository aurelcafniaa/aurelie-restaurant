<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Koki;
use App\Models\Customer;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'customer',
            'koki',
            'table'
        ])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();

        $menus = Menu::all();

        $kokis = Koki::all();

        // HANYA MEJA KOSONG

        $tables = Table::where(
            'status',
            'kosong'
        )->get();

        return view('orders.create', compact(
            'customers',
            'menus',
            'kokis',
            'tables'
        ));
    }

    public function store(Request $request)
    {
        $order = Order::create([

            'no_pesanan' =>
                'ORD-' . rand(1000,9999),

            'customer_id' =>
                $request->customer_id,

            'koki_id' =>
                $request->koki_id,

            'jenis_pesanan' =>
                $request->jenis_pesanan,

            // TABLE ID

            'table_id' =>
                $request->table_id,

            'status' =>
                'waiting',

            'total_harga' =>
                0,

            'tanggal_pesanan' =>
                now()

        ]);

        // MEJA JADI TERISI

        if($request->table_id)
        {
            Table::where(
                'id',
                $request->table_id
            )->update([

                'status' => 'terisi'

            ]);
        }

        $total = 0;

        foreach ($request->menu_id as $key => $menu_id)
        {
            $menu = Menu::findOrFail($menu_id);

            $qty = $request->qty[$key];

            // SKIP kalau qty 0

            if($qty <= 0)
            {
                continue;
            }

            $subtotal =
                $menu->harga * $qty;

            OrderItem::create([

                'order_id' =>
                    $order->id,

                'menu_id' =>
                    $menu_id,

                'qty' =>
                    $qty,

                'subtotal' =>
                    $subtotal

            ]);

            $total += $subtotal;
        }

        $order->update([
            'total_harga' => $total
        ]);

        return redirect('/orders')
            ->with(
                'success',
                'Pesanan berhasil dibuat 🍽️'
            );
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);

        $customers = Customer::all();

        $kokis = Koki::all();

        $tables = Table::all();

        return view('orders.edit', compact(
            'order',
            'customers',
            'kokis',
            'tables'
        ));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->update([

            'customer_id' =>
                $request->customer_id,

            'koki_id' =>
                $request->koki_id,

            'jenis_pesanan' =>
                $request->jenis_pesanan,

            'table_id' =>
                $request->table_id,

            'status' =>
                $request->status

        ]);

        return redirect('/orders')
            ->with(
                'success',
                'Pesanan berhasil diupdate ✨'
            );
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);

        // KOSONGKAN MEJA

        if($order->table_id)
        {
            Table::where(
                'id',
                $order->table_id
            )->update([

                'status' => 'kosong'

            ]);
        }

        $order->delete();

        return redirect('/orders')
            ->with(
                'success',
                'Pesanan berhasil dihapus 🗑️'
            );
    }

    public function selesai($id)
    {
        $order = Order::findOrFail($id);

        $order->update([

            'status' =>
                'selesai',

            'selesai_pada' =>
                now()

        ]);

        // MEJA JADI KOSONG

        if($order->table_id)
        {
            Table::where(
                'id',
                $order->table_id
            )->update([

                'status' => 'kosong'

            ]);
        }

        if($order->jenis_pesanan == 'online')
        {
            $pesan =
                'Pesanan sudah sampai tujuan! ✅';
        }
        else
        {
            $pesan =
    'Pelanggan sudah selesai makan di meja '
    . $order->table->nomor_meja .
    ' 🍽️';
        }

        return redirect('/orders')
            ->with('success', $pesan);
    }

    public function proses($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 'diproses'
        ]);

        return redirect('/orders')
            ->with(
                'success',
                'Pesanan sedang dimasak 🍳'
            );
    }

    public function siap($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 'siap_disajikan'
        ]);

        return redirect('/orders')
            ->with(
                'success',
                'Pesanan telah selesai dimasak oleh koki 👨‍🍳 Siap di ambil'
            );
    }

    public function antar($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => 'diantar'
        ]);

        if($order->jenis_pesanan == 'online')
        {
            $pesan =
                'Kurir sedang menuju alamat pelanggan 🚚';
        }
        else
        {
            $pesan =
                'Waitress mengantarkan ke meja '
                . $order->table->nomor_meja .
                ' 🍽️';
        }

        return redirect('/orders')
            ->with('success', $pesan);
    }
}