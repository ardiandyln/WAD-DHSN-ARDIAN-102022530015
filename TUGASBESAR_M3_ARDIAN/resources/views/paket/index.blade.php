@extends('layouts.app')

@section('title', 'Data Paket Rental')

@section('content')
    @php
        // Warna badge untuk setiap jenis paket
        $warnaJenis = ['Lepas Kunci' => 'primary', 'All-in' => 'success', 'Luar Kota' => 'warning'];
    @endphp

    <!-- KARTU RINGKASAN -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm text-center p-3">
                <div class="small text-muted">Total Paket</div>
                <div class="fs-3 fw-bold">{{ $daftarPaket->count() }}</div>
            </div>
        </div>
        @foreach ($ringkasan as $jenis => $jumlah)
            <div class="col-6 col-md-3">
                <div class="card stat-card border-0 shadow-sm text-center p-3">
                    <div class="small text-muted">{{ $jenis }}</div>
                    <div class="fs-3 fw-bold text-{{ $warnaJenis[$jenis] }}">{{ $jumlah }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- TABEL DATA PAKET -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-rental text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Paket Rental</h5>
            <a href="{{ route('paket.create') }}" class="btn btn-light btn-sm">+ Tambah Paket</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-rental text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="16%">Nama Paket</th>
                            <th width="11%">Jenis</th>
                            <th width="8%">Durasi</th>
                            <th width="12%">Harga</th>
                            <th width="14%">Fasilitas</th>
                            <th width="22%">Ketentuan</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPaket as $paket)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $paket->nama_paket }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $warnaJenis[$paket->jenis_paket] }}">
                                        {{ $paket->jenis_paket }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $paket->durasi }} hari</td>
                                <td class="text-end">Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                                <td>
                                    @forelse ($paket->fasilitas ?? [] as $f)
                                        <span class="badge bg-light text-dark border mb-1">{{ $f }}</span>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td>{!! nl2br(e($paket->ketentuan)) !!}</td>
                                <td class="text-center">
                                    <!-- UPDATE -->
                                    <a href="{{ route('paket.edit', $paket) }}" class="btn btn-warning btn-sm mb-1">Edit</a>

                                    <!-- DELETE: form dengan @method('DELETE') -->
                                    <form action="{{ route('paket.destroy', $paket) }}" method="POST" class="d-inline"
                                          data-pesan="Hapus paket &quot;{{ $paket->nama_paket }}&quot;?"
                                          onsubmit="return confirm(this.dataset.pesan)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mb-1">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data paket. <a href="{{ route('paket.create') }}">Tambah paket sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
