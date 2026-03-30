<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        // Get balance
        $balance = $this->transactionModel->getBalance($userId);
        
        // Get monthly stats
        $monthlyIncome = $this->transactionModel->getMonthlyIncome($userId);
        $monthlyExpense = $this->transactionModel->getMonthlyExpense($userId);

        // Get weekly chart data
        $weeklyData = $this->transactionModel->getWeeklyData($userId);
        
        // Get category chart data
        $categoryData = $this->transactionModel->getCategoryData($userId);

        // Get recent transactions
        $recentTransactions = $this->transactionModel->getRecentTransactions($userId);

        return view('dashboard/index', [
            'balance' => $balance,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'weeklyChartLabels' => $weeklyData['labels'],
            'weeklyIncomeData' => $weeklyData['income'],
            'weeklyExpenseData' => $weeklyData['expense'],
            'categoryLabels' => $categoryData['labels'],
            'categoryData' => $categoryData['data'],
            'recentTransactions' => $recentTransactions
        ]);
    }
} 