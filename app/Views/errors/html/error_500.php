<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - DompetPintar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 font-['Plus_Jakarta_Sans']">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8 text-center">
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Oops! Terjadi Kesalahan</h2>
                <p class="text-gray-600"><?= $message ?? 'Terjadi kesalahan yang tidak diharapkan.' ?></p>
            </div>

            <div class="space-y-4">
                <p class="text-gray-500">
                    Silakan coba beberapa saat lagi atau hubungi administrator jika masalah berlanjut.
                </p>
                
                <div class="flex justify-center space-x-4">
                    <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700">
                        Kembali ke Beranda
                    </a>
                    <button onclick="window.history.back()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                        Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 