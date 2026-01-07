<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <?php if ($this->session->flashdata('message')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('message') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
                <a href="<?= base_url('user/tambah') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah User
                </a>
            </div>
        </div>

        <div class="form-group" style="max-width: 300px; margin-left: 20px;">
            <input type="text" id="searchUser" class="form-control" placeholder="Cari User..." value="<?= $keyword; ?>">
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Level</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <?php $no = 1;
                        foreach ($users as $user): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $user['nama'] ?></td>
                                <td><?= $user['username'] ?></td>
                                <td><?= ucfirst($user['level']) ?></td>
                                <td>
                                    <a href="<?= base_url('user/edit/' . $user['id_user']) ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($user['id_user'] != $this->session->userdata('id_user')): ?>
                                        <a href="<?= base_url('user/hapus/' . $user['id_user']) ?>" class="btn btn-danger btn-sm delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="mt-2" id="pagination-container">
                    <?= $pagination ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- Delete Confirmation-->
<script>
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();

        const href = $(this).attr('href');

        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data user akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });
</script>

<script>
    let currentKeyword = "<?= $keyword; ?>";
    let currentPage = 1;

    $(document).ready(function() {
        // Jika ada keyword di URL, load data dengan AJAX
        if (currentKeyword) {
            loadData(currentKeyword, 1);
        }

        $("#searchUser").on("keyup", function() {
            currentKeyword = $(this).val();
            currentPage = 1;
            loadData(currentKeyword, currentPage);
        });
    });

    function loadData(keyword, page) {
        $.ajax({
            url: "<?= base_url('user/search'); ?>",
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
                    data.forEach(user => {
                        html += `
                            <tr>
                                <td>${no++}</td>
                                <td>${user.nama}</td>
                                <td>${user.username}</td>
                                <td>${user.level.charAt(0).toUpperCase() + user.level.slice(1)}</td>
                                <td>
                                    <a href="<?= base_url('user/edit/'); ?>${user.id_user}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    ${ user.id_user != <?= $this->session->userdata('id_user') ?> ?
                                        `<a href="<?= base_url('user/hapus/'); ?>${user.id_user}" class="btn btn-danger btn-sm delete-btn"><i class="fas fa-trash"></i></a>`
                                        : ``
                                    }
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>`;
                }
                $("#userTableBody").html(html);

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