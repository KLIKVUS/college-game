<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\CollegeBalance;
use App\Models\CollegeImprovements;
use App\Models\CollegeImprovementsLogs;
use Illuminate\Http\Request;

class CollegeImprovementsLogsController extends Controller
{
    public function store(Request $request, College $college)
    {
        $request['college_id'] = $college->id;

        $validated = $request->validate(CollegeImprovementsLogs::getStoreRules());
        $purchased_improvements = CollegeImprovements::query()->find($validated['improvement_id']);

        if (!$purchased_improvements->exists) {
            return redirect()->route('colleges.show', ['college' => $college->id]);
        }

        $college_balance = CollegeBalance::query()->where('college_id', '=', $college->id)->first();

        if ($college_balance->balance < $purchased_improvements->cost) {
            alert('Недостаточно ремонтных чипов.', 'warning');
            return redirect()->route('colleges.show', ['college' => $college->id]);
        }

        $college_balance->decrement('balance', $purchased_improvements->cost);

        CollegeImprovementsLogs::query()->create($validated);

        alert('Здание куплено успешно.');
        return redirect()->route('colleges.show', ['college' => $college->id]);
    }

    public function disable_college_improvement(College $college, CollegeImprovementsLogs $college_improvement)
    {
        dd($college_improvement->toArray());

        $college_improvement->update(['active' => false]);
        // dd(CollegeImprovementsLogs::query()->find(1)->toArray());

        return redirect()->route('colleges.show', ['college' => $college->id]);
    }
}
