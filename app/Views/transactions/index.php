<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Transaksi</h1>
        <p class="text-gray-600">Kelola transaksi keuangan Anda</p>
    </div>
    <button onclick="openModal()" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-300">
        Tambah Transaksi
    </button>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <form action="/transactions" method="get" class="flex gap-4">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
            <select name="type" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                <option value="">Semua</option>
                <option value="income" <?= $type === 'income' ? 'selected' : '' ?>>Pemasukan</option>
                <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>Pengeluaran</option>
            </select>
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
            <select name="category" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
                <option value="">Semua</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $selectedCategory == $category['id'] ? 'selected' : '' ?>>
                        <?= $category['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="<?= $startDate ?>" 
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </div>
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?= $endDate ?>"
                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200">
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                Filter
            </button>
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-lg shadow">
    <table class="w-full">
        <thead>
            <tr class="text-left text-gray-600 border-b">
                <th class="p-4">Tanggal</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Keterangan</th>
                <th class="p-4 text-right">Jumlah</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data transaksi</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4"><?= date('d/m/Y', strtotime($transaction['transaction_date'])) ?></td>
                    <td class="p-4"><?= $transaction['category_name'] ?></td>
                    <td class="p-4"><?= $transaction['description'] ?></td>
                    <td class="p-4 text-right <?= $transaction['type'] == 'income' ? 'text-green-600' : 'text-red-600' ?>">
                        Rp <?= number_format($transaction['amount'], 0, ',', '.') ?>
                    </td>
                    <td class="p-4 text-center">
                        <button onclick='editTransaction(<?= json_encode($transaction) ?>)' 
                                class="text-blue-500 hover:text-blue-700 mr-2">Edit</button>
                        <button onclick="deleteTransaction(<?= $transaction['id'] ?>)" 
                                class="text-red-500 hover:text-red-700">Hapus</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Transaksi (untuk tambah dan edit) -->
<div id="modalTransaksi" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 id="modalTitle" class="text-lg font-medium leading-6 text-gray-900 mb-4">Tambah Transaksi</h3>
            
            <form id="formTransaksi" method="POST" action="<?= base_url('transactions') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id" id="transactionId">
                
                <!-- Tipe Transaksi -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                    <select name="type" id="tipeTransaksi" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                        <option value="">Pilih Tipe</option>
                        <option value="income">Pemasukan</option>
                        <option value="expense">Pengeluaran</option>
                    </select>
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" id="kategoriTransaksi" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                        <option value="">Pilih Kategori</option>
                    </select>
                </div>

                <!-- Jumlah -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah</label>
                    <input type="number" name="amount" id="amount" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                </div>

                <!-- Tanggal -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="transaction_date" id="transaction_date" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                </div>

                <!-- Keterangan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="description" id="description" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500" rows="3"></textarea>
                </div>

                <!-- Tombol -->
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script untuk handle modal dan kategori -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data kategori dari database
    const categories = <?= json_encode($categories) ?>;
    
    // Element select
    const tipeSelect = document.getElementById('tipeTransaksi');
    const kategoriSelect = document.getElementById('kategoriTransaksi');
    
    // Update kategori berdasarkan tipe yang dipilih
    tipeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        updateKategoriOptions(selectedType);
    });

    // Fungsi untuk update opsi kategori
    function updateKategoriOptions(selectedType, selectedCategoryId = null) {
        kategoriSelect.innerHTML = '<option value="">Pilih Kategori</option>';
        
        if (selectedType) {
            const filteredCategories = categories.filter(cat => cat.type === selectedType);
            filteredCategories.forEach(category => {
                const option = document.createElement('option');
                option.value = category.id;
                option.textContent = category.name;
                if (selectedCategoryId && category.id == selectedCategoryId) {
                    option.selected = true;
                }
                kategoriSelect.appendChild(option);
            });
        }
    }

    // Fungsi untuk membuka modal tambah
    window.openModal = function() {
        document.getElementById('modalTitle').textContent = 'Tambah Transaksi';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('formTransaksi').reset();
        document.getElementById('transactionId').value = '';
        document.getElementById('modalTransaksi').classList.remove('hidden');
    }

    // Fungsi untuk membuka modal edit
    window.editTransaction = function(transaction) {
        document.getElementById('modalTitle').textContent = 'Edit Transaksi';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('transactionId').value = transaction.id;
        document.getElementById('tipeTransaksi').value = transaction.type;
        updateKategoriOptions(transaction.type, transaction.category_id);
        document.getElementById('amount').value = transaction.amount;
        document.getElementById('transaction_date').value = transaction.transaction_date;
        document.getElementById('description').value = transaction.description;
        
        document.getElementById('modalTransaksi').classList.remove('hidden');
        document.getElementById('formTransaksi').action = `<?= base_url('transactions') ?>/${transaction.id}`;
    }

    // Fungsi untuk menutup modal
    window.closeModal = function() {
        document.getElementById('modalTransaksi').classList.add('hidden');
        document.getElementById('formTransaksi').reset();
        document.getElementById('formTransaksi').action = '<?= base_url('transactions') ?>';
    }

    // Fungsi untuk hapus transaksi
    window.deleteTransaction = function(id) {
        if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
            fetch(`<?= base_url('transactions') ?>/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('input[name="csrf_test_name"]').value
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Transaksi berhasil dihapus');
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal menghapus transaksi');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus transaksi');
            });
        }
    }
});
</script>
<?= $this->endSection() ?> 