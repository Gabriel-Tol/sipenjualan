<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="flex min-h-screen split-layout">

    <!-- Left Panel: Branding -->
    <div class="hidden md:flex md:w-1/2 bg-surface relative overflow-hidden items-center justify-center">
        <!-- Ambient Blob -->
        <div class="ambient-blob"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-8">
            <!-- Icon -->
            <div class="mb-6">
                <i class="ph-bold ph-store text-text-primary text-4xl"></i>
            </div>

            <!-- Brand Name -->
            <h1 class="font-serif text-5xl lg:text-6xl font-bold text-text-primary tracking-tight leading-none mb-4">
                Toko Sinar Laris
            </h1>

            <!-- Separator -->
            <div class="w-12 h-0.5 bg-border mx-auto my-6"></div>

            <!-- Tagline -->
            <p class="font-sans text-base text-text-secondary">
                Sistem Informasi Penjualan & Stok
            </p>
        </div>
    </div>

    <!-- Right Panel: Login Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center px-6 py-12 md:px-12 lg:px-16">
        <div class="w-full max-w-sm">

            <!-- Mobile Header (visible only on mobile) -->
            <div class="md:hidden text-center mb-10">
                <div class="mb-4">
                    <i class="ph-bold ph-store text-text-primary text-3xl"></i>
                </div>
                <h1 class="font-serif text-3xl font-bold text-text-primary tracking-tight leading-none mb-2">
                    Toko Sinar Laris
                </h1>
                <div class="w-10 h-0.5 bg-border mx-auto my-4"></div>
                <p class="font-sans text-sm text-text-secondary">
                    Sistem Informasi Penjualan & Stok
                </p>
            </div>

            <!-- Form Container -->
            <div class="animate-fade-in-up">

                <!-- Form Title -->
                <h2 class="font-sans text-xl font-medium text-text-primary mb-2">Masuk ke akun Anda</h2>
                <p class="font-sans text-sm text-text-secondary mb-8">Masukkan kredensial Anda untuk melanjutkan</p>

                <!-- Error Messages -->
                <?php if (session('error') !== null) : ?>
                    <div class="border-l-3 border-pale-red-text bg-pale-red-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <p class="text-sm text-pale-red-text"><?= esc(session('error')) ?></p>
                    </div>
                <?php elseif (session('errors') !== null) : ?>
                    <div class="border-l-3 border-pale-red-text bg-pale-red-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <?php if (is_array(session('errors'))) : ?>
                            <?php foreach (session('errors') as $error) : ?>
                                <p class="text-sm text-pale-red-text"><?= esc($error) ?></p>
                            <?php endforeach ?>
                        <?php else : ?>
                            <p class="text-sm text-pale-red-text"><?= esc(session('errors')) ?></p>
                        <?php endif ?>
                    </div>
                <?php endif; ?>

                <!-- Success Message -->
                <?php if (session('message') !== null) : ?>
                    <div class="border-l-3 border-pale-green-text bg-pale-green-bg px-4 py-3 mb-6" style="border-left-width: 3px;">
                        <p class="text-sm text-pale-green-text"><?= esc(session('message')) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form action="<?= url_to('login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <!-- Username Field -->
                    <div class="mb-5">
                        <label for="username" class="block text-sm font-medium text-text-primary mb-2">
                            Username
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="<?= old('username') ?>"
                            required
                            autofocus
                            placeholder="Masukkan username"
                            class="input-field w-full h-12 px-4 text-base text-text-primary bg-white border border-border rounded-md placeholder-text-secondary"
                        >
                    </div>

                    <!-- Password Field -->
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-medium text-text-primary mb-2">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan password"
                            class="input-field w-full h-12 px-4 text-base text-text-primary bg-white border border-border rounded-md placeholder-text-secondary"
                        >
                    </div>

                    <!-- Remember Me -->
                    <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                        <div class="flex items-center mb-8">
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                class="custom-checkbox mr-2"
                                <?php if (old('remember')): ?> checked<?php endif ?>
                            >
                            <label for="remember" class="text-sm text-text-secondary cursor-pointer">
                                Ingat saya
                            </label>
                        </div>
                    <?php endif; ?>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="btn-primary w-full h-12 bg-text-primary text-white font-medium rounded-md flex items-center justify-center gap-2"
                    >
                        Masuk
                        <i class="ph-bold ph-arrow-right text-base"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
