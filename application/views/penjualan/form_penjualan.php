<form action="<?= base_url('penjualan/simpan'); ?>" method="post">
    <div class="card">
        <div class="card-header">
            <h6 class="font-weight-bold text-primary">Transaksi Penjualan</h6>
        </div>
        <div class="card-body">

            <!-- Pilihan Jenis Pembeli -->
            <div class="form-group">
                <label>Jenis Pembeli <span class="text-danger">*</span></label>
                <select id="jenis-pembeli" class="form-control" name="jenis_pembeli" required>
                    <option value="umum">Umum</option>
                    <option value="member">Member</option>
                </select>
            </div>

            <!-- Dropdown Pelanggan (muncul hanya jika Member) -->
            <div class="form-group" id="member-container" style="display: none;">
                <label>Nama Pelanggan <span class="text-danger">*</span></label>
                <select name="PelangganID" class="form-control" required>
                    <option value="" selected disabled>-- Pilih Member --</option>

                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['PelangganID']; ?>">
                            <?= htmlspecialchars($p['NamaPelanggan'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>


            </div>

            <hr>

            <!-- Detail Produk -->
            <div class="card">
                <div class="card-header">
                    <h6 class="font-weight-bold text-primary">Detail Produk</h6>
                </div>
                <div class="card-body">
                    <div id="produk-container">
                        <div class="form-row produk-item mb-3">
                            <div class="col-md-4">
                                <label>Produk <span class="text-danger">*</span></label>
                                <select class="form-control produk" name="produk[]" required>
                                    <option value="" data-harga="">-- Pilih Produk --</option>
                                    <?php foreach ($produk as $item): ?>
                                        <option value="<?= $item['ProdukID']; ?>" data-harga="<?= $item['Harga']; ?>">
                                            <?= $item['NamaProduk']; ?> (Stok: <?= $item['Stok']; ?>) - Rp <?= number_format($item['Harga'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control jumlah" name="jumlah[]" value="1" min="1" required>
                            </div>
                            <div class="col-md-2">
                                <label>Harga</label>
                                <input type="text" class="form-control harga" name="harga[]" readonly>
                            </div>
                            <div class="col-md-2">
                                <label>Subtotal</label>
                                <input type="text" class="form-control subtotal" name="subtotal[]" readonly>
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-danger btn-hapus">X</button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="tambah-produk" class="btn btn-primary btn-sm mt-2">
                        + Tambah Produk
                    </button>

                    <div class="text-right mt-4">
                        <h5><strong>Total Harga:</strong></h5>
                        <input type="text" id="total-harga" name="total_harga_tampil" class="form-control text-right" readonly>
                        <input type="hidden" id="total-harga-real" name="total_harga">
                    </div>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="text-right mt-4">
                <button type="submit" class="btn btn-success">💾 Simpan Transaksi</button>
            </div>
        </div>
    </div>
</form>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const produkContainer = document.getElementById("produk-container");
        const tambahBtn = document.getElementById("tambah-produk");
        const jenisPembeli = document.getElementById("jenis-pembeli");
        const memberContainer = document.getElementById("member-container");

        jenisPembeli.addEventListener("change", function() {
            memberContainer.style.display = this.value === "member" ? "block" : "none";
            if (this.value !== "member") document.getElementById("pelanggan").value = "";
        });

        function formatRupiah(angka) {
            return "Rp " + angka.toLocaleString("id-ID");
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll(".subtotal").forEach(function(el) {
                const val = el.value.replace(/[^0-9]/g, "");
                total += parseFloat(val) || 0;
            });
            document.getElementById("total-harga").value = formatRupiah(total);
            document.getElementById("total-harga-real").value = total;
        }

        function updateHargaSubtotal(item) {
            const select = item.querySelector(".produk");
            const jumlahInput = item.querySelector(".jumlah");
            const hargaInput = item.querySelector(".harga");
            const subtotalInput = item.querySelector(".subtotal");

            const harga = parseFloat(select.selectedOptions[0].dataset.harga || 0);
            const jumlah = parseInt(jumlahInput.value) || 0;
            const subtotal = harga * jumlah;

            hargaInput.value = harga ? formatRupiah(harga) : "";
            subtotalInput.value = subtotal ? formatRupiah(subtotal) : "";

            hitungTotal();
        }

        produkContainer.addEventListener("change", function(e) {
            if (e.target.classList.contains("produk") || e.target.classList.contains("jumlah")) {
                const item = e.target.closest(".produk-item");
                updateHargaSubtotal(item);
            }
        });

        tambahBtn.addEventListener("click", function() {
            const itemPertama = produkContainer.querySelector(".produk-item");
            const itemBaru = itemPertama.cloneNode(true);

            itemBaru.querySelectorAll("label").forEach(label => label.remove());

            itemBaru.querySelectorAll("input").forEach((input) => (input.value = ""));
            itemBaru.querySelector(".produk").selectedIndex = 0;

            produkContainer.appendChild(itemBaru);
        });

        produkContainer.addEventListener("click", function(e) {
            if (e.target.classList.contains("btn-hapus")) {
                if (document.querySelectorAll(".produk-item").length > 1) {
                    e.target.closest(".produk-item").remove();
                    hitungTotal();
                }
            }
        });
    });

    $(document).ready(function() {
        $('.produk').select2();
    });
</script>