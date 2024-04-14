<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CollegeImprovementsLogs extends Pivot
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'improvement_id',
        'college_id',
    ];

    public static function getStoreRules()
    {
        return [
            'improvement_id' => ['required', 'integer'],
            'college_id' => ['required', 'integer'],
        ];
    }
}
