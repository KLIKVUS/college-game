<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CollegeImprovementsLogs extends Pivot
{
    protected $attributes = [
        'active' => true,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'active',
        'improvement_id',
        'college_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    public static function getStoreRules()
    {
        return [
            'improvement_id' => ['required', 'integer'],
            'college_id' => ['required', 'integer'],
        ];
    }
}
