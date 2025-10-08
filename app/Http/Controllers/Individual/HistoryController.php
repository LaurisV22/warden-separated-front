<?php

namespace App\Http\Controllers\Individual;

use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class HistoryController extends Controller
{
    public function index(Request $request, Individual $individual): Response
    {
        $histories = QueryBuilder::for($individual->histories())
            ->defaultSort('-date', '-id')
            ->allowedSorts('date')
            ->select(['id', 'date', 'description', 'risk_level_from', 'risk_level_to', 'causer_type', 'causer_id']);

        return Inertia::render('Individuals/History/Index', [
            'individual' => $individual,
            'histories' => $histories->get(),
        ]);
    }
}
