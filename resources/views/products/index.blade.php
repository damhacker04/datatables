<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Produk - DataTables</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- DataTables Buttons CSS -->
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
        }
        .btn-add {
            background: #fff;
            color: #667eea;
            font-weight: 600;
            border: none;
        }
        .btn-add:hover {
            background: #eef0ff;
            color: #5a6fd6;
        }
        .table thead th {
            background-color: #f8f9fc;
            font-weight: 600;
            font-size: .9rem;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .dt-buttons .btn {
            font-size: .8rem;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Manajemen Produk</h5>
            <button class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-plus-circle me-1"></i> Tambah Produk
            </button>
        </div>
        <div class="card-body">
            {{-- Alert Container --}}
            <div id="alertContainer"></div>

            <table id="productsTable" class="table table-hover table-striped w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

{{-- Modal Create --}}
<div class="modal fade" id="modalCreate" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formCreate">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-1"></i> Tambah Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Pakaian">Pakaian</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Olahraga">Olahraga</option>
                            <option value="Rumah Tangga">Rumah Tangga</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEdit">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-1"></i> Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" id="edit-name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" id="edit-category" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Pakaian">Pakaian</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                            <option value="Kesehatan">Kesehatan</option>
                            <option value="Olahraga">Olahraga</option>
                            <option value="Rumah Tangga">Rumah Tangga</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" id="edit-price" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" id="edit-stock" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Delete --}}
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form id="formDelete">
                <input type="hidden" name="id" id="delete-id">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-trash me-1"></i> Hapus Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Yakin ingin menghapus produk<br><strong id="delete-name"></strong>?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash me-1"></i> Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<!-- DataTables Buttons Extension -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script>
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Inisialisasi DataTables
    var table = $('#productsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("products.data") }}',
        columns: [
            { data: 'id', name: 'id', width: '50px' },
            { data: 'name', name: 'name' },
            { data: 'category', name: 'category' },
            { data: 'price', name: 'price' },
            { data: 'stock', name: 'stock', width: '80px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '160px' },
        ],
        dom: 'Bfrtip',
        buttons: [
            { extend: 'copy',  className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'csv',   className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'excel', className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'pdf',   className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'print', className: 'btn btn-outline-secondary btn-sm' },
            { extend: 'colvis', className: 'btn btn-outline-secondary btn-sm', text: 'Kolom' },
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json',
        },
    });

    // Helper: tampilkan alert
    function showAlert(type, message) {
        var alert = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
        $('#alertContainer').html(alert);
        setTimeout(() => { $('.alert').alert('close'); }, 3000);
    }

    // ===== CREATE =====
    $('#formCreate').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("products.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                $('#modalCreate').modal('hide');
                $('#formCreate')[0].reset();
                table.ajax.reload();
                showAlert('success', res.message);
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var msg = Object.values(errors).flat().join('<br>');
                    showAlert('danger', msg);
                }
            }
        });
    });

    // ===== EDIT: isi form modal =====
    $(document).on('click', '.btn-edit', function() {
        $('#edit-id').val($(this).data('id'));
        $('#edit-name').val($(this).data('name'));
        $('#edit-category').val($(this).data('category'));
        $('#edit-price').val($(this).data('price'));
        $('#edit-stock').val($(this).data('stock'));
        $('#modalEdit').modal('show');
    });

    // ===== UPDATE =====
    $('#formEdit').on('submit', function(e) {
        e.preventDefault();
        var id = $('#edit-id').val();
        $.ajax({
            url: '/products/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(res) {
                $('#modalEdit').modal('hide');
                table.ajax.reload();
                showAlert('success', res.message);
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var msg = Object.values(errors).flat().join('<br>');
                    showAlert('danger', msg);
                }
            }
        });
    });

    // ===== DELETE: isi form modal =====
    $(document).on('click', '.btn-delete', function() {
        $('#delete-id').val($(this).data('id'));
        $('#delete-name').text($(this).data('name'));
        $('#modalDelete').modal('show');
    });

    // ===== DESTROY =====
    $('#formDelete').on('submit', function(e) {
        e.preventDefault();
        var id = $('#delete-id').val();
        $.ajax({
            url: '/products/' + id,
            method: 'DELETE',
            success: function(res) {
                $('#modalDelete').modal('hide');
                table.ajax.reload();
                showAlert('success', res.message);
            },
            error: function(xhr) {
                showAlert('danger', 'Gagal menghapus produk.');
            }
        });
    });
</script>

</body>
</html>
