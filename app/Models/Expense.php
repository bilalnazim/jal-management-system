<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Expense extends Model
{
    use HasFactory;
    protected $table ='expense';
    protected $guarded=[];
    
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
    
    // App/Models/Expense.php
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id'); 
        // assume column name category_id hai
    }

}
