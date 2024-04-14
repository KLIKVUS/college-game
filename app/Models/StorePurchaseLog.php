<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StorePurchaseLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'college_id',
    ];

    public static function getStoreRules()
    {
        return [
            'product_id' => ['required', 'integer'],
            'college_id' => ['required', 'integer'],
        ];
    }
}
