<?php

namespace App\Http\Controllers;

use App\Models\PaketRental;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaketRentalController extends Controller
{
    
    public function index()
    {

        $daftarPaket = PaketRental::latest()->get();


        $ringkasan = [];
        foreach (PaketRental::JENIS as $jenis) {
            $ringkasan[$jenis] = $daftarPaket->where('jenis_paket', $jenis)->count();
        }

        return view('paket.index', compact('daftarPaket', 'ringkasan'));
    }


    public function create()
    {

        $paket = new PaketRental();

        return view('paket.form', compact('paket'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        PaketRental::create($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil disimpan!');
    }

    public function edit(PaketRental $paket)
    {
        return view('paket.form', compact('paket'));
    }

    public function update(Request $request, PaketRental $paket)
    {
        $data = $this->validasi($request, $paket);

        $paket->update($data);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil diubah!');
    }

    public function destroy(PaketRental $paket)
    {
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil dihapus.');
    }

    private function validasi(Request $request, ?PaketRental $paket = null): array
    {
        $data = $request->validate([
            'nama_paket'  => [
                'required', 'string', 'min:3', 'max:100',

                Rule::unique('paket_rentals', 'nama_paket')->ignore($paket?->id),
            ],
            'jenis_paket' => ['required', Rule::in(PaketRental::JENIS)],
            'durasi'      => ['required', 'integer', 'between:1,30'],
            'harga'       => ['required', 'integer', 'min:100000', 'max:4000000000'],
            'fasilitas'   => ['nullable', 'array'],
            'fasilitas.*' => [Rule::in(PaketRental::FASILITAS)],
            'ketentuan'   => ['required', 'string', 'min:10'],
        ], [
            'nama_paket.required'  => 'Nama paket wajib diisi',
            'nama_paket.min'       => 'Nama paket minimal 3 karakter',
            'nama_paket.max'       => 'Nama paket maksimal 100 karakter',
            'nama_paket.unique'    => 'Nama paket sudah terdaftar',
            'jenis_paket.required' => 'Pilih jenis paket',
            'jenis_paket.in'       => 'Jenis paket tidak valid',
            'durasi.required'      => 'Durasi sewa wajib diisi',
            'durasi.integer'       => 'Durasi hanya boleh angka',
            'durasi.between'       => 'Durasi sewa antara 1-30 hari',
            'harga.required'       => 'Harga paket wajib diisi',
            'harga.integer'        => 'Harga hanya boleh angka (tanpa titik)',
            'harga.min'            => 'Harga minimal Rp 100.000',
            'harga.max'            => 'Harga terlalu besar',
            'fasilitas.*.in'       => 'Fasilitas tidak valid',
            'ketentuan.required'   => 'Ketentuan wajib diisi',
            'ketentuan.min'        => 'Ketentuan minimal 10 karakter',
        ]);

        $data['fasilitas'] = $data['fasilitas'] ?? [];

        if ($data['jenis_paket'] === 'All-in'
            && (!in_array('Sopir', $data['fasilitas']) || !in_array('BBM', $data['fasilitas']))) {
            throw ValidationException::withMessages([
                'fasilitas' => 'Paket All-in wajib termasuk Sopir dan BBM',
            ]);
        }

        return $data;
    }
}
