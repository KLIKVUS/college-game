<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class College extends Model
{
    use HasFactory;

    protected $attributes = [
        'active' => true,
        'boss' => false,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'active',
        'name',
        'director_id',
        'boss',
        'team_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
        'boss' => 'boolean',
    ];

    public function balance(): HasOne
    {
        return $this->hasOne(CollegeBalance::class);
    }

    public function director(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'director_id');
    }

    public function improvements(): BelongsToMany
    {
        return $this->belongsToMany(CollegeImprovements::class, 'college_improvements_log', 'college_id', 'improvement_id');
    }
    public function improvementsBonus(): Attribute
    {
        $improvements = $this->improvements()->get();

        return Attribute::make(
            get: fn () => $improvements->sum('points_bonus'),
        );
    }

    public static function getStoreRules()
    {
        return [
            'active' => ['nullable', 'boolean'],
            'name' => ['required', 'string'],
            'team_id' => ['required', 'integer'],
            'director_name' => ['required', 'string'],
        ];
    }

    public static function getUpdateRules()
    {
        return [
            'active' => ['nullable', 'boolean'],
            'name' => ['required', 'string'],
            'team_id' => ['required', 'integer'],
            'director_name' => ['required', 'string'],
        ];
    }
}
