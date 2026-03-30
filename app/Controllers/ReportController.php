<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;
use CodeIgniter\Database\BaseConnection;

class ReportController extends BaseController
{
    protected $transactionModel;
    protected $categoryModel;
    protected $db;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->categoryModel = new CategoryModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $period = $this->request->getGet('period') ?? 'this_month';
        
        // Set date range based on period
        switch ($period) {
            case 'this_month':
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
                break;
            case 'last_month':
                $startDate = date('Y-m-01', strtotime('-1 month'));
                $endDate = date('Y-m-t', strtotime('-1 month'));
                break;
            case 'this_year':
                $startDate = date('Y-01-01');
                $endDate = date('Y-12-31');
                break;
            case 'custom':
                $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
                $endDate = $this->request->getGet('end_date') ?? date('Y-m-t');
                break;
            default:
                $startDate = date('Y-m-01');
                $endDate = date('Y-m-t');
        }

        // Get summary data using query builder
        $builder = $this->db->table('transactions');
        
        // Get total income
        $totalIncome = $builder->selectSum('amount')
            ->where('user_id', $userId)
            ->where('type', 'income')
            ->where('transaction_date >=', $startDate)
            ->where('transaction_date <=', $endDate)
            ->get()
            ->getRow()
            ->amount ?? 0;

        // Get total expense
        $totalExpense = $builder->selectSum('amount')
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->where('transaction_date >=', $startDate)
            ->where('transaction_date <=', $endDate)
            ->get()
            ->getRow()
            ->amount ?? 0;

        // Get chart data
        $chartData = $this->getChartData($userId, $startDate, $endDate);
        $categoryData = $this->getCategoryData($userId, $startDate, $endDate);

        return view('reports/index', [
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'chartData' => $chartData,
            'categoryData' => $categoryData
        ]);
    }

    private function getChartData($userId, $startDate, $endDate)
    {
        $dates = [];
        $incomeData = [];
        $expenseData = [];

        $period = new \DatePeriod(
            new \DateTime($startDate),
            new \DateInterval('P1D'),
            new \DateTime($endDate . '+1 day')
        );

        $builder = $this->db->table('transactions');

        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $dates[] = $date->format('d/m');

            // Get income for date
            $income = $builder->selectSum('amount')
                ->where('user_id', $userId)
                ->where('type', 'income')
                ->where('DATE(transaction_date)', $dateStr)
                ->get()
                ->getRow()
                ->amount ?? 0;
            $incomeData[] = (float)$income;

            // Get expense for date
            $expense = $builder->selectSum('amount')
                ->where('user_id', $userId)
                ->where('type', 'expense')
                ->where('DATE(transaction_date)', $dateStr)
                ->get()
                ->getRow()
                ->amount ?? 0;
            $expenseData[] = (float)$expense;
        }

        return [
            'labels' => $dates,
            'income' => $incomeData,
            'expense' => $expenseData
        ];
    }

    private function getCategoryData($userId, $startDate, $endDate)
    {
        $builder = $this->db->table('transactions t');
        $result = $builder->select('c.name, SUM(t.amount) as total')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.user_id', $userId)
            ->where('t.type', 'expense')
            ->where('t.transaction_date >=', $startDate)
            ->where('t.transaction_date <=', $endDate)
            ->groupBy('c.id, c.name')
            ->get()
            ->getResultArray();

        $labels = [];
        $data = [];

        foreach ($result as $row) {
            $labels[] = $row['name'];
            $data[] = (float)$row['total'];
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
} 