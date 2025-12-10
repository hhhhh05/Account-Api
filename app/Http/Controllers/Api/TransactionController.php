<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    /**
     * ดึงรายการทั้งหมดของ user ที่ล็อกอินอยู่
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $transactions = Transaction::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->get();

        return response()->json($transactions);
    }

    /**
     * เพิ่มรายการใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'note' => 'nullable|string'
        ]);

        $transaction = Transaction::create([
            'user_id' => $request->user()->id,  // สำคัญ!
            'type' => $request->type,
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'note' => $request->note,
        ]);

        return response()->json($transaction, 201);
    }

    /**
     * ดึงข้อมูลทีละรายการ (เฉพาะของ user)
     */
    public function show(Request $request, string $id)
    {
        $transaction = Transaction::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($transaction);
    }

    /**
     * อัปเดตข้อมูล
     */
    public function update(Request $request, string $id)
    {
        $transaction = Transaction::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $request->validate([
            'type' => 'in:income,expense',
            'title' => 'string|max:255',
            'amount' => 'numeric|min:0',
            'date' => 'date',
            'note' => 'nullable|string'
        ]);

        $transaction->update($request->only(['type', 'title', 'amount', 'date', 'note']));

        return response()->json($transaction);
    }

    /**
     * ลบข้อมูล
     */
    public function destroy(Request $request, string $id)
    {
        $transaction = Transaction::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $transaction->delete();

        return response()->json(['message' => 'ลบข้อมูลสำเร็จ']);
    }
}
