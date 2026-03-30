<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;

class TransactionController extends BaseController
{
    protected $transactionModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        
        // Filter parameters
        $type = $this->request->getGet('type');
        $categoryId = $this->request->getGet('category');
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');

        // Get transactions with pagination
        $builder = $this->transactionModel->builder();
        $builder->select('transactions.*, categories.name as category_name')
                ->join('categories', 'categories.id = transactions.category_id')
                ->where('transactions.user_id', $userId);

        // Apply filters
        if ($type) {
            $builder->where('transactions.type', $type);
        }
        if ($categoryId) {
            $builder->where('transactions.category_id', $categoryId);
        }
        if ($startDate) {
            $builder->where('transactions.transaction_date >=', $startDate);
        }
        if ($endDate) {
            $builder->where('transactions.transaction_date <=', $endDate);
        }

        $builder->orderBy('transactions.transaction_date', 'DESC');
        
        $transactions = $builder->get()->getResultArray();

        // Get categories for filter and form
        $categories = $this->categoryModel->where('user_id', $userId)->findAll();

        return view('transactions/index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'type' => $type,
            'selectedCategory' => $categoryId,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function create()
    {
        $data = $this->request->getPost();
        $data['user_id'] = session()->get('user_id');
        
        // Pastikan tanggal diisi
        if (empty($data['transaction_date'])) {
            $data['transaction_date'] = date('Y-m-d');
        }

        if ($this->transactionModel->insert($data)) {
            session()->setFlashdata('success', 'Transaksi berhasil ditambahkan');
            return redirect()->to('transactions');
        }

        session()->setFlashdata('error', 'Gagal menambahkan transaksi');
        return redirect()->back()->withInput();
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID tidak valid']);
        }

        $data = $this->request->getPost();
        $userId = session()->get('user_id');

        // Verify ownership
        $transaction = $this->transactionModel->where('id', $id)
                                            ->where('user_id', $userId)
                                            ->first();

        if (!$transaction) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
        }

        // Update data
        $updateData = [
            'type' => $data['type'],
            'category_id' => $data['category_id'],
            'amount' => $data['amount'],
            'transaction_date' => $data['transaction_date'],
            'description' => $data['description']
        ];

        if ($this->transactionModel->update($id, $updateData)) {
            session()->setFlashdata('success', 'Transaksi berhasil diperbarui');
            return redirect()->to('transactions');
        }

        session()->setFlashdata('error', 'Gagal memperbarui transaksi');
        return redirect()->back();
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID tidak valid']);
        }

        $userId = session()->get('user_id');

        // Verify ownership
        $transaction = $this->transactionModel->where('id', $id)
                                            ->where('user_id', $userId)
                                            ->first();

        if (!$transaction) {
            return $this->response->setJSON(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
        }

        if ($this->transactionModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Transaksi berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus transaksi']);
    }
} 