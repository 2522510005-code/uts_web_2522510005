<!-- Dashboard - INDRA IRIANSA (2522510005) -->
<div class="content-header mb-3">
    <h4 class="mb-0">Dashboard</h4>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-0"><?= (int) $jumlah_penyewa ?></h2>
                    <div>Jumlah Penyewa</div>
                </div>
                <i class="fas fa-users fa-3x" style="opacity:.4"></i>
            </div>
            <a href="<?= site_url('Penyewa_C005') ?>" class="card-footer text-white text-center d-block">
                Lihat data <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Selamat datang di Sistem Rental Mobil</h5>
        <p class="mb-0 text-muted">
            UTS Desain dan Pemrograman Web Lanjutan &mdash; INDRA IRIANSA (NIM 2522510005).
            Gunakan menu <b>Master Data &rarr; Penyewa</b> di sebelah kiri untuk mengelola data penyewa.
        </p>
    </div>
</div>
