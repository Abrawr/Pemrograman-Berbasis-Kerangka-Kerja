<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Jelajah Event</h1>
        <p class="text-secondary mb-0">Cari acara berdasarkan kata kunci, kategori, atau kota penyelenggaraan.</p>
    </div>
    <span class="badge bg-secondary-subtle text-dark px-3 py-2 tkt-num">
        <?= count($events) ?> Event Ditemukan
    </span>
</div>

<form method="get" action="<?= site_url('events') ?>" class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label small fw-semibold">Kata Kunci</label>
                <input type="text" id="q" name="q" value="<?= esc($filters['q'] ?? '') ?>" class="form-control" placeholder="Judul event, venue, atau kota...">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label small fw-semibold">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= esc($cat) ?>" <?= ($filters['category'] ?? '') === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="city" class="form-label small fw-semibold">Kota</label>
                <select id="city" name="city" class="form-select">
                    <option value="">Semua Kota</option>
                    <?php foreach ($cities as $ct): ?>
                        <option value="<?= esc($ct) ?>" <?= ($filters['city'] ?? '') === $ct ? 'selected' : '' ?>><?= esc($ct) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="<?= site_url('events') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<?php if ($events === []): ?>
    <div class="card border-0 shadow-sm text-center p-5">
        <h2 class="h5 fw-bold mb-2">Belum Ada Event yang Cocok</h2>
        <p class="text-secondary mb-3">Ubah kata kunci atau hapus penyaring kategori/kota untuk melihat event aktif.</p>
        <div>
            <a href="<?= site_url('events') ?>" class="btn btn-primary">Tampilkan Semua Event</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($events as $ev): ?>
            <div class="col-md-6 col-lg-4">
                <article class="tkt-card h-100 d-flex flex-column">
                    <img src="<?= base_url($ev['banner_path']) ?>" alt="Banner <?= esc($ev['title']) ?>" class="tkt-poster">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= esc($ev['category']) ?></span>
                            <span class="small text-secondary tkt-num">Sisa <?= (int) ($ev['total_remaining'] ?? 0) ?> tiket</span>
                        </div>
                        <h2 class="h5 fw-bold mb-2"><?= esc($ev['title']) ?></h2>
                        <p class="small text-secondary mb-3">
                            <?= esc($ev['venue']) ?> &middot; <?= esc($ev['city']) ?><br>
                            <span class="tkt-num"><?= esc(date('d M Y, H:i', strtotime($ev['event_date']))) ?> WIB</span>
                        </p>
                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary">Mulai dari</div>
                                <div class="fw-bold text-dark tkt-num"><?= rupiah((int) ($ev['min_price'] ?? 0)) ?></div>
                            </div>
                            <a href="<?= site_url('events/' . $ev['slug']) ?>" class="btn btn-primary btn-sm px-3">Pilih Tiket</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
