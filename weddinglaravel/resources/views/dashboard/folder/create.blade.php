@extends('dashboard.layouts.app')

@section('title', 'Add Folder')
@section('name_header', 'Add Folder')

@section('breadcrumbs')
    <?php
    $breadcrumbs = [['name' => 'Folder Manage', 'link' => route('manage.folder.index')]];
    ?>
@endsection

@section('content')

    <section id="multiple-column-form">
        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        {{-- Mengganti 'Multiple Column' dengan judul yang sesuai --}}
                        <h4 class="card-title">Create New Folder</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            {{-- Sesuaikan action dengan route store Anda, dan method POST --}}
                            <form class="form" method="POST" action="{{ route('manage.folder.store') }}">
                                @csrf
                                <div class="row">
                                    {{-- Field untuk Nama Folder --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="folder-name-column">Folder Name</label>
                                            <input type="text" id="folder-name-column"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Enter folder name" name="name" value="{{ old('name') }}"
                                                required>
                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>


                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="status-column">Status</label>
                                            <select name="status" id="status-column"
                                                class="form-control @error('status') is-invalid @enderror" required>
                                                <option value="public" {{ old('status') == 'public' ? 'selected' : '' }}>
                                                    Public
                                                </option>
                                                <option value="private" {{ old('status') == 'private' ? 'selected' : '' }}>
                                                    Private
                                                </option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Hapus field lain yang tidak relevan (First Name, Last Name, City, dll.) --}}

                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Save Folder</button>
                                        {{-- Tombol untuk kembali ke halaman manage folder --}}
                                        <a href="{{ route('manage.folder.index') }}"
                                            class="btn btn-light-secondary me-1 mb-1">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

{{-- Tidak perlu push styles/scripts tambahan jika hanya menggunakan form standar --}}
@push('scripts')
    {{-- Anda bisa menambahkan script untuk validasi client-side di sini jika diperlukan --}}
@endpush
