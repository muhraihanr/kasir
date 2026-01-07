<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $title; ?></h1>

    <div class="card shadow">
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="NamaProduk" id="NamaProduk" class="form-control" required>
                    <small id="infoProduk" class="form-text text-muted">
                        Jika produk sudah ada, harga tidak perlu diisi.
                    </small>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="Harga" id="Harga" class="form-control">
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="Stok" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="<?= base_url('produk'); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
$(document).ready(function () {
    $('#NamaProduk').on('blur', function () {
        let nama = $(this).val();

        if (nama.length === 0) return;

        $.ajax({
            url: "<?= base_url('produk/cek_nama'); ?>",
            type: "POST",
            data: { NamaProduk: nama },
            dataType: "json",
            success: function (res) {
                if (res.exists) {
                    $('#infoProduk')
                        .text('Produk sudah ada, harga dikunci dan stok akan ditambahkan.')
                        .removeClass('text-muted')
                        .addClass('text-warning');

                    $('#Harga')
                        .val(res.harga)
                        .prop('readonly', true)
                        .removeAttr('required');
                } else {
                    $('#infoProduk')
                        .text('Produk baru, silakan isi harga.')
                        .removeClass('text-warning')
                        .addClass('text-muted');

                    $('#Harga')
                        .val('')
                        .prop('readonly', false)
                        .attr('required', true);
                }
            }
        });
    });
});
</script>
