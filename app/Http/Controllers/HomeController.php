<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function index()
    {
        $colleges = College::with('balance')->where('boss', 0)->get();
        $teams_points = Http::acceptJson()->get('https://xn----7sbajhi4aqkhrn0e6d.xn--p1ai/admin_scripts/clubs_votes.php')->json();

        foreach ($colleges as &$college) {
            $college['points'] = array_key_exists($college['team_id'], $teams_points) ? intval($teams_points[$college['team_id']]) : 0;
        }

        $college_boss = College::with('balance')->where('boss', 1)->first();
        if ($college_boss) {
            $college_boss['points'] = array_key_exists($college_boss['team_id'], $teams_points) ? intval($teams_points[$college_boss['team_id']]) : 0;
            $college_boss['points_with_bonus'] = $college_boss->points + $college_boss->points * $college_boss->improvementsBonus;
        }

        $colleges_points_rating = collect($colleges->toArray())->sortByDesc('points');
        $colleges_points_with_bonus_rating = collect($colleges)->sortByDesc(function ($college) {
            $college['points'] = $college['points'] + $college['points'] * $college->improvementsBonus;
            return $college['points'];
        });

        $users = User::query()->where('open_password', '!=', NULL)->get()->toArray();

        return view('pages.home.index', compact('college_boss', 'colleges_points_rating', 'colleges_points_with_bonus_rating', 'users'));
    }
}
