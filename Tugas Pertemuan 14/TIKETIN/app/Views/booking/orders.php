<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pesanan &amp; Tiket Saya</h1>
        <p class="text-secondary mb-0">Daftar transaksi pemesanan tiket dan akses cepat ke E-Ticket QR Anda.</p>
    </div>
    <a href="<?= site_url('events') ?>" class="btn btn-primary btn-sm">Pesan Tiket Lain</a>
</div>

<?php if ($orders === []): ?>
    <div class="card border-0 shadow-sm text-center p-5">
        <h2 class="h5 fw-bold mb-2">Belum Ada Pemesanan Tiket</h2>
        <p class="text-secondary mb-3">Jelajahi event yang sedang berlangsung untuk memesan tiket pertama Anda.</p>
        <div>
            <a href="<?= site_url('events') ?>" class="btn btn-primary">Jelajah Event</a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Event</th>
                        <th>Kategori &amp; Qty</th>
                        <th class="text-end">Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td class="tkt-code fw-semibold"><?= esc($o['order_code']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($o['event_title']) ?></div>
                                <div class="small text-secondary tkt-num"><?= esc($o['city']) ?> &middot; <?= esc(date('d M Y', strtotime($o['event_date']))) ?></div>
                            </td>
                            <td class="tkt-num"><?= esc($o['tier_name']) ?> &times; <?= (int) $o['quantity'] ?></td>
                            <td class="text-end fw-semibold tkt-num"><?= rupiah((int) $o['total_amount']) ?></td>
                            <td>
                                <span class="badge <?= status_badge_class($o['status']) ?>"><?= esc(strtoupper($o['status'])) ?></span>
                            </td>
                            <td class="text-end">
                                <?php if ($o['status'] === 'paid'): ?>
                                    <a href="<?= site_url('tickets/' . $o['order_code']) ?>" class="btn btn-primary btn-sm">Buka E-Ticket</a>
                                <?php elseif ($o['status'] === 'pending'): ?>
                                    <a href="<?= site_url('booking/payment/' . $o['order_code']) ?>" class="btn btn-success btn-sm">Bayar Sekarang</a>
                                <?php else: ?>
                                    <span class="small text-secondary">Dibatalkan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
