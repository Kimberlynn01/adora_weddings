@extends('dashboard.layouts.app')

@section('title', 'Folder Manage')
@section('name_header', 'Folder Manage')

@section('content')

    <section class="section">
        <div class="card">
            <div class="card-header">
                <a href="{{ route('manage.folder.create') }}" class="btn btn-primary">Add Folder</a>
            </div>
            <div class="card-body">
                {{-- Menambahkan class table-hover dan style width 100% untuk responsivitas --}}
                <table class="table table-striped table-hover responsive" id="serverSideTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

    </section>

    <div class="modal fade" id="editFolderModal" tabindex="-1" aria-labelledby="editFolderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editFolderModalLabel">Edit Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editFolderForm" method="POST" action="">
                    @csrf
                    @method('PUT') {{-- Penting: Gunakan method PUT/PATCH untuk update --}}
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="folder_name" class="form-label">Nama Folder</label>
                            <input type="text" class="form-control" id="folder_name" name="name" required>
                        </div>
                        <div class="">
                            <div class="form-group">
                                <label for="status-column">Status</label>
                                <select name="status" id="status-column"
                                    class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="public" {{ old('public') == '1' ? 'selected' : '' }}>Public
                                    </option>
                                    <option value="private" {{ old('private') == '0' ? 'selected' : '' }}>Private
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        {{-- Anda bisa menambahkan input lain seperti visibility jika diperlukan --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-2.0.8/datatables.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#serverSideTable').DataTable({
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ route('manage.folder.data') }}",
                    type: "GET"
                },

                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        width: '5%'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],

                language: {
                    infoFiltered: "",
                    processing: "<button class='btn btn-lg btn-primary' type='button' disabled><span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span> Loading...</button>"
                }

            });
        });


        $(document).ready(function() {
            // ... DataTables initialization code ...

            // Event listener saat tombol Edit diklik
            $('#serverSideTable').on('click', '.edit-btn', function() {
                var folderId = $(this).data('id');
                var folderName = $(this).data('name');

                // 1. Isi data ke form modal
                $('#folder_name').val(folderName);

                // 2. Set action URL untuk form
                // Anda HARUS MENGUBAH ini sesuai dengan route update Anda
                var updateUrl = "{{ url('manage/folder') }}/" + folderId;
                $('#editFolderForm').attr('action', updateUrl);
            });

            // Opsional: Handle submit form dengan AJAX agar DataTables me-refresh
            // Jika Anda ingin menggunakan AJAX untuk update (Disarankan)
            $('#editFolderForm').on('submit', function(e) {
                e.preventDefault();

                var form = $(this);
                var url = form.attr('action');


                $.ajax({
                    url: url,
                    type: 'PUT', // Pastikan menggunakan PUT
                    data: form.serialize(),
                    success: function(response) {
                        $('#editFolderModal').modal('hide');
                        // Tampilkan pesan sukses (tergantung implementasi Anda)
                        alert('Folder berhasil diupdate!');

                        // Refresh DataTables
                        $('#serverSideTable').DataTable().ajax.reload();
                    },
                    error: function(response) {
                        // Tampilkan pesan error
                        alert('Gagal mengupdate folder. Cek console.');
                        console.log(response);
                    }
                });
            });

        });
    </script>
@endpush
