<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - DompetPintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
            <h2 class="text-center text-3xl font-bold mb-2">Daftar Akun</h2>
            <p class="text-center text-gray-600 mb-8">Mulai kelola keuanganmu dengan DompetPintar</p>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="name" id="name" 
                               value="<?= old('name') ?>"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <?php if (isset($validation) && $validation->hasError('name')) : ?>
                            <p class="mt-1 text-sm text-red-600"><?= $validation->getError('name') ?></p>
                        <?php endif ?>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" 
                               value="<?= old('email') ?>"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <?php if (isset($validation) && $validation->hasError('email')) : ?>
                            <p class="mt-1 text-sm text-red-600"><?= $validation->getError('email') ?></p>
                        <?php endif ?>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" name="password" id="password" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <?php if (isset($validation) && $validation->hasError('password')) : ?>
                            <p class="mt-1 text-sm text-red-600"><?= $validation->getError('password') ?></p>
                        <?php endif ?>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <?php if (isset($validation) && $validation->hasError('confirm_password')) : ?>
                            <p class="mt-1 text-sm text-red-600"><?= $validation->getError('confirm_password') ?></p>
                        <?php endif ?>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="<?= base_url('login') ?>" class="text-blue-600 hover:text-blue-500">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</body>
</html> 