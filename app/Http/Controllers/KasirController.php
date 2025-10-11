<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // =======================
    // Dashboard
    // =======================
    public function index_kasir()
    {
        return view('kasir.dashboard');
    }

    // =======================
    // Transaksi
    // =======================
    public function transaksi()
    {
        $buku = Buku::with(['Tbkategori', 'detail'])->get();
        $kategori = Kategori::all();

        return view('kasir.transaksi', compact('buku', 'kategori'));
    }

    // =======================
    // Checkout (simpan ke DB lalu redirect ke struk)
    // =======================
    public function checkout(Request $request)
    {
        $cart = $request->input('cart');
        if (is_string($cart)) {
            $cart = json_decode($cart, true);
        }

        if (!is_array($cart) || count($cart) === 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong!'], 400);
        }

        $kasir = Auth::user();

        DB::beginTransaction();
        try {
            $totalItem = 0;
            $totalBelanja = 0;
            $totalLaba = 0;

            foreach ($cart as $item) {
                $totalItem += $item['qty'];
                $totalBelanja += $item['qty'] * $item['harga'];

                // kalau kamu punya kolom modal di tabel detail
                $buku = Buku::with('detail')->find($item['id'] ?? $item['buku_id'] ?? null);
                $modal = $buku && $buku->detail ? ($buku->detail->modal ?? 0) : 0;
                $laba = ($item['harga'] - $modal) * $item['qty'];
                $totalLaba += $laba;
            }

            $transaksi = Transaksi::create([
                'kasir_id'      => $kasir->id,
                'tanggal'       => now(),
                'total_item'    => $totalItem,
                'total_belanja' => $totalBelanja,
                'total_laba'    => $totalLaba,
            ]);

            $updated = [];

            foreach ($cart as $id => $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'buku_id'      => $id,
                    'qty'          => $item['qty'],
                    'harga'        => $item['harga'],
                    'subtotal'     => $item['qty'] * $item['harga'],
                ]);

                $buku = Buku::with('detail')->find($id);
                if ($buku && $buku->detail) {
                    $buku->detail->stok -= $item['qty'];
                    if ($buku->detail->stok < 0) $buku->detail->stok = 0;
                    $buku->detail->save();

                    $updated[] = ['id' => $id, 'stok' => $buku->detail->stok];
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'redirect' => route('kasir.struk', $transaksi->id),
                'updated' => $updated,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // =======================
    // Riwayat Transaksi
    // =======================
    public function riwayatTransaksi()
    {
        $riwayat = Transaksi::with(['kasir', 'detail.buku'])
            ->orderBy('tanggal', 'desc')
            ->get();

        $total_penjualan = $riwayat->sum('total_belanja');
        $total_laba = $riwayat->sum('total_laba');

        return view('kasir.riwayat-transaksi', compact('riwayat', 'total_penjualan', 'total_laba'));
    }

    public function riwayatKasir()
    {
        $kasirData = Transaksi::select('kasir_id', DB::raw('DATE(tanggal) as tanggal'), DB::raw('COUNT(*) as total_transaksi'), DB::raw('SUM(total_item) as total_item'), DB::raw('SUM(total_belanja) as total_belanja'))
            ->groupBy('kasir_id', DB::raw('DATE(tanggal)'))
            ->with('kasir')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('kasir.riwayat-kasir', compact('kasirData'));
    }

    // =======================
    // Update Stok via AJAX
    // =======================
    public function updateStokAjax(Request $request)
    {
        $cart = $request->input('cart');
        $cart = json_decode($cart, true);

        if (!is_array($cart)) {
            return response()->json(['error' => 'Data tidak valid'], 400);
        }

        try {
            $updated = [];

            foreach ($cart as $id => $item) {
                $buku = \App\Models\Buku::with('detail')->find($id);

                if ($buku && $buku->detail) {
                    $buku->detail->stok -= $item['qty'];
                    if ($buku->detail->stok < 0) $buku->detail->stok = 0;
                    $buku->detail->save();

                    $updated[] = [
                        'id' => $id,
                        'stok' => $buku->detail->stok
                    ];
                }
            }

            return response()->json(['success' => true, 'updated' => $updated]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Real-time Stok Update (bisa +1 atau -1)
    public function updateStokRealtime(Request $request)
    {
        $id = $request->id;
        $change = (int)$request->change; // bisa +1 atau -1

        $buku = \App\Models\Buku::with('detail')->find($id);
        if (!$buku || !$buku->detail) {
            return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan'], 404);
        }

        $stokBaru = $buku->detail->stok + $change;

        if ($stokBaru < 0) {
            return response()->json(['success' => false, 'message' => 'Stok tidak cukup'], 400);
        }

        $buku->detail->stok = $stokBaru;
        $buku->detail->save();

        return response()->json(['success' => true, 'stok' => $stokBaru]);
    }

    // Detail Transaksi via AJAX
    public function getDetailTransaksi($id)
    {
        $transaksi = Transaksi::with('detail.buku')->find($id);

        if (!$transaksi) {
            return response()->json(['success' => false]);
        }

        $details = $transaksi->detail->map(function ($d) {
            return [
                'judul_buku' => $d->buku->judul_buku ?? '-',
                'harga' => $d->harga,
                'qty' => $d->qty,
            ];
        });

        return response()->json([
            'success' => true,
            'details' => $details
        ]);
    }

    // =======================
    // Struk
    // =======================
    public function struk($id)
    {
        $transaksi = Transaksi::with(['kasir', 'detail.buku'])->findOrFail($id);

        return view('kasir.checkout', compact('transaksi'));
    }
}
