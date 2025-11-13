<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;

class KomentarController extends Controller
{
    /**
     * Simpan komentar baru dari halaman berita
     */
    public function store(Request $request)
    {
        // Validasi input dari form komentar
        $request->validate([
            'news_id' => 'required|exists:news,id',
            'nama'    => 'required|string|max:100',
            'isi'     => 'required|string',
        ]);

        // Simpan komentar ke database
        Komentar::create([
            'news_id' => $request->news_id,
            'nama'    => $request->nama,
            'isi'     => $request->isi,
        ]);

        // Kembali ke halaman detail berita dengan pesan sukses
        return redirect()->back()->with('success', 'Komentar berhasil dikirim!');
    }

    /**
     * Tampilkan daftar komentar untuk admin
     */
    public function index(Request $request)
    {
        // Sort berdasarkan parameter (default: terbaru)
        $sort = $request->get('sort', 'desc');

        // Ambil komentar beserta relasi ke tabel news
        $komentar = Komentar::with('news')
            ->orderBy('created_at', $sort)
            ->paginate(10);

        return view('admin.admin-komentar', compact('komentar', 'sort'));
    }

    /**
     * Hapus komentar berdasarkan ID
     */
    public function destroy($id)
    {
        $komentar = Komentar::findOrFail($id);
        $komentar->delete();

        return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
    }
}