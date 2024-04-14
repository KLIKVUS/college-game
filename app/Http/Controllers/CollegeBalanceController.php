<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\CollegeBalance;
use App\Models\CollegeBalanceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollegeBalanceController extends Controller
{
    public function update(Request $request, College $college)
    {
        $college_id = $college->id;

        $request['user_id'] = Auth::user()->id;
        $request['college_id'] = $college_id;

        $validated = $request->validate(CollegeBalanceLog::getStoreRules());

        $college_balance = CollegeBalance::query()->where('college_id', '=', $college_id);
        switch ($validated['operation_type']) {
            case 0:
                $college_balance->increment('balance', $validated['sum']);
                break;

            case 1:
                $college_balance->decrement('balance', $validated['sum']);
                break;
        }

        CollegeBalanceLog::query()->create($validated);

        return redirect()->route('colleges.show', ['college' => $college_id]);
    }
}
