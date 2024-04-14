<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CollegeBalanceLog extends Pivot
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sum',
        'reason',
        'operation_type',
        'college_id',
        'user_id',
    ];

    public static function getStoreRules()
    {
        return [
            'sum' => ['required', 'integer'],
            'reason' => ['required', 'string'],
            'operation_type' => ['required', 'integer'],
            'college_id' => ['required', 'integer'],
            'user_id' => ['required', 'integer'],
        ];
    }
}
