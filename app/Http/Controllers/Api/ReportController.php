<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class ReportController extends Controller
{
    /**
     * สรุปรายรับ - รายจ่ายทั้งหมด (เฉพาะ user)
     */
    public function summary(Request $request)
    {
        $userId = $request->user()->id;

        $income = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        return response()->json([
            'total_income' => $income,
            'total_expense' => $expense,
            'balance' => $income - $expense
        ]);
    }

    /**
     * รายงานรายวัน
     */
    public function daily(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $userId = $request->user()->id;

        $transactions = Transaction::where('user_id', $userId)
            ->whereDate('date', $request->date)
            ->get();

        return response()->json([
            'date' => $request->date,
            'income' => $transactions->where('type', 'income')->sum('amount'),
            'expense' => $transactions->where('type', 'expense')->sum('amount'),
            'transactions' => $transactions
        ]);
    }

    /**
     * รายงานรายเดือน
     */
    public function monthly(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
            'month' => 'required|integer|min:1|max:12'
        ]);

        $userId = $request->user()->id;

        $query = Transaction::where('user_id', $userId)
            ->whereYear('date', $request->year)
            ->whereMonth('date', $request->month);

        $income = (clone $query)->where('type', 'income')->sum('amount');
        $expense = (clone $query)->where('type', 'expense')->sum('amount');

        return response()->json([
            'year' => $request->year,
            'month' => $request->month,
            'total_income' => $income,
            'total_expense' => $expense,
            'balance' => $income - $expense
        ]);
    }

    /**
     * รายงานรายปี
     */
    public function yearly(Request $request)
    {
        $request->validate([
            'year' => 'required|integer'
        ]);

        $userId = $request->user()->id;

        $query = Transaction::where('user_id', $userId)
            ->whereYear('date', $request->year);

        return response()->json([
            'year' => $request->year,
            'income' => (clone $query)->where('type', 'income')->sum('amount'),
            'expense' => (clone $query)->where('type', 'expense')->sum('amount')
        ]);
    }

    /**
     * รายงานช่วงวันที่
     */
    public function range(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $userId = $request->user()->id;

        $query = Transaction::where('user_id', $userId)
            ->whereBetween('date', [$request->start_date, $request->end_date]);

        return response()->json([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_income' => (clone $query)->where('type', 'income')->sum('amount'),
            'total_expense' => (clone $query)->where('type', 'expense')->sum('amount')
        ]);
    }
}
