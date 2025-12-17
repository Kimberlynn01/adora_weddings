<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery {{ $link->folder->name }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #fafafa;
        }

        .nav-overlay {
            background-color: #ffffff;
            border-bottom: 1px solid #eee;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 10px 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .gallery-title {
            margin: 0;
            font-size: 1.5rem;
            color: #333;
        }

        .gallery-container {
            column-count: 4;
            column-gap: 15px;
            width: 90%;
            margin: auto;
            padding-top: 20px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .gallery-container {
                column-count: 3;
            }
        }

        @media (max-width: 768px) {
            .gallery-container {
                column-count: 2;
            }
        }

        @media (max-width: 480px) {
            .gallery-container {
                column-count: 1;
            }
        }

        .photo-card {
            break-inside: avoid;
            margin-bottom: 15px;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform .2s ease;
            cursor: pointer;
        }

        .photo-card:hover {
            transform: scale(1.02);
        }

        .photo-card img {
            width: 100%;
            display: block;
            object-fit: cover;
        }

        .empty-text {
            text-align: center;
            margin-top: 50px;
            font-size: 18px;
            color: #555;
        }

        /* Styling FAB Download Button */
        .fab-download-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            /* Di atas modal */
        }
    </style>
</head>

<body>

    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Gallery reminder</h5>
                    <p class="text-muted mb-0">
                        Kami akan mengirimkan link galeri ke WhatsApp Anda
                    </p>
                </div>

                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#guestWhatsappModal">
                    Ya, kirimkan
                </button>
            </div>
        </div>
    </div>

    @if (isset($photos) && count($photos) > 0)
        <div class="gallery-container">
            @foreach ($photos as $photo)
                @php
                    $storagePath = asset('storage/' . $photo->file_path);

                    $downloadLinks = [
                        ['label' => 'Original Quality', 'url' => $storagePath, 'size' => '1.2 MB'],
                        ['label' => 'High Resolution', 'url' => $storagePath . '?res=high', 'size' => '600 KB'],
                    ];
                    $downloadLinksJson = json_encode($downloadLinks);
                @endphp

                <div class="photo-card" data-bs-toggle="modal" data-bs-target="#singleDownloadModal"
                    data-image-src="{{ $storagePath }}" data-download-links="{{ $downloadLinksJson }}"
                    data-photo-name="{{ basename($photo->file_path) }}">

                    <img src="{{ $storagePath }}" alt="Image">
                </div>
            @endforeach
        </div>
    @else
        <p class="empty-text">Tidak ada foto tersedia.</p>
    @endif

    <div class="fab-download-container">
        <button class="btn btn-success btn-lg shadow-lg" data-bs-toggle="modal" data-bs-target="#bulkDownloadModal"
            id="triggerBulkDownload">
            <i class="bi bi-file-earmark-zip-fill me-2"></i> Download Semua (ZIP)
        </button>
    </div>

    <div class="modal fade" id="singleDownloadModal" tabindex="-1" aria-labelledby="downloadModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="downloadModalLabel">Opsi Unduhan Satuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">

                    <div class="col-md-6 text-center">

                        <img id="modalPhotoPreview" src="" class="img-fluid rounded shadow-sm" alt="Preview"
                            style="max-height: 70vh; object-fit: contain;">
                    </div>

                    <div class="col-md-6">
                        <h4>Pilih Opsi Unduhan</h4>
                        <p class="text-muted">Pilih resolusi yang Anda inginkan untuk foto ini.
                        </p>

                        <div id="singleDownloadLinksContainer" class="list-group">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bulkDownloadModal" tabindex="-1" aria-labelledby="bulkDownloadModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bulkDownloadModalLabel">Daftar Foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="m-0 text-primary fw-bold">Total <span id="photoCountDisplay"></span> Item Siap Unduh
                        </h6>

                        <a id="allDownloadLink" href="#" class="btn btn-lg btn-success fw-bold" target="_blank">
                            <i class="bi bi-cloud-download-fill me-2"></i> Unduh Semua File (ZIP)
                        </a>
                    </div>

                    <div class="table-responsive" style="max-height: 50vh; overflow-y: auto;">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="sticky-top bg-light">
                                <tr>
                                    <th>Preview</th>
                                    <th>Ukuran File (Mock)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="allPhotosTableBody">
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="guestWhatsappModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="{{ route('guest.store', $link->folder->id) }}">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Gallery reminder</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-muted">
                            Kami akan mengirimkan pengingat link galeri melalui WhatsApp.
                        </p>

                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="tel" name="number" class="form-control"
                                placeholder="Contoh: 628123456789" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning px-4">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const ALL_PHOTOS_DATA = [
            @foreach ($photos as $photo)
                {
                    name: "{{ basename($photo->file_path) }}",
                    path: "{{ asset('storage/' . $photo->file_path) }}",
                    size: "{{ rand(500, 2000) / 100 }} MB",
                    downloadUrl: "{{ asset('storage/' . $photo->file_path) }}"
                },
            @endforeach
        ];

        const BULK_DOWNLOAD_URL = "{{ route('manage.photo.download') ?? '#' }}";

        $(document).ready(function() {

            $('#singleDownloadModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const imageSrc = button.data('image-src');
                const photoName = button.data('photo-name');
                const downloadLinks = button.data('download-links');

                const modal = $(this);

                modal.find('#modalPhotoPreview').attr('src', imageSrc);
                modal.find('#singlePhotoFileName').text(photoName);

                const linksContainer = modal.find('#singleDownloadLinksContainer');
                linksContainer.empty();

                if (downloadLinks && Array.isArray(downloadLinks)) {
                    downloadLinks.forEach(link => {
                        const linkHtml = `
                            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center mb-2 rounded shadow-sm">
                                <div>
                                    <h6 class="mb-1">${link.label}</h6>
                                    <small class="text-muted">${link.size || ''}</small>
                                </div>
                                <a href="${link.url}" class="btn btn-success" download target="_blank">
                                    <i class="bi bi-download me-2"></i> Download
                                </a>
                            </div>
                        `;
                        linksContainer.append(linkHtml);
                    });
                } else {
                    linksContainer.html('<p class="text-danger">Opsi unduhan tidak tersedia.</p>');
                }
            });

            $('#bulkDownloadModal').on('show.bs.modal', function() {
                const tableBody = $('#allPhotosTableBody');
                tableBody.empty();

                $('#photoCountDisplay').text(ALL_PHOTOS_DATA.length);
                $('#allDownloadLink').attr('href', BULK_DOWNLOAD_URL);

                if (ALL_PHOTOS_DATA.length === 0) {
                    tableBody.html(
                        '<tr><td colspan="3" class="text-center text-muted">Tidak ada foto untuk diunduh.</td></tr>'
                    );
                    return;
                }

                ALL_PHOTOS_DATA.forEach(photo => {
                    const row = `
                        <tr>
                            <td>
                                <img src="${photo.path}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" alt="Preview">
                                <span class="ms-2 text-primary">${photo.name}</span>
                            </td>
                            <td>${photo.size}</td>
                            <td>
                                <a href="${photo.downloadUrl}" class="btn btn-sm btn-outline-secondary" download target="_blank">
                                    <i class="bi bi-download"></i>
                                </a>
                            </td>
                        </tr>
                    `;
                    tableBody.append(row);
                });
            });

        });
    </script>
</body>

</html>
