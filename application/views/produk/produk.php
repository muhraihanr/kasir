<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <a href="<?= base_url('produk/tambah'); ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>

    <div class="form-group" style="max-width:300px">
        <input type="text" id="search" class="form-control" placeholder="Cari produk...">
    </div>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-produk"></tbody>
            </table>

            <div class="d-flex justify-content-center" id="pagination"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentPage = 1;
    let keyword = '';

    $(document).ready(function() {
        loadData();

        $('#search').keyup(function() {
            keyword = $(this).val();
            currentPage = 1;
            loadData();
        });
    });

    function loadData() {
        $.get("<?= base_url('produk/search'); ?>", {
            keyword: keyword,
            page: currentPage
        }, function(res) {
            let html = '';
            if (res.data.length > 0) {
                let no = (currentPage - 1) * res.per_page + 1;
                res.data.forEach(p => {
                    let badge = p.Stok == 0 ?
                        '<span class="badge badge-danger">Stok Habis</span>' :
                        p.Stok <= 5 ?
                        '<span class="badge badge-warning">Menipis</span>' :
                        '<span class="badge badge-success">Aman</span>';

                    html += `
                <tr>
                    <td>${no++}</td>
                    <td>${p.NamaProduk}</td>
                    <td>Rp ${parseInt(p.Harga).toLocaleString('id-ID')}</td>
                    <td>${p.Stok} ${badge}</td>
                    <td>
                        <a href="<?= base_url('produk/edit/'); ?>${p.ProdukID}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>`;
                });
            } else {
                html = `<tr><td colspan="5" class="text-center text-muted">Data kosong</td></tr>`;
            }
            $('#tabel-produk').html(html);
            renderPagination(res.total_rows, res.per_page);
        }, 'json');
    }

    function renderPagination(total, limit) {
        let pages = Math.ceil(total / limit);
        let html = '<ul class="pagination">';
        for (let i = 1; i <= pages; i++) {
            let active = i === currentPage ? 'active' : '';
            html += `<li class="page-item ${active}">
            <a href="#" class="page-link" onclick="gotoPage(${i})">${i}</a>
        </li>`;
        }
        html += '</ul>';
        $('#pagination').html(html);
    }

    function gotoPage(page) {
        currentPage = page;
        loadData();
    }
</script>