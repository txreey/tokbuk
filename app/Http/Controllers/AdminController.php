<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Detail;
use App\Models\User;
use App\Models\Kategori;

class AdminController extends Controller
{
    // =======================
    // Dashboard
    // =======================
    public function index_admin()
    {
        $totalUsers = User::count();
        $totalBuku = Buku::with('Tbkategori')->count();
        $totalKategori = Kategori::count();
        $bukuTerbaru = Buku::with('detail')->latest()->take(8)->get();

        $buku = Buku::latest()->take(20)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalBuku', 'totalKategori', 'bukuTerbaru'));
    }

    // =======================
    // Halaman Data Buku
    // =======================
    public function showBuku($id)
    {
        $buku = Buku::with(['Tbkategori', 'detail'])->findOrFail($id);

        return response()->json([
            'kode_buku'   => $buku->kode_buku,
            'judul_buku'  => $buku->judul_buku,
            'penerbit'    => $buku->penerbit,
            'pengarang'   => $buku->pengarang,
            'tahun_terbit' => $buku->tahun_terbit,
            'kategori'    => $buku->Tbkategori->kategori ?? '',
            'jenis'       => $buku->Tbkategori->jenis ?? '',
            'stok'        => $buku->detail->stok ?? 0,
            'harga'       => $buku->detail->harga ?? 0,
            'cover'       => $buku->cover,
        ]);
    }

    public function buku(Request $request)
    {
        $keyword = $request->keyword;

        $buku = Buku::with('Tbkategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('judul_buku', 'like', "%$keyword%")
                    ->orWhere('penerbit', 'like', "%$keyword%")
                    ->orWhere('pengarang', 'like', "%$keyword%");
            })
            ->paginate(5)
            ->withQueryString(); // pagination + query string

        return view('admin.buku', compact('buku', 'keyword'));
    }

    public function createBuku()
    {
        $data = [
            'kategori_buku' => Kategori::all(),
        ];
        return view('admin.create_buku', $data);
    }

    public function storeBuku(Request $request)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required',
            'penerbit'     => 'required',
            'pengarang'    => 'required',
            'tahun_terbit' => 'required|integer',
            'cover'        => 'nullable|image|max:2048',
            'kategori_id'  => 'required|exists:kategori,id',
        ]);

        // ambil kategori
        $kategori = \App\Models\Kategori::findOrFail($validated['kategori_id']);

        // ambil huruf pertama kategori + jenis
        $kategoriChar = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kategori->kategori), 0, 1) ?: 'X');
        $jenisChar    = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $kategori->jenis), 0, 1) ?: 'X');

        $prefix = 'BK' . $kategoriChar . $jenisChar;

        // cari kode terakhir dengan prefix sama
        $last = \App\Models\Buku::where('kode_buku', 'like', $prefix . '%')
            ->orderBy('kode_buku', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) preg_replace('/^.*?(\d{1,})$/', '$1', $last->kode_buku);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $kode_buku = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // simpan cover jika ada
        if ($request->hasFile('cover')) {
            $imageName = time() . '.' . $request->cover->extension();
            $path = $request->file('cover')->storeAs('images', $imageName, 'public');
            $validated['cover'] = $path;
        }

        // inject kode_buku ke validated data
        $validated['kode_buku'] = $kode_buku;

        \App\Models\Buku::create($validated);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan dengan kode: ' . $kode_buku);
    }


    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.edit_buku', compact('buku', 'kategori'));
    }

    public function updateBuku(Request $request, $id)
    {
        $validated = $request->validate([
            'judul_buku'   => 'required',
            'penerbit'     => 'required',
            'pengarang'    => 'required',
            'tahun_terbit' => 'required|integer',
            'cover'        => 'nullable|image|max:2048',
            'kategori_id'  => 'required|exists:kategori,id',
        ]);

        $buku = Buku::findOrFail($id);

        // Kalau kategori berubah → regenerate kode buku
        if ($buku->kategori_id != $request->kategori_id) {
            $count = Buku::where('kategori_id', $request->kategori_id)->count() + 1;
            $prefix = strtoupper(substr(\App\Models\Kategori::find($request->kategori_id)->kategori, 0, 3));
            $validated['kode_buku'] = $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        } else {
            $validated['kode_buku'] = $buku->kode_buku; // tetap pakai kode lama
        }

        // Update cover kalau ada file baru
        if ($request->hasFile('cover')) {
            $imageName = time() . '.' . $request->cover->extension();
            $path = $request->file('cover')->storeAs('images', $imageName, 'public');
            $validated['cover'] = $path;
        }

        $buku->update($validated);

        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroyBuku($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus!');
    }

    // =======================
    // Halaman Data Kategori
    // =======================
    public function Tbkategori()
    {
        $kategori = Kategori::paginate(5)->withQueryString();
        return view('admin.kategori', compact('kategori'));
    }

    public function createKategori()
    {
        return view('admin.create_kategori');
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:100',
            'jenis'    => 'required|string|max:100',
        ]);

        Kategori::create($validated);
        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $request, $id)
    {
        $validated = $request->validate([
            'kategori' => 'required|string|max:100',
            'jenis'    => 'required|string|max:100',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($validated);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroyKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus!');
    }

    // =======================
    // DETAIL BUKU
    // =======================
    public function detail()
    {
        $detail = Detail::with('buku')->paginate(5)->withQueryString();
        return view('admin.detail', compact('detail'));
    }

    public function createDetail()
    {
        $buku = Buku::all();
        return view('admin.create_detail', compact('buku'));
    }

    public function storeDetail(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:buku,id',
            'stok'    => 'required|integer|min:0',
            'harga'   => 'required|numeric|min:0',
        ]);

        Detail::create($validated);

        return redirect()->route('admin.detail')->with('success', 'Detail buku berhasil ditambahkan!');
    }

    public function editDetail($id)
    {
        $detail = Detail::findOrFail($id);
        $buku = Buku::all();
        return view('admin.edit_detail', compact('detail', 'buku'));
    }

    public function updateDetail(Request $request, $id)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:buku,id',
            'stok'    => 'required|integer|min:0',
            'harga'   => 'required|numeric|min:0',
        ]);

        $detail = Detail::findOrFail($id);
        $detail->update($validated);

        return redirect()->route('admin.detail')->with('success', 'Detail buku berhasil diperbarui!');
    }

    public function destroyDetail($id)
    {
        $detail = Detail::findOrFail($id);
        $detail->delete();

        return redirect()->route('admin.detail')->with('success', 'Detail buku berhasil dihapus!');
    }

    // =======================
    // JSON Buku (untuk modal)
    // =======================
    public function show($id)
    {
        $buku = Buku::with('Tbkategori')->findOrFail($id);

        return response()->json([
            'kode_buku'   => $buku->kode_buku,
            'judul_buku'  => $buku->judul_buku,
            'penerbit'    => $buku->penerbit,
            'pengarang'   => $buku->pengarang,
            'tahun_terbit' => $buku->tahun_terbit,
            'kategori'    => $buku->Tbkategori->kategori . ' - ' . $buku->Tbkategori->jenis,
            'cover'       => $buku->cover,
        ]);
    }
}
