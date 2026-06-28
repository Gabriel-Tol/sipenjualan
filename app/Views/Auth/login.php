<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="card shadow">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-shop" style="font-size: 3rem; color: #0d6efd;"></i>
            <h4 class="mt-2">Toko Sinar Laris</h4>
            <p class="text-muted">Silakan masuk ke akun Anda</p>
        </div>

        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger" role="alert">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= esc($error) ?>
                        <br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= esc(session('errors')) ?>
                <?php endif ?>
            </div>
        <?php endif; ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success" role="alert"><?= esc(session('message')) ?></div>
        <?php endif; ?>

        <form action="<?= url_to('login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="email" class="form-label">Email atau Username</label>
                <input type="text" class="form-control" id="email" name="email"
                       value="<?= old('email') ?>" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember"
                           <?php if (old('remember')): ?> checked<?php endif ?>>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
