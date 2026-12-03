<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tkt-hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold mb-3">Pesan Tiket Event Lebih Cepat dengan E-Ticket QR Terverifikasi</h1>
            <p class="mb-4 text-white-50">
                Temukan konser, konferensi teknologi, lokakarya, dan ajang olahraga terdekat.
                Setiap transaksi menjaga kuota secara transaksional hingga penerbitan E-Ticket dan validasi di pintu masuk.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= site_url('events') ?>" class="btn btn-light fw-semibold px-4">Jelajah Semua Event</a>
                <?php if (! current_user()): ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline-light px-4">Masuk Akun Demo</a>
                <?php elseif (is_role(['admin', 'organizer', 'officer'])): ?>
                    <a href="<?= site_url('panel') ?>" class="btn btn-outline-light px-4">Buka Panel Operasional</a>
                <?php else: ?>
                    <a href="<?= site_url('my-orders') ?>" class="btn btn-outline-light px-4">Lihat Tiket Saya</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="bg-dark bg-opacity-50 border border-light border-opacity-25 rounded-3 p-3">
                <h2 class="h6 fw-semibold mb-3">Alur Layanan TIKETIN</h2>
                <ol class="small mb-0 ps-3 text-light">
                    <li class="mb-1">Pilih event dan kategori tiket dengan kuota real-time.</li>
                    <li class="mb-1">Checkout transaksional dan pilih metode pembayaran.</li>
                    <li class="mb-1">E-Ticket berkode QR unik terbit otomatis setelah lunas.</li>
                    <li>Validasi sekali pakai oleh petugas gate saat kedatangan.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 fw-bold mb-0">Event Pilihan Mendatang</h2>
        <a href="<?= site_url('events') ?>" class="btn btn-outline-primary btn-sm">Lihat Katalog Lengkap</a>
    </div>

    <div class="row g-4">
        <?php foreach ($events as $ev): ?>
            <div class="col-md-6 col-lg-4">
                <article class="tkt-card h-100 d-flex flex-column">
                    <img src="<?= base_url($ev['banner_path']) ?>" alt="Banner <?= esc($ev['title']) ?>" class="tkt-poster">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= esc($ev['category']) ?></span>
                            <span class="small text-secondary"><?= esc($ev['city']) ?></span>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= esc($ev['title']) ?></h3>
                        <p class="small text-secondary mb-3">
                            <?= esc($ev['venue']) ?><br>
                            <span class="tkt-num"><?= esc(date('d M Y, H:i', strtotime($ev['event_date']))) ?> WIB</span>
                        </p>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary">Mulai dari</div>
                                <div class="fw-bold text-dark tkt-num"><?= rupiah((int) ($ev['min_price'] ?? 0)) ?></div>
                            </div>
                            <a href="<?= site_url('events/' . $ev['slug']) ?>" class="btn btn-primary btn-sm px-3">Detail &amp; Pesan</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?= $this->endSection() ?>
