<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Keuangan</h1>
        <p class="text-gray-600">Ringkasan dan analisis keuangan Anda</p>
    </div>

    <!-- Filter Period -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form action="<?= base_url('reports') ?>" method="get" class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                <select name="period" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                    <option value="this_month" <?= $period == 'this_month' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="last_month" <?= $period == 'last_month' ? 'selected' : '' ?>>Bulan Lalu</option>
                    <option value="this_year" <?= $period == 'this_year' ? 'selected' : '' ?>>Tahun Ini</option>
                    <option value="custom" <?= $period == 'custom' ? 'selected' : '' ?>>Kustom</option>
                </select>
            </div>
            <div class="flex-1 custom-date <?= $period != 'custom' ? 'hidden' : '' ?>">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="<?= $startDate ?>" 
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
            </div>
            <div class="flex-1 custom-date <?= $period != 'custom' ? 'hidden' : '' ?>">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= $endDate ?>"
                       class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                    Tampilkan
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Pemasukan -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Total Pemasukan</h3>
            <p class="text-2xl font-bold text-green-600">
                Rp <?= number_format($totalIncome, 0, ',', '.') ?>
            </p>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Total Pengeluaran</h3>
            <p class="text-2xl font-bold text-red-600">
                Rp <?= number_format($totalExpense, 0, ',', '.') ?>
            </p>
        </div>

        <!-- Saldo -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-sm font-medium text-gray-500 mb-1">Saldo</h3>
            <p class="text-2xl font-bold text-blue-600">
                Rp <?= number_format($totalIncome - $totalExpense, 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Income vs Expense Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Grafik Pemasukan & Pengeluaran</h3>
            <canvas id="incomeExpenseChart"></canvas>
        </div>

        <!-- Category Expense Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Pengeluaran per Kategori</h3>
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle period selection
    const periodSelect = document.querySelector('select[name="period"]');
    const customDateInputs = document.querySelectorAll('.custom-date');
    
    periodSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customDateInputs.forEach(input => input.classList.remove('hidden'));
        } else {
            customDateInputs.forEach(input => input.classList.add('hidden'));
        }
    });

    // Income vs Expense Chart
    const incomeExpenseChart = new Chart(document.getElementById('incomeExpenseChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartData['labels']) ?>,
            datasets: [{
                label: 'Pemasukan',
                data: <?= json_encode($chartData['income']) ?>,
                backgroundColor: 'rgba(34, 197, 94, 0.5)',
                borderColor: 'rgb(34, 197, 94)',
                borderWidth: 1
            }, {
                label: 'Pengeluaran',
                data: <?= json_encode($chartData['expense']) ?>,
                backgroundColor: 'rgba(239, 68, 68, 0.5)',
                borderColor: 'rgb(239, 68, 68)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Category Chart
    const categoryChart = new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($categoryData['labels']) ?>,
            datasets: [{
                data: <?= json_encode($categoryData['data']) ?>,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.5)',
                    'rgba(16, 185, 129, 0.5)',
                    'rgba(245, 158, 11, 0.5)',
                    'rgba(239, 68, 68, 0.5)',
                    'rgba(167, 139, 250, 0.5)',
                ]
            }]
        },
        options: {
            responsive: true
        }
    });
});
</script>
<?= $this->endSection() ?> 