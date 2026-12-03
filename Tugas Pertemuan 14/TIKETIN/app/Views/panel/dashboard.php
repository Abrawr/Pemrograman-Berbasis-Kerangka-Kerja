<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $user = current_user(); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Panel Operasional TIKETIN</h1>
        <p class="text-secondary mb-0">Ringkasan penjualan, ketersediaan kuota, dan status validasi gate berdasarkan peran <strong><?= esc(strtoupper($user['role'])) ?></strong>.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= site_url('panel/checkin') ?>" class="btn btn-success btn-sm">Check-In Gate</a>
        <?php if (is_role(['admin', 'organizer'])): ?>
            <a href="<?= site_url('panel/events') ?>" class="btn btn-primary btn-sm">Kelola Event</a>
            <a href="<?= site_url('panel/orders') ?>" class="btn btn-outline-primary btn-sm">Semua Transaksi</a>
        <?php endif; ?>
        <?php if (is_role('admin')): ?>
            <a href="<?= site_url('panel/users') ?>" class="btn btn-outline-dark btn-sm">Pengguna &amp; RBAC</a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="tkt-kpi">
            <div class="small text-secondary mb-1">Total Event Aktif</div>
            <div class="h3 fw-bold mb-0 tkt-num"><?= count($events) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="tkt-kpi">
            <div class="small text-secondary mb-1">Transaksi Lunas</div>
            <div class="h3 fw-bold mb-0 tkt-num"><?= (int) $paidOrders ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="tkt-kpi">
            <div class="small text-secondary mb-1">Pendapatan Lunas</div>
            <div class="h4 fw-bold mb-0 text-primary tkt-num"><?= rupiah($paidRevenue) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="tkt-kpi">
            <div class="small text-secondary mb-1">Check-In / Tiket Valid</div>
            <div class="h3 fw-bold mb-0 tkt-num"><?= (int) $checkedCount ?> / <?= (int) ($checkedCount + $validCount) ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Ringkasan Event &amp; Kuota</h2>
                <?php if (is_role(['admin', 'organizer'])): ?>
                    <a href="<?= site_url('panel/events/create') ?>" class="btn btn-primary btn-sm">+ Event Baru</a>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Status</th>
                            <th class="text-end">Terjual / Kuota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $ev): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= esc($ev['title']) ?></div>
                                    <div class="small text-secondary"><?= esc($ev['city']) ?></div>
                                </td>
                                <td><span class="badge <?= status_badge_class($ev['status']) ?>"><?= esc(strtoupper($ev['status'])) ?></span></td>
                                <td class="text-end tkt-num fw-semibold"><?= (int) $ev['total_sold'] ?> / <?= (int) $ev['total_quota'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Transaksi Terbaru</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th class="text-end">Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>
                                    <div class="tkt-code small fw-semibold"><?= esc($o['order_code']) ?></div>
                                    <div class="small text-secondary"><?= esc($o['buyer_name']) ?></div>
                                </td>
                                <td class="text-end tkt-num small fw-semibold"><?= rupiah((int) $o['total_amount']) ?></td>
                                <td><span class="badge <?= status_badge_class($o['status']) ?>"><?= esc(strtoupper($o['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
