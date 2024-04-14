<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\CollegeBalance;
use App\Models\StoreProducts;
use App\Models\StorePurchaseLog;
use Illuminate\Http\Request;

class StorePurchaseLogController extends Controller
{
    public function store(Request $request, College $college)
    {
        $request['college_id'] = $college->id;

        $validated = $request->validate(StorePurchaseLog::getStoreRules());
        $purchased_product = StoreProducts::query()->find($validated['product_id']);

        if (!$purchased_product->exists) {
            return redirect()->route('colleges.show', ['college' => $college->id]);
        }

        $college_balance = CollegeBalance::query()->where('college_id', '=', $college->id)->first();

        if ($college_balance->balance < $purchased_product->cost) {
            alert('Недостаточно средств на балансе.', 'warning');
            return redirect()->route('colleges.show', ['college' => $college->id]);
        }

        $college_balance->decrement('balance', $purchased_product->cost);
        
        StorePurchaseLog::query()->create($validated);

        alert('Покупка произведена успешно.');
        return redirect()->route('colleges.show', ['college' => $college->id]);
    }
}
