<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('events') ?>">Jelajah Event</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($event['title']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-7">
        <article class="card border-0 shadow-sm overflow-hidden">
            <img src="<?= base_url($event['banner_path']) ?>" alt="Poster <?= esc($event['title']) ?>" class="tkt-poster">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= esc($event['category']) ?></span>
                    <span class="badge bg-secondary-subtle text-dark"><?= esc($event['city']) ?></span>
                </div>
                <h1 class="h3 fw-bold mb-3"><?= esc($event['title']) ?></h1>
                <div class="row g-3 bg-light rounded-3 p-3 mb-3 border">
                    <div class="col-sm-6">
                        <div class="small text-secondary">Jadwal Acara</div>
                        <div class="fw-semibold tkt-num"><?= esc(date('d F Y, H:i', strtotime($event['event_date']))) ?> WIB</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-secondary">Lokasi Venue</div>
                        <div class="fw-semibold"><?= esc($event['venue']) ?>, <?= esc($event['city']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-secondary">Penyelenggara</div>
                        <div class="fw-semibold"><?= esc($event['organizer_name'] ?? 'Panitia Resmi') ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-secondary">Status Event</div>
                        <span class="badge <?= status_badge_class($event['status']) ?>"><?= esc(strtoupper($event['status'])) ?></span>
                    </div>
                </div>
                <h2 class="h6 fw-bold">Deskripsi Acara</h2>
                <p class="text-secondary mb-0"><?= nl2br(esc($event['description'])) ?></p>
            </div>
        </article>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Pilih Kategori &amp; Pesan Tiket</h2>

                <?php if ($tiers === []): ?>
                    <p class="text-secondary mb-0">Belum ada kategori tiket yang dibuka untuk event ini.</p>
                <?php elseif (! current_user()): ?>
                    <div class="list-group mb-3">
                        <?php foreach ($tiers as $tier): ?>
                            <?php $rem = max(0, (int) $tier['quota'] - (int) $tier['sold_count']); ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold"><?= esc($tier['name']) ?></div>
                                    <div class="small text-secondary tkt-num">Tersedia: <?= $rem ?> dari <?= (int) $tier['quota'] ?></div>
                                </div>
                                <div class="fw-bold text-primary tkt-num"><?= rupiah((int) $tier['price']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="alert alert-info mb-3 small">
                        Silakan masuk terlebih dahulu agar pemesanan tiket Anda tersimpan dan E-Ticket QR dapat diterbitkan.
                    </div>
                    <a href="<?= site_url('login') ?>" class="btn btn-primary w-100 fw-semibold">Masuk untuk Memesan Tiket</a>
                <?php else: ?>
                    <form action="<?= site_url('booking/checkout') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori Tiket</label>
                            <div class="d-grid gap-2">
                                <?php foreach ($tiers as $idx => $tier): ?>
                                    <?php
                                    $rem = max(0, (int) $tier['quota'] - (int) $tier['sold_count']);
                                    $disabled = $rem <= 0 ? 'disabled' : '';
                                    ?>
                                    <label class="border rounded-3 p-3 d-flex justify-content-between align-items-center gap-2 <?= $rem <= 0 ? 'bg-light opacity-75' : '' ?>" style="cursor:pointer;">
                                        <span class="d-flex align-items-center gap-2">
                                            <input class="form-check-input mt-0" type="radio" name="ticket_type_id" value="<?= (int) $tier['id'] ?>" <?= $idx === 0 && $rem > 0 ? 'checked' : '' ?> <?= $disabled ?> required>
                                            <span>
                                                <span class="d-block fw-semibold"><?= esc($tier['name']) ?></span>
                                                <span class="small text-secondary tkt-num">Sisa kuota: <?= $rem ?> / <?= (int) $tier['quota'] ?></span>
                                            </span>
                                        </span>
                                        <span class="fw-bold text-primary tkt-num"><?= rupiah((int) $tier['price']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-5">
                                <label for="quantity" class="form-label small fw-semibold">Jumlah</label>
                                <input type="number" id="quantity" name="quantity" min="1" max="10" value="1" class="form-control tkt-num" required>
                            </div>
                            <div class="col-7">
                                <label for="payment_method" class="form-label small fw-semibold">Metode Bayar</label>
                                <select id="payment_method" name="payment_method" class="form-select">
                                    <option value="QRIS">QRIS (Instan)</option>
                                    <option value="VA BCA">Virtual Account BCA</option>
                                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                                    <option value="Kartu Debit">Kartu Debit</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Lanjutkan ke Pembayaran</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
