<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 tkt-no-print">
    <div>
        <h1 class="h3 fw-bold mb-1">E-Ticket Resmi TIKETIN</h1>
        <p class="text-secondary mb-0">
            Pesanan <span class="tkt-code fw-semibold text-dark"><?= esc($order['order_code']) ?></span> &middot;
            Dibayar melalui <?= esc($order['payment_method']) ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / Simpan PDF</button>
        <a href="<?= site_url('my-orders') ?>" class="btn btn-outline-secondary btn-sm">Kembali ke Pesanan</a>
    </div>
</div>

<div class="d-grid gap-4">
    <?php foreach ($tickets as $t): ?>
        <article class="tkt-ticket-sheet shadow-sm">
            <div class="row g-0 align-items-stretch">
                <div class="col-md-8 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"><?= esc($order['tier_name']) ?></span>
                            <span class="badge <?= status_badge_class($t['status']) ?>">STATUS: <?= esc(strtoupper($t['status'])) ?></span>
                        </div>
                        <h2 class="h4 fw-bold mb-3"><?= esc($order['event_title']) ?></h2>
                        <div class="row g-3 small">
                            <div class="col-sm-6">
                                <div class="text-secondary">Nama Pemegang</div>
                                <div class="fw-semibold fs-6 text-dark"><?= esc($t['holder_name']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-secondary">Tanggal &amp; Jam</div>
                                <div class="fw-semibold text-dark tkt-num"><?= esc(date('d F Y, H:i', strtotime($order['event_date']))) ?> WIB</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-secondary">Lokasi Venue</div>
                                <div class="fw-semibold text-dark"><?= esc($order['venue']) ?>, <?= esc($order['city']) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-secondary">Kode Pesanan</div>
                                <div class="tkt-code fw-semibold text-dark"><?= esc($order['order_code']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php if ($t['status'] === 'used' && ! empty($t['checked_in_at'])): ?>
                        <div class="mt-3 pt-2 border-top small text-primary-emphasis tkt-num">
                            Telah Check-In pada <?= esc($t['checked_in_at']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4 tkt-ticket-stub p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <div class="p-2 bg-white border rounded-3 mb-2">
                        <?= generate_qr_svg($t['ticket_code'], 152) ?>
                    </div>
                    <div class="tkt-code fw-bold text-dark small mb-1"><?= esc($t['ticket_code']) ?></div>
                    <div class="text-secondary" style="font-size: 0.78rem;">Tunjukkan kode QR ini ke petugas gate</div>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
