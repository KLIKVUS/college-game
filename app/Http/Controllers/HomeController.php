<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $colleges = College::with('balance')->get();
        $teams_points = Http::acceptJson()->get('https://xn----7sbajhi4aqkhrn0e6d.xn--p1ai/admin_scripts/clubs_votes.php')->json();

        foreach ($colleges as &$college) {
            $college['points'] = array_key_exists($college['team_id'], $teams_points) ? intval($teams_points[$college['team_id']]) : 0;
        }

        $colleges_points_rating = collect($colleges->toArray())->sortByDesc('points');
        $colleges_points_with_bonus_rating = collect($colleges)->sortByDesc(function ($college) {
            $college['points'] = $college['points'] + $college['points'] * $college->improvementsBonus;
            return $college['points'];
        });

        $users = User::query()->where('open_password', '!=', NULL)->get()->toArray();

        return view('pages.home.index', compact('colleges_points_rating', 'colleges_points_with_bonus_rating', 'users'));
    }
}
