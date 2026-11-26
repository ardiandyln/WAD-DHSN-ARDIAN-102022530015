@extends('layouts.app')

{{-- Satu view untuk Tambah dan Edit. $paket->exists = true berarti sedang edit --}}
@section('title', $paket->exists ? 'Edit Paket Rental' : 'Tambah Paket Rental')

@section('content')
    @php
        $keteranganJenis = [
            'Lepas Kunci' => 'Penyewa menyetir sendiri',
            'All-in'      => 'Termasuk sopir & BBM',
            'Luar Kota'   => 'Perjalanan antar kota',
        ];

        // Fasilitas yang dicentang: pakai input terakhir jika validasi gagal, kalau tidak pakai data lama
        $fasilitasTerpilih = old('_token') ? old('fasilitas', []) : ($paket->fasilitas ?? []);
    @endphp

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header {{ $paket->exists ? 'bg-warning' : 'bg-rental text-white' }}">
                    <h4 class="mb-0 text-center">{{ $paket->exists ? 'Edit Paket Rental' : 'Form Paket Rental' }}</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ $paket->exists ? route('paket.update', $paket) : route('paket.store') }}"
                          method="POST" novalidate>
                        @csrf
                        @if ($paket->exists)
                            @method('PUT')
                        @endif

                        <!-- NAMA PAKET -->
                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket</label>
                            <input type="text" id="nama_paket" name="nama_paket"
                                   class="form-control @error('nama_paket') is-invalid @enderror"
                                   value="{{ old('nama_paket', $paket->nama_paket) }}"
                                   placeholder="Contoh: Paket Hemat Weekend">
                            @error('nama_paket')
                                <div class="invalid-feedback">* {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- JENIS PAKET -->
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Paket</label>
                            <div class="row g-2">
                                @foreach (\App\Models\PaketRental::JENIS as $i => $jenis)
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="jenis_paket" id="jenis_{{ $i }}"
                                               value="{{ $jenis }}"
                                               {{ old('jenis_paket', $paket->jenis_paket) == $jenis ? 'checked' : '' }}>
                                        <label class="btn btn-outline-rental w-100 py-2" for="jenis_{{ $i }}">
                                            <span class="fw-bold d-block">{{ $jenis }}</span>
                                            <small>{{ $keteranganJenis[$jenis] }}</small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('jenis_paket')
                                <div class="text-danger small mt-1">* {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- DURASI -->
                            <div class="col-md-6 mb-3">
                                <label for="durasi" class="form-label">Durasi Sewa</label>
                                <div class="input-group has-validation">
                                    <input type="text" id="durasi" name="durasi"
                                           class="form-control @error('durasi') is-invalid @enderror"
                                           value="{{ old('durasi', $paket->durasi) }}" placeholder="1-30">
                                    <span class="input-group-text">Hari</span>
                                    @error('durasi')
                                        <div class="invalid-feedback">* {{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- HARGA -->
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label">Harga Paket</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="harga" name="harga"
                                           class="form-control @error('harga') is-invalid @enderror"
                                           value="{{ old('harga', $paket->harga) }}" placeholder="Contoh: 350000">
                                    @error('harga')
                                        <div class="invalid-feedback">* {{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- FASILITAS -->
                        <div class="mb-3">
                            <label class="form-label d-block">Fasilitas Termasuk</label>
                            @foreach (\App\Models\PaketRental::FASILITAS as $i => $f)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]"
                                           id="fasilitas_{{ $i }}" value="{{ $f }}"
                                           {{ in_array($f, $fasilitasTerpilih) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="fasilitas_{{ $i }}">{{ $f }}</label>
                                </div>
                            @endforeach
                            @error('fasilitas')
                                <div class="text-danger small mt-1">* {{ $message }}</div>
                            @enderror
                            @error('fasilitas.*')
                                <div class="text-danger small mt-1">* {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- KETENTUAN -->
                        <div class="mb-3">
                            <label for="ketentuan" class="form-label">Ketentuan Sewa</label>
                            <textarea id="ketentuan" name="ketentuan" rows="4"
                                      class="form-control @error('ketentuan') is-invalid @enderror"
                                      placeholder="Contoh: Wajib menyerahkan KTP & SIM A asli, denda keterlambatan Rp 50.000/jam">{{ old('ketentuan', $paket->ketentuan) }}</textarea>
                            @error('ketentuan')
                                <div class="invalid-feedback">* {{ $message }}</div>
                            @enderror
                        </div>

                        <!-- TOMBOL -->
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <a href="{{ route('paket.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-rental px-4">
                                {{ $paket->exists ? 'Simpan Perubahan' : 'Simpan Paket' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
