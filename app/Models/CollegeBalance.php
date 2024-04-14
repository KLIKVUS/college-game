<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollegeBalance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'balance',
        'college_id',
    ];

    public static function getStoreRules()
    {
        return [
            'balance' => ['required', 'integer'],
            'college_id' => ['required', 'integer'],
        ];
    }
}
