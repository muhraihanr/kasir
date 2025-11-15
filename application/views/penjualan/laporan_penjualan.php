<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= isset($title) ? $title : 'Laporan Penjualan'; ?></h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success; ?></div>
    <?php endif; ?>

    <!-- Filter Tanggal -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" id="filterForm" action="<?= base_url('laporan_penjualan'); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label>Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= set_value('tanggal_mulai', $tanggal_mulai); ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="<?= set_value('tanggal_selesai', $tanggal_selesai); ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">Tampilkan</button>
                        <a href="<?= base_url('laporan_penjualan'); ?>" class="btn btn-danger mr-2">Reset</a>

                        <!-- tombol export sebelah tombol Tampilkan -->
                        <button type="button" id="btnExport" class="btn btn-success mr-2">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card">
         <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Laporan Penjualan</h6>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover" id="laporanTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">No</th>
                            <th>Tanggal</th>
                            <th>Nama Pelanggan</th>
                            <th class="text-right">Total Harga</th>
                            <th width="120">Struk</th> <!-- kolom baru -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($laporan)) : ?>
                            <?php $no = 1;
                            $grand_total = 0;
                            foreach ($laporan as $l) :
                                $grand_total += (float)$l->TotalHarga;
                            ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= !empty($l->TanggalPenjualan) ? date('d-m-Y', strtotime($l->TanggalPenjualan)) : '-'; ?></td>
                                    <td><?= !empty($l->NamaPelanggan) ? html_escape($l->NamaPelanggan) : '-'; ?></td>
                                    <td class="text-right">Rp <?= number_format((float)$l->TotalHarga, 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('laporan_penjualan/cetak/' . $l->PenjualanID); ?>" target="_blank" class="btn btn-sm btn-primary">
                                            <i class="fas fa-print"></i> Struk
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="3" class="text-right font-weight-bold">Total Seluruhnya</td>
                                <td class="text-right font-weight-bold">Rp <?= number_format((float)$grand_total, 0, ',', '.'); ?></td>
                                <td></td>
                            </tr>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada data penjualan</td> <!-- sesuaikan colspan -->
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#laporanTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
            }
        });
    });
</script>

<script>
    document.getElementById('btnExport').addEventListener('click', function() {
        var start = document.getElementById('tanggal_mulai').value || '';
        var end = document.getElementById('tanggal_selesai').value || '';
        var url = '<?= base_url('laporan_penjualan/export'); ?>' + '?tanggal_mulai=' + encodeURIComponent(start) + '&tanggal_selesai=' + encodeURIComponent(end);
        window.location.href = url;
    });
</script>