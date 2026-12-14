
@extends('layouts.app')

@section('content')
<div class="table-card-custom">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header Controls -->
    <div class="table-header-control">

        <!-- Search Bar -->
        <form action="/siswa" method="GET" class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>

            <input
                type="text"
                name="search"
                class="table-search-input"
                placeholder="Cari NIS, nama siswa, atau email..."
                value="{{ request('search') }}">
        </form>

        <!-- Action Add Button -->
        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="/siswa/tambah" class="btn btn-primary">
                Tambah Siswa
            </a>
        </div>

    </div>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
        <table class="table-custom">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat Lahir</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody class="table-border-bottom-0">

                @forelse ($siswa as $data)
                    <tr>
                        <td>{{ $data->id }}</td>
                        <td>{{ $data->nomer_induk }}</td>
                        <td>
                            <a href="/siswa/detail/{{ $data->id }}">
                                {{ $data->nama_lengkap }}
                            </a>
                        </td>
                        <td>{{ $data->jenis_kelamin }}</td>
                        <td>{{ $data->tempat_lahir }}</td>
                        <td>{{ $data->tanggal_lahir }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td>{{ $data->nomer_telepon }}</td>
                        <td>{{ $data->email }}</td>

                        <td>
                            <!-- Edit Function -->
                            <a href="/siswa/edit/{{ $data->id }}"
                                class="btn btn-warning">
                                Edit
                            </a>

                            <!-- Delete Function -->
                            <button type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#hapusModalSiswa{{ $data->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    @include('components.modals.siswa-hapus', ['siswa' => $data])

                @empty
                    <tr>
                        <td colspan="10" class="text-center">
                            Data siswa tidak ditemukan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $siswa->links() }}
    </div>

</div>
@endsection
