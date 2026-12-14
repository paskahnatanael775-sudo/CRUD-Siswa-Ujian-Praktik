
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Data Siswa</h5>

            <a href="/siswa" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card-body">

            <h4 class="mb-4">{{ $major->nama_lengkap }}</h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">NIS</label>
                    <p class="form-control">{{ $major->nomer_induk }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <p class="form-control">{{ $major->jenis_kelamin }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <p class="form-control">{{ $major->tempat_lahir }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <p class="form-control">{{ $major->tanggal_lahir }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>
                    <p class="form-control">{{ $major->nomer_telepon }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <p class="form-control">{{ $major->email }}</p>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <p class="form-control">{{ $major->alamat }}</p>
                </div>

            </div>

            <a href="/siswa/edit/{{ $major->id }}"
                class="btn btn-warning mt-3">
                Edit Data
            </a>

        </div>
    </div>

</div>
@endsection
