<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\CollegeBalance;
use App\Models\CollegeBalanceLog;
use App\Models\CollegeImprovements;
use App\Models\CollegeImprovementsLogs;
use App\Models\StoreProducts;
use App\Models\StorePurchaseLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class CollegeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $colleges = College::with('balance', 'director')->get();
        $teams_points = Http::acceptJson()->get('https://xn----7sbajhi4aqkhrn0e6d.xn--p1ai/admin_scripts/clubs_votes.php')->json();

        foreach ($teams_points as &$value) {
            $value = $value * 0.1;
        }

        return view('pages.colleges.index', compact('colleges', 'teams_points'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.colleges.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(College::getStoreRules());
        $college = College::query()->where('name', $validated['name'])->firstOr([
            'name',
        ], function () use ($validated) {
            $user_password = fake()->numerify('######');
            $new_user = User::query()->create([
                'name' => $validated['director_name'],
                'login' => fake()->unique()->lexify(),
                'password' => Hash::make($user_password),
                'open_password' => $user_password,
            ]);
            $new_college = College::query()->create([
                'name' => $validated['name'],
                'team_id' => $validated['team_id'],
                'director_id' => $new_user->id,
            ]);

            CollegeBalance::query()->create([
                'balance' => 0,
                'college_id' => $new_college->id,
            ]);
        });

        if (isset($college->wasRecentlyCreated) && !$college->wasRecentlyCreated) {
            throw ValidationException::withMessages([
                'Колледж с таким названием уже существует.'
            ]);
        } else {
            alert('Колледж создан.');
            return redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(College $college)
    {
        $college_director_name = $college->director['name'];
        $college_balance = $college->balance['balance'];
        $college_improvements_list = CollegeImprovements::all();
        $college_improvements_id = CollegeImprovementsLogs::query()->where('college_id', $college->id)->where('active', true)->pluck('improvement_id', 'id')->toArray();
        $store_products = StoreProducts::all();

        $today_date = Carbon::today()->format('Y-m-d') . ' 00:00:00';
        $tomorrow_date = Carbon::tomorrow()->format('Y-m-d') . ' 00:00:00';
        $college_purchase_id = StorePurchaseLog::query()->where('college_id', $college->id)->where('created_at', '>=', $today_date)->where('created_at', '<=', $tomorrow_date)->pluck('product_id')->toArray();

        $college_balance_log = CollegeBalanceLog::query()->where('college_id', $college->id)->get()->toArray();

        $team_points = Http::acceptJson()->get('https://xn----7sbajhi4aqkhrn0e6d.xn--p1ai/admin_scripts/club_votes.php', ['CLUB_ID' => $college['team_id']])->json();
        $team_points = $team_points * 0.1;

        return view('pages.colleges.show', compact(
            'college',
            'college_director_name',
            'college_balance',
            'store_products',
            'college_purchase_id',
            'college_improvements_list',
            'college_improvements_id',
            'team_points',
            'college_balance_log',
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(College $college)
    {
        return view('pages.colleges.edit', compact('college'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, College $college)
    {
        $validated = $request->validate(College::getUpdateRules());

        $college->update([
            'name' => $validated['name'],
            'team_id' => $validated['team_id'],
        ]);
        User::query()->find($college->director_id)->update(['name' => $validated['director_name']]);

        return redirect()->route('colleges.show', ['college' => $college->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(College $college)
    {
        User::query()->find($college['director_id'])->delete();

        return redirect()->route('colleges.index');
    }
}
