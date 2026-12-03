<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div>
                        <h1 class="h4 fw-bold mb-1">Konfirmasi Pembayaran Simulasi</h1>
                        <div class="small text-secondary">Kode Pesanan: <span class="tkt-code fw-semibold text-dark"><?= esc($order['order_code']) ?></span></div>
                    </div>
                    <span class="badge <?= status_badge_class($order['status']) ?> px-3 py-2"><?= esc(strtoupper($order['status'])) ?></span>
                </div>

                <div class="row g-3 bg-light rounded-3 p-3 border mb-4">
                    <div class="col-sm-6">
                        <div class="small text-secondary">Event</div>
                        <div class="fw-semibold"><?= esc($order['event_title']) ?></div>
                        <div class="small text-secondary"><?= esc($order['venue']) ?>, <?= esc($order['city']) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="small text-secondary">Kategori &amp; Jumlah</div>
                        <div class="fw-semibold tkt-num"><?= esc($order['tier_name']) ?> &times; <?= (int) $order['quantity'] ?> tiket</div>
                        <div class="small text-secondary tkt-num">Harga satuan: <?= rupiah((int) $order['unit_price']) ?></div>
                    </div>
                    <div class="col-12 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Total Pembayaran</span>
                        <span class="h4 fw-bold text-primary mb-0 tkt-num"><?= rupiah((int) $order['total_amount']) ?></span>
                    </div>
                </div>

                <?php if ($order['status'] === 'pending'): ?>
                    <form action="<?= site_url('booking/payment/' . $order['order_code']) ?>" method="post" class="mb-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="pay">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="holder_name" class="form-label small fw-semibold">Nama Pemegang Tiket</label>
                                <input type="text" id="holder_name" name="holder_name" value="<?= esc($order['buyer_name']) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="payment_method" class="form-label small fw-semibold">Kanal Pembayaran Simulasi</label>
                                <select id="payment_method" name="payment_method" class="form-select">
                                    <?php foreach (['QRIS', 'VA BCA', 'Transfer Mandiri', 'Kartu Debit'] as $pm): ?>
                                        <option value="<?= esc($pm) ?>" <?= $order['payment_method'] === $pm ? 'selected' : '' ?>><?= esc($pm) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-success fw-semibold px-4">Konfirmasi Pembayaran &amp; Terbitkan E-Ticket</button>
                        </div>
                    </form>

                    <form action="<?= site_url('booking/payment/' . $order['order_code']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan Pesanan &amp; Kembalikan Kuota</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary mb-3">Pesanan ini berstatus <strong><?= esc($order['status']) ?></strong>.</div>
                    <a href="<?= site_url('events') ?>" class="btn btn-primary">Kembali ke Daftar Event</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
