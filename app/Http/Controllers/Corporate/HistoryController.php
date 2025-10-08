<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class HistoryController extends Controller
{
    public function index(Request $request, Corporate $corporate): Response
    {
        $histories = QueryBuilder::for($corporate->histories())
            ->defaultSort('-date', '-id')
            ->allowedSorts('date')
            ->select(['id', 'date', 'description', 'risk_level_from', 'risk_level_to', 'causer_type', 'causer_id']);

        return Inertia::render('Corporates/History/Index', [
            'corporate' => $corporate,
            'histories' => $histories->get(),
        ]);
    }
}