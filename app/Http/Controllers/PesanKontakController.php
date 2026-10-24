<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PesanKontakController extends Controller
{
    /** Publik: dikirim dari form Kontak di landing page */
    public function store(Request $request)
    {
        // Honeypot anti-bot: kolom ini tersembunyi, manusia tidak mengisinya
        if ($request->filled('website')) {
            return redirect('/');
        }

        $validator = Validator::make($request->all(), [
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|max:150',
            'subjek' => 'required|string|max:150',
            'pesan'  => 'required|string|max:2000',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama' => 'Nama', 'email' => 'Email', 'subjek' => 'Subjek', 'pesan' => 'Pesan',
        ]);

        if ($validator->fails()) {
            return redirect(url('/') . '#kontak')
                ->withErrors($validator)
                ->withInput();
        }

        PesanKontak::create($validator->validated());

        return redirect(url('/') . '#kontak')
            ->with('sukses', 'Pesan terkirim. Admin akan segera menindaklanjuti.');
    }

    /** Admin: daftar pesan masuk (opsional ?filter=baru untuk yang belum dibaca) */
    public function index(Request $request)
    {
        $filter = $request->query('filter') === 'baru' ? 'baru' : 'semua';

        $query = PesanKontak::latest();
        if ($filter === 'baru') {
            $query->where('dibaca', false);
        }

        $pesan = $query->paginate(15)->withQueryString();
        $belumDibaca = PesanKontak::where('dibaca', false)->count();

        return view('admin.pesan.index', compact('pesan', 'belumDibaca', 'filter'));
    }

    /** Admin: tandai dibaca (mendukung permintaan AJAX dari halaman daftar) */
    public function baca(Request $request, PesanKontak $pesan)
    {
        $pesan->update(['dibaca' => true]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'          => true,
                'belumDibaca' => PesanKontak::where('dibaca', false)->count(),
            ]);
        }

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    /** Admin: hapus pesan */
    public function destroy(PesanKontak $pesan)
    {
        $pesan->delete();

        return back()->with('success', 'Pesan dihapus.');
    }
}