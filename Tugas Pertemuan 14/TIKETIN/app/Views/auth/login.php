<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center g-4">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-1">Masuk ke TIKETIN</h1>
                <p class="text-secondary small mb-4">Gunakan akun Customer untuk membeli tiket atau akun Pengelola/Petugas untuk mengakses Panel.</p>

                <form action="<?= site_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" class="form-control" placeholder="nama@tiketin.test" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
                </form>

                <hr class="my-4">
                <p class="small text-secondary mb-0 text-center">
                    Belum punya akun pembeli? <a href="<?= site_url('register') ?>" class="fw-semibold">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h6 fw-bold mb-3">Akun Demo Pengujian 4 Peran (RBAC)</h2>
                <div class="table-responsive">
                    <table class="table table-sm small align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Peran</th>
                                <th>Email</th>
                                <th>Kata Sandi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge bg-dark">Admin</span></td>
                                <td><code>admin@tiketin.test</code></td>
                                <td><code>Admin123!</code></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-primary">Organizer</span></td>
                                <td><code>organizer@tiketin.test</code></td>
                                <td><code>Organizer123!</code></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-success">Officer</span></td>
                                <td><code>officer@tiketin.test</code></td>
                                <td><code>Officer123!</code></td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-secondary">Customer</span></td>
                                <td><code>customer@tiketin.test</code></td>
                                <td><code>Customer123!</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
