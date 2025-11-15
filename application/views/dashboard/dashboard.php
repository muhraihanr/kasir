<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="row">

        <!-- Total Penjualan Hari Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Penjualan Hari Ini</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp <?= number_format($total_penjualan, 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Transaksi Hari Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Jumlah Transaksi Hari Ini</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $jumlah_transaksi; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barang Aktif -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Barang Aktif</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $jumlah_barang; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Pelanggan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Jumlah Pelanggan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $jumlah_pelanggan; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
