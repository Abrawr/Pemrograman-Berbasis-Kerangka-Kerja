<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manajemen Pengguna &amp; Peran (RBAC)</h1>
        <p class="text-secondary mb-0">Atur hak akses akun Admin, Event Organizer, Petugas Gate, dan Customer.</p>
    </div>
    <a href="<?= site_url('panel') ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama &amp; Email</th>
                    <th>Peran (Role)</th>
                    <th>Status Aktif</th>
                    <th class="text-end">Simpan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <?php $formId = 'user-form-' . (int) $u['id']; ?>
                    <tr>
                        <td class="tkt-num">#<?= (int) $u['id'] ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($u['name']) ?></div>
                            <div class="small text-secondary"><?= esc($u['email']) ?></div>
                            <form id="<?= esc($formId) ?>" action="<?= site_url('panel/users/update/' . $u['id']) ?>" method="post">
                                <?= csrf_field() ?>
                            </form>
                        </td>
                        <td>
                            <select name="role" form="<?= esc($formId) ?>" class="form-select form-select-sm" aria-label="Peran <?= esc($u['name']) ?>">
                                <?php foreach (['admin', 'organizer', 'officer', 'customer'] as $r): ?>
                                    <option value="<?= esc($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select name="is_active" form="<?= esc($formId) ?>" class="form-select form-select-sm" aria-label="Status <?= esc($u['name']) ?>">
                                <option value="1" <?= (int) $u['is_active'] === 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= (int) $u['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </td>
                        <td class="text-end">
                            <button type="submit" form="<?= esc($formId) ?>" class="btn btn-primary btn-sm">Perbarui</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
