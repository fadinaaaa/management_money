<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DompetPintar - Kelola Keuangan dengan Mudah</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="font-['Plus_Jakarta_Sans']">
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="ph ph-wallet text-blue-600 text-2xl"></i>
                    <span class="ml-2 font-bold text-xl text-gray-800">DompetPintar</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="/login" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-lg hover:bg-gray-50 transition">Masuk</a>
                    <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="pt-28 pb-16 bg-gradient-to-br from-blue-50 via-white to-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Kelola Keuangan Pribadi dengan Lebih Cerdas
                    </h1>
                    <p class="text-lg text-gray-600 mb-8">
                        Catat, analisis, dan rencanakan keuanganmu dengan mudah. Raih kebebasan finansial dengan keputusan yang lebih baik.
                    </p>
                    <div>
                        <a href="/register" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                            Mulai Gratis
                            <i class="ph ph-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="lg:ml-auto">
                    <img src="https://img.freepik.com/free-vector/investment-data-concept-illustration_114360-5159.jpg" 
                         alt="Financial Management" 
                         class="w-full max-w-lg mx-auto">
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Nikmati berbagai fitur yang memudahkan pengelolaan keuangan harianmu</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 rounded-2xl bg-white border border-gray-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="ph ph-money text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pencatatan Mudah</h3>
                    <p class="text-gray-600">Catat pemasukan dan pengeluaran dengan cepat dan mudah</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="ph ph-chart-line-up text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Analisis Visual</h3>
                    <p class="text-gray-600">Lihat laporan keuangan dalam bentuk grafik yang informatif</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="ph ph-bell-ringing text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengingat Tagihan</h3>
                    <p class="text-gray-600">Dapatkan notifikasi untuk setiap tagihan yang harus dibayar</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="py-20 bg-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">10K+</div>
                    <div class="text-gray-600">Pengguna Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">1M+</div>
                    <div class="text-gray-600">Transaksi Tercatat</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">4.8/5</div>
                    <div class="text-gray-600">Rating Pengguna</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Apa Kata Pengguna</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Dengarkan pengalaman mereka menggunakan DompetPintar</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 rounded-2xl bg-white border border-gray-100">
                    <div class="flex items-center mb-4">
                        <img src="https://i.pravatar.cc/150?img=1" alt="User" class="w-12 h-12 rounded-full">
                        <div class="ml-4">
                            <div class="font-semibold text-gray-900">Sarah Doe</div>
                            <div class="text-gray-600 text-sm">Freelancer</div>
                        </div>
                    </div>
                    <p class="text-gray-600">"DompetPintar membantu saya mengatur keuangan dengan lebih baik. Sekarang saya bisa menabung lebih banyak!"</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100">
                    <div class="flex items-center mb-4">
                        <img src="https://i.pravatar.cc/150?img=2" alt="User" class="w-12 h-12 rounded-full">
                        <div class="ml-4">
                            <div class="font-semibold text-gray-900">John Smith</div>
                            <div class="text-gray-600 text-sm">Pengusaha</div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Aplikasi yang sangat membantu untuk tracking pengeluaran bisnis. Fitur-fiturnya lengkap!"</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100">
                    <div class="flex items-center mb-4">
                        <img src="https://i.pravatar.cc/150?img=3" alt="User" class="w-12 h-12 rounded-full">
                        <div class="ml-4">
                            <div class="font-semibold text-gray-900">Linda Chen</div>
                            <div class="text-gray-600 text-sm">Mahasiswa</div>
                        </div>
                    </div>
                    <p class="text-gray-600">"Interface-nya user-friendly dan mudah digunakan. Cocok untuk pemula seperti saya!"</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-20 bg-blue-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Mulai Kelola Keuanganmu Sekarang</h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">Bergabung dengan ribuan pengguna yang telah merasakan manfaat DompetPintar</p>
            <a href="/register" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-blue-600 bg-white hover:bg-blue-50 transition">
                Daftar Gratis
                <i class="ph ph-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-2">
                    <div class="flex items-center mb-4">
                        <i class="ph ph-wallet text-blue-500 text-2xl"></i>
                        <span class="ml-2 font-bold text-xl">DompetPintar</span>
                    </div>
                    <p class="text-gray-400 mb-4">Solusi pencatatan keuangan pribadi yang mudah dan informatif</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="ph ph-facebook-logo text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="ph ph-twitter-logo text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <i class="ph ph-instagram-logo text-xl"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h5 class="font-semibold mb-4">Produk</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Fitur</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Harga</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Tutorial</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-semibold mb-4">Perusahaan</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Kontak</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Karir</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2024 DompetPintar. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html> 