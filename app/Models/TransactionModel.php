<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'category_id', 'type', 'amount', 'transaction_date', 'description'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Tambahkan ini untuk memastikan date format benar
    protected $dateFormat = 'datetime';
    protected $validationRules = [
        'user_id' => 'required',
        'category_id' => 'required',
        'type' => 'required|in_list[income,expense]',
        'amount' => 'required|numeric',
        'transaction_date' => 'required|valid_date'
    ];

    public function getBalance($userId)
    {
        $income = $this->selectSum('amount')
                      ->where('user_id', $userId)
                      ->where('type', 'income')
                      ->get()
                      ->getRow()
                      ->amount ?? 0;

        $expense = $this->selectSum('amount')
                       ->where('user_id', $userId)
                       ->where('type', 'expense')
                       ->get()
                       ->getRow()
                       ->amount ?? 0;

        return $income - $expense;
    }

    public function getMonthlyIncome($userId)
    {
        return $this->selectSum('amount')
                   ->where('user_id', $userId)
                   ->where('type', 'income')
                   ->where('MONTH(transaction_date)', date('m'))
                   ->where('YEAR(transaction_date)', date('Y'))
                   ->get()
                   ->getRow()
                   ->amount ?? 0;
    }

    public function getMonthlyExpense($userId)
    {
        return $this->selectSum('amount')
                   ->where('user_id', $userId)
                   ->where('type', 'expense')
                   ->where('MONTH(transaction_date)', date('m'))
                   ->where('YEAR(transaction_date)', date('Y'))
                   ->get()
                   ->getRow()
                   ->amount ?? 0;
    }

    public function getWeeklyData($userId)
    {
        $dates = [];
        $incomeData = [];
        $expenseData = [];

        // Generate last 7 days dates
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dates[] = date('d/m', strtotime($date));

            // Get income
            $income = $this->selectSum('amount')
                         ->where('user_id', $userId)
                         ->where('type', 'income')
                         ->where('DATE(transaction_date)', $date)
                         ->get()
                         ->getRow()
                         ->amount ?? 0;
            $incomeData[] = $income;

            // Get expense
            $expense = $this->selectSum('amount')
                          ->where('user_id', $userId)
                          ->where('type', 'expense')
                          ->where('DATE(transaction_date)', $date)
                          ->get()
                          ->getRow()
                          ->amount ?? 0;
            $expenseData[] = $expense;
        }

        return [
            'labels' => $dates,
            'income' => $incomeData,
            'expense' => $expenseData
        ];
    }

    public function getCategoryData($userId)
    {
        $builder = $this->db->table('transactions t');
        $builder->select('c.name, SUM(t.amount) as total')
                ->join('categories c', 'c.id = t.category_id')
                ->where('t.user_id', $userId)
                ->where('t.type', 'expense')
                ->where('MONTH(t.transaction_date)', date('m'))
                ->groupBy('c.id');
        
        $query = $builder->get();
        $results = $query->getResultArray();

        $labels = [];
        $data = [];

        foreach ($results as $row) {
            $labels[] = $row['name'];
            $data[] = $row['total'];
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    public function getRecentTransactions($userId, $limit = 5)
    {
        $builder = $this->db->table('transactions t');
        return $builder->select('t.*, c.name as category_name')
                      ->join('categories c', 'c.id = t.category_id')
                      ->where('t.user_id', $userId)
                      ->orderBy('t.transaction_date', 'DESC')
                      ->limit($limit)
                      ->get()
                      ->getResultArray();
    }
} 