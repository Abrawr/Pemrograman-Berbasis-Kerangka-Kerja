<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit = is_array($event);
$dateVal = $isEdit ? date('Y-m-d\TH:i', strtotime($event['event_date'])) : '2027-06-01T09:00';
$tiersList = $tiers !== [] ? $tiers : [['id' => 0, 'name' => 'Reguler', 'price' => 100000, 'quota' => 100], ['id' => 0, 'name' => '', 'price' => 250000, 'quota' => 50]];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Event' : 'Tambah Event Baru' ?></h1>
        <p class="text-secondary mb-0">Lengkapi detail acara dan minimal satu kategori tiket.</p>
    </div>
    <a href="<?= site_url('panel/events') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
</div>

<form action="<?= site_url('panel/events/save') ?>" method="post" class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $isEdit ? (int) $event['id'] : 0 ?>">

        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <label for="title" class="form-label small fw-semibold">Judul Event</label>
                <input type="text" id="title" name="title" value="<?= esc($event['title'] ?? old('title')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="category" class="form-label small fw-semibold">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <?php foreach (['Konferensi', 'Konser', 'Seminar', 'Olahraga', 'Festival'] as $cat): ?>
                        <option value="<?= esc($cat) ?>" <?= ($event['category'] ?? '') === $cat ? 'selected' : '' ?>><?= esc($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="city" class="form-label small fw-semibold">Kota</label>
                <input type="text" id="city" name="city" value="<?= esc($event['city'] ?? old('city')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="venue" class="form-label small fw-semibold">Lokasi Venue</label>
                <input type="text" id="venue" name="venue" value="<?= esc($event['venue'] ?? old('venue')) ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="event_date" class="form-label small fw-semibold">Tanggal &amp; Jam</label>
                <input type="datetime-local" id="event_date" name="event_date" value="<?= esc($dateVal) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label for="banner_path" class="form-label small fw-semibold">Ilustrasi Banner</label>
                <select id="banner_path" name="banner_path" class="form-select">
                    <?php
                    $banners = [
                        'assets/images/events/devsummit.svg'      => 'Konferensi Teknologi (Biru)',
                        'assets/images/events/music-fest.svg'     => 'Festival Musik (Magenta)',
                        'assets/images/events/cloud-security.svg' => 'Workshop & Seminar (Zamrud)',
                        'assets/images/events/night-run.svg'      => 'Olahraga (Oranye)',
                        'assets/images/events/design-expo.svg'    => 'Desain Expo (Indigo)',
                        'assets/images/events/game-showcase.svg'  => 'Showcase Kreatif (Teal)',
                    ];
                    foreach ($banners as $path => $label):
                    ?>
                        <option value="<?= esc($path) ?>" <?= ($event['banner_path'] ?? '') === $path ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label small fw-semibold">Status Publikasi</label>
                <select id="status" name="status" class="form-select">
                    <?php foreach (['published' => 'Published (Tayang)', 'draft' => 'Draft', 'archived' => 'Archived'] as $val => $lbl): ?>
                        <option value="<?= esc($val) ?>" <?= ($event['status'] ?? 'published') === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-semibold">Deskripsi Acara</label>
                <textarea id="description" name="description" rows="3" class="form-control"><?= esc($event['description'] ?? old('description')) ?></textarea>
            </div>
        </div>

        <h2 class="h6 fw-bold mb-3">Kategori Tiket &amp; Kuota</h2>
        <div class="d-grid gap-2 mb-4">
            <?php foreach ($tiersList as $tier): ?>
                <div class="row g-2 align-items-end border rounded-3 p-3 bg-light">
                    <input type="hidden" name="tier_id[]" value="<?= (int) ($tier['id'] ?? 0) ?>">
                    <div class="col-md-5">
                        <label class="form-label small mb-1">Nama Kategori</label>
                        <input type="text" name="tier_name[]" value="<?= esc($tier['name'] ?? '') ?>" class="form-control form-control-sm" placeholder="Contoh: VIP / Reguler (kosongkan jika tidak dipakai)">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Harga (Rp)</label>
                        <input type="number" name="tier_price[]" min="0" value="<?= (int) ($tier['price'] ?? 0) ?>" class="form-control form-control-sm tkt-num">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Kuota</label>
                        <input type="number" name="tier_quota[]" min="1" value="<?= (int) ($tier['quota'] ?? 50) ?>" class="form-control form-control-sm tkt-num">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Event</button>
    </div>
</form>
<?= $this->endSection() ?>
