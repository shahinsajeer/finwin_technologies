<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'expense_type_id',
        'amount',
        'description',
        'status',
        'admin_reason',
    ];

    // ✅ RELATION: Expense belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ RELATION: Expense belongs to ExpenseType
    public function expenseType()
    {
        return $this->belongsTo(ExpenseType::class, 'expense_type_id');
    }
}
