<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600">Ringkasan keuangan Anda</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-600">Saldo</h3>
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($balance, 0, ',', '.') ?></p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-600">Pemasukan Bulan Ini</h3>
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
            </svg>
        </div>
        <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($monthlyIncome, 0, ',', '.') ?></p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-gray-600">Pengeluaran Bulan Ini</h3>
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
            </svg>
        </div>
        <p class="text-2xl font-bold text-gray-800">Rp <?= number_format($monthlyExpense, 0, ',', '.') ?></p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Transaksi 7 Hari Terakhir</h3>
        <canvas id="weeklyChart"></canvas>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Kategori Pengeluaran</h3>
        <canvas id="categoryChart"></canvas>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold text-gray-800">Transaksi Terakhir</h3>
    </div>
    <div class="p-6">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-600">
                    <th class="pb-4">Tanggal</th>
                    <th class="pb-4">Kategori</th>
                    <th class="pb-4">Keterangan</th>
                    <th class="pb-4 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentTransactions as $transaction): ?>
                <tr class="border-t">
                    <td class="py-4"><?= date('d/m/Y', strtotime($transaction['transaction_date'])) ?></td>
                    <td class="py-4"><?= $transaction['category_name'] ?></td>
                    <td class="py-4"><?= $transaction['description'] ?></td>
                    <td class="py-4 text-right <?= $transaction['type'] == 'income' ? 'text-green-600' : 'text-red-600' ?>">
                        Rp <?= number_format($transaction['amount'], 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Weekly Chart
const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
new Chart(weeklyCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode($weeklyChartLabels) ?>,
        datasets: [{
            label: 'Pemasukan',
            data: <?= json_encode($weeklyIncomeData) ?>,
            borderColor: '#10B981',
            tension: 0.1
        }, {
            label: 'Pengeluaran',
            data: <?= json_encode($weeklyExpenseData) ?>,
            borderColor: '#EF4444',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        interaction: {
            intersect: false,
        }
    }
});

// Category Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($categoryLabels) ?>,
        datasets: [{
            data: <?= json_encode($categoryData) ?>,
            backgroundColor: [
                '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                '#EC4899', '#6366F1', '#14B8A6', '#F97316', '#06B6D4'
            ]
        }]
    },
    options: {
        responsive: true
    }
});
</script>
<?= $this->endSection() ?> 