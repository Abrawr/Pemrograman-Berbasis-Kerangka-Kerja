<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Daftar Transaksi Tiket</h1>
        <p class="text-secondary mb-0">Monitor seluruh pesanan masuk dari pembeli beserta status pembayarannya.</p>
    </div>
    <a href="<?= site_url('panel') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Order</th>
                    <th>Pembeli</th>
                    <th>Event &amp; Kategori</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="tkt-code fw-semibold"><?= esc($o['order_code']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($o['buyer_name']) ?></div>
                            <div class="small text-secondary"><?= esc($o['buyer_email']) ?></div>
                        </td>
                        <td>
                            <div><?= esc($o['event_title']) ?></div>
                            <div class="small text-secondary"><?= esc($o['tier_name']) ?></div>
                        </td>
                        <td class="text-end tkt-num"><?= (int) $o['quantity'] ?></td>
                        <td class="text-end fw-semibold tkt-num"><?= rupiah((int) $o['total_amount']) ?></td>
                        <td><?= esc($o['payment_method']) ?></td>
                        <td><span class="badge <?= status_badge_class($o['status']) ?>"><?= esc(strtoupper($o['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
