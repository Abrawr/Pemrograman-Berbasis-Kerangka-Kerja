<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-1">Daftar Akun Customer</h1>
                <p class="text-secondary small mb-4">Buat akun pembeli baru untuk memesan tiket dan menyimpan riwayat E-Ticket QR Anda.</p>

                <form action="<?= site_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi (min. 6 karakter)</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Daftar Sekarang</button>
                </form>

                <hr class="my-4">
                <p class="small text-secondary mb-0 text-center">
                    Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
