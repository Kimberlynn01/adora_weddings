@extends('dashboard.layouts.app')

@section('title', 'Dashboard Client')
@section('name_header', 'Dashboard ' . Auth::user()->name)

@section('content')

    <div class="row">

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow border-0 h-100 py-3 bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-uppercase font-weight-bold text-primary mb-1" style="font-size: 0.7rem;">
                                Total Folder Anda
                            </div>
                            <div class="h4 mb-0 font-weight-bolder text-gray-900">{{ $totalFoldersClient }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-folder-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card shadow border-0 h-100 py-3 bg-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-uppercase font-weight-bold text-success mb-1" style="font-size: 0.7rem;">
                                Total Foto Anda
                            </div>
                            <div class="h4 mb-0 font-weight-bolder text-gray-900">{{ $totalPhotosClient }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-image-fill text-success" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow border-0 mb-4 ">
                <div class="card-header py-3 bg-info ">
                    <h6 class="m-0 font-weight-bold text-white ">
                        <i class="bi bi-qr-code-scan mr-2"></i> QR Code Berdasarkan Folder Anda
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Folder</th>
                                    <th>Link</th>
                                    <th>QR Code</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($clientLinks as $link)
                                    <tr>
                                        <td>{{ $link->folder->name ?? 'Folder Dihapus' }}</td>
                                        <td><a class="btn btn-primary" href="{{ url('/url/' . $link->slug) }}"
                                                target="_blank">Lihat Foto Anda</a>
                                        </td>
                                        <td>
                                            @if ($link->generate_qr_code)
                                                <img src="{{ asset('qr/' . $link->generate_qr_code) }}" alt="QR Code"
                                                    style="width: 50px; height: 50px;">
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Belum ada link/QR Code yang dibuat
                                            untuk folder Anda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
