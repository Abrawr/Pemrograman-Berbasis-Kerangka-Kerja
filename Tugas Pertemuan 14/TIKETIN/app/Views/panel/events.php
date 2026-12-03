<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Kelola Event &amp; Kuota</h1>
        <p class="text-secondary mb-0">Buat acara baru, perbarui informasi venue, serta atur harga dan kuota tiket.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= site_url('panel/events/create') ?>" class="btn btn-primary btn-sm">+ Tambah Event Baru</a>
        <a href="<?= site_url('panel') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Judul Event</th>
                    <th>Kategori &amp; Kota</th>
                    <th>Jadwal</th>
                    <th class="text-end">Terjual / Kuota</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($ev['title']) ?></div>
                            <div class="small text-secondary"><?= esc($ev['venue']) ?></div>
                        </td>
                        <td><?= esc($ev['category']) ?> &middot; <?= esc($ev['city']) ?></td>
                        <td class="small tkt-num"><?= esc(date('d M Y H:i', strtotime($ev['event_date']))) ?></td>
                        <td class="text-end fw-semibold tkt-num"><?= (int) $ev['total_sold'] ?> / <?= (int) $ev['total_quota'] ?></td>
                        <td><span class="badge <?= status_badge_class($ev['status']) ?>"><?= esc(strtoupper($ev['status'])) ?></span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= site_url('panel/events/edit/' . $ev['id']) ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                <form action="<?= site_url('panel/events/delete/' . $ev['id']) ?>" method="post" onsubmit="return confirm('Hapus atau arsipkan event ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
