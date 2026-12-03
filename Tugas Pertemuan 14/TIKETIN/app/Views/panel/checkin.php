<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Verifikasi Check-In Gate</h1>
        <p class="text-secondary mb-0">Pindai atau masukkan kode E-Ticket QR untuk memvalidasi kehadiran peserta satu kali.</p>
    </div>
    <a href="<?= site_url('panel') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Input Kode Tiket</h2>
                <form action="<?= site_url('panel/checkin') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="ticket_code" class="form-label small fw-semibold">Kode Tiket (contoh: TKT-20261203-0001)</label>
                        <input type="text" id="ticket_code" name="ticket_code" class="form-control tkt-code" placeholder="TKT-XXXXXXXX-XXXX" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-semibold">Verifikasi &amp; Check-In</button>
                </form>
            </div>
        </div>

        <?php if (is_array($result) && isset($result['ticket'])): ?>
            <?php $tk = $result['ticket']; ?>
            <div class="card border-2 <?= $result['ok'] ? 'border-success' : 'border-danger' ?> shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="tkt-code fw-bold"><?= esc($tk['ticket_code']) ?></span>
                        <span class="badge <?= status_badge_class($tk['status']) ?>"><?= esc(strtoupper($tk['status'])) ?></span>
                    </div>
                    <p class="fw-semibold mb-1"><?= esc($tk['event_title']) ?></p>
                    <p class="small text-secondary mb-2">
                        Pemegang: <strong><?= esc($tk['holder_name']) ?></strong> &middot; Kategori: <?= esc($tk['tier_name']) ?>
                    </p>
                    <?php if (! empty($tk['checked_in_at'])): ?>
                        <div class="small text-secondary tkt-num">Waktu check-in: <?= esc($tk['checked_in_at']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Daftar Tiket &amp; Status Check-In Terkini</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Pemegang &amp; Event</th>
                            <th>Status</th>
                            <th>Waktu Check-In</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $row): ?>
                            <tr>
                                <td class="tkt-code small fw-semibold"><?= esc($row['ticket_code']) ?></td>
                                <td>
                                    <div class="small fw-semibold"><?= esc($row['holder_name']) ?></div>
                                    <div class="text-secondary" style="font-size: 0.78rem;"><?= esc($row['event_title']) ?></div>
                                </td>
                                <td><span class="badge <?= status_badge_class($row['status']) ?>"><?= esc(strtoupper($row['status'])) ?></span></td>
                                <td class="small text-secondary tkt-num"><?= esc($row['checked_in_at'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
