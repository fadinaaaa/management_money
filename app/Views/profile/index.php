<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="p-6 max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pengaturan Akun</h1>
        <p class="mt-2 text-gray-600">Kelola informasi profil dan keamanan akun Anda</p>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="mb-6 flex items-center p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="mb-6 flex items-center p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-red-700"><?= session()->getFlashdata('error') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Informasi Profil</h2>
                        <span class="text-sm text-gray-500">Terakhir diperbarui: <?= date('d M Y', strtotime($user['updated_at'])) ?></span>
                    </div>
                    
                    <form action="<?= base_url('profile/update') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="space-y-6">
                            <!-- Profile Picture -->
                            <div class="flex items-center space-x-4">
                                <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span class="text-2xl font-semibold text-gray-600">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?= $user['name'] ?></p>
                                    <p class="text-sm text-gray-500"><?= $user['email'] ?></p>
                                </div>
                            </div>

                            <!-- Name Input -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <div class="mt-1">
                                    <input type="text" name="name" 
                                           value="<?= old('name', $user['name']) ?>" 
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           required>
                                </div>
                                <?php if (session('validation') && session('validation')->hasError('name')) : ?>
                                    <p class="mt-1 text-sm text-red-600"><?= session('validation')->getError('name') ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Email Input (Disabled) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <div class="mt-1 relative">
                                    <input type="email" value="<?= $user['email'] ?>" 
                                           class="w-full px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-gray-500"
                                           disabled>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 116 0v2h2V7a5 5 0 00-5-5z"/>
                                        </svg>
                                    </div>
                                </div>
                                <p class="mt-1 text-sm text-gray-500">Email tidak dapat diubah untuk alasan keamanan</p>
                            </div>

                            <div>
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Password Card -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200">
                <div class="p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Keamanan</h2>
                    <form action="<?= base_url('profile/change-password') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="space-y-6">
                            <!-- Current Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
                                <div class="mt-1">
                                    <input type="password" name="current_password" 
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           required>
                                </div>
                                <?php if (session('validation') && session('validation')->hasError('current_password')) : ?>
                                    <p class="mt-1 text-sm text-red-600"><?= session('validation')->getError('current_password') ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- New Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Password Baru</label>
                                <div class="mt-1">
                                    <input type="password" name="new_password" 
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           required>
                                </div>
                                <?php if (session('validation') && session('validation')->hasError('new_password')) : ?>
                                    <p class="mt-1 text-sm text-red-600"><?= session('validation')->getError('new_password') ?></p>
                                <?php endif; ?>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                                <div class="mt-1">
                                    <input type="password" name="confirm_password" 
                                           class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                           required>
                                </div>
                                <?php if (session('validation') && session('validation')->hasError('confirm_password')) : ?>
                                    <p class="mt-1 text-sm text-red-600"><?= session('validation')->getError('confirm_password') ?></p>
                                <?php endif; ?>
                            </div>

                            <div>
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Ubah Password
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 