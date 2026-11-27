<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // Menampilkan form pemesanan
    public function create()
    {
        $services = Service::all();

        return view('orders.create', compact('services'));
    }

    // Menyimpan pemesanan laundry
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'services' => 'required|array|min:1',
            'services.*.id' => 'required|exists:services,id',
            'services.*.quantity' => 'required|numeric|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $totalPrice = 0;

            $order = Order::create([
                'customer_name' => $request->customer_name,
                'no_hp' => $request->no_hp,
                'total_price' => 0,
                'status' => 'Antrean',
            ]);

            foreach ($request->services as $item) {

                $service = Service::findOrFail($item['id']);

                $subtotal = $service->price * $item['quantity'];

                OrderDetail::create([
                    'order_id' => $order->id,
                    'service_id' => $service->id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);

                $totalPrice += $subtotal;
            }

            $order->update([
                'total_price' => $totalPrice,
            ]);
        });

        return redirect()->route('orders.create')
            ->with('success', 'Pemesanan laundry berhasil ditambahkan.');
    }

    // Menampilkan rekap seluruh transaksi
    public function index(Request $request)
    {
        $query = Order::with('orderDetails.service');

        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        // Ringkasan transaksi
        $totalTransaksi = $orders->count();

        $totalAntrean = $orders->where('status', 'Antrean')->count();

        $totalDicuci = $orders->where('status', 'Dicuci')->count();

        $totalSelesai = $orders->where('status', 'Selesai')->count();

        $totalPendapatan = $orders
            ->where('status', 'Selesai')
            ->sum('total_price');

        return view('orders.index', compact(
            'orders',
            'totalTransaksi',
            'totalAntrean',
            'totalDicuci',
            'totalSelesai',
            'totalPendapatan'
        ));
    }

    // Menampilkan detail transaksi
    public function show(Order $order)
    {
        $order->load('orderDetails.service');

        return view('orders.show', compact('order'));
    }

    // Memperbarui status transaksi
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => [
                'required',
                Rule::in(['Antrean', 'Dicuci', 'Selesai']),
            ],
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }
}