<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggan</h6>
                <a href="<?= base_url('pelanggan/tambah'); ?>" class="btn btn-primary mb-3">
                    <i class="fas fa-plus"></i> Tambah Pelanggan
                </a>
            </div>
        </div>

        <div class="form-group" style="max-width: 300px; margin-left: 20px;">
            <input type="text" id="search" class="form-control" placeholder="Cari pelanggan..." value="<?= $keyword; ?>">
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" id="pelangganTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Nomor Telepon</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabel-pelanggan">
                        <?php $no = 1;
                        foreach ($pelanggan as $p): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= isset($p['NamaPelanggan']) ? $p['NamaPelanggan'] : '-'; ?></td>
                                <td><?= isset($p['Alamat']) ? $p['Alamat'] : '-'; ?></td>
                                <td><?= isset($p['NomorTelepon']) ? $p['NomorTelepon'] : '-'; ?></td>
                                <td>
                                    <a href="<?= base_url('pelanggan/edit/' . $p['PelangganID']); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="<?= base_url('pelanggan/hapus/' . $p['PelangganID']); ?>"
                                        class="btn btn-sm btn-danger btn-hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="mt-3 d-flex justify-content-center" id="pagination-container">
                    <?= $pagination; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 💡 AJAX Search -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let currentKeyword = "<?= $keyword; ?>";
    let currentPage = 1;

    $(document).ready(function() {
        // Jika ada keyword di URL, load data dengan AJAX
        if (currentKeyword) {
            loadData(currentKeyword, 1);
        }

        $("#search").on("keyup", function() {
            currentKeyword = $(this).val();
            currentPage = 1;
            loadData(currentKeyword, currentPage);
        });
    });

    function loadData(keyword, page) {
        $.ajax({
            url: "<?= base_url('pelanggan/search'); ?>",
            type: "GET",
            data: {
                keyword: keyword,
                page: page
            },
            dataType: "json",
            success: function(response) {
                let data = response.data;
                let totalRows = response.total_rows;
                let perPage = response.per_page;
                let html = "";
                if (data.length > 0) {
                    let no = (page - 1) * perPage + 1;
                    data.forEach(p => {
                        html += `
                            <tr>
                                <td>${no++}</td>
                                <td>${p.NamaPelanggan}</td>
                                <td>${p.Alamat}</td>
                                <td>${p.NomorTelepon}</td>
                                <td>
                                    <a href="<?= base_url('pelanggan/edit/'); ?>${p.PelangganID}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
<a href="<?= base_url('pelanggan/hapus/'); ?>${p.PelangganID}" 
   class="btn btn-sm btn-danger btn-hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="5" class="text-center text-muted">Tidak ada pelanggan ditemukan</td></tr>`;
                }
                $("#tabel-pelanggan").html(html);

                // Update pagination
                let totalPages = Math.ceil(totalRows / perPage);
                let paginationHtml = "";
                if (totalPages > 1) {
                    paginationHtml += '<ul class="pagination">';
                    for (let i = 1; i <= totalPages; i++) {
                        let activeClass = (i === page) ? 'active' : '';
                        paginationHtml += `<li class="page-item ${activeClass}"><a class="page-link" href="#" onclick="loadData('${keyword}', ${i})">${i}</a></li>`;
                    }
                    paginationHtml += '</ul>';
                }
                $("#pagination-container").html(paginationHtml);
            }
        });
    }
</script>

<script>
    $(document).on('click', '.btn-hapus', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data pelanggan akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
</script>