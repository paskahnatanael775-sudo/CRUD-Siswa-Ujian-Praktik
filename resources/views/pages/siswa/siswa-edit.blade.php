
@extends('layouts.app')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Menu /</span> Siswa / Edit
    </h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Data Siswa</h5>
                </div>

                <div class="card-body">
                    <form action="/siswa/edit/{{ $major->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nomor Induk</label>
                            <input type="text"
                                class="form-control"
                                name="nomer_induk"
                                value="{{ old('nomer_induk', $major->nomer_induk) }}"
                                placeholder="Masukkan Nomor Induk">
                            @error('nomer_induk')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                class="form-control"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap', $major->nama_lengkap) }}"
                                placeholder="Masukkan Nama Lengkap">
                            @error('nama_lengkap')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select" name="jenis_kelamin">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $major->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $major->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text"
                                class="form-control"
                                name="tempat_lahir"
                                value="{{ old('tempat_lahir', $major->tempat_lahir) }}"
                                placeholder="Masukkan Tempat Lahir">
                            @error('tempat_lahir')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date"
                                class="form-control"
                                name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $major->tanggal_lahir ? \Carbon\Carbon::parse($major->tanggal_lahir)->format('Y-m-d') : '') }}">
                            @error('tanggal_lahir')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control"
                                name="alamat"
                                rows="3"
                                placeholder="Masukkan Alamat">{{ old('alamat', $major->alamat) }}</textarea>
                            @error('alamat')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                class="form-control"
                                name="nomer_telepon"
                                value="{{ old('nomer_telepon', $major->nomer_telepon) }}"
                                placeholder="Masukkan Nomor Telepon">
                            @error('nomer_telepon')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                class="form-control"
                                name="email"
                                value="{{ old('email', $major->email) }}"
                                placeholder="Masukkan Email">
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/siswa" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
