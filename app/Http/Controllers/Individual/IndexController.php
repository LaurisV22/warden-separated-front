<?php

namespace App\Http\Controllers\Individual;

use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class IndexController extends Controller
{
    public function index(Request $request): Response
    {
        $individuals = QueryBuilder::for(Individual::class)
            ->defaultSort('name', '-created_at')
            ->allowedSorts('name', 'customer_id', 'username', 'email', 'phone')
            ->select(['id', 'customer_id', 'name', 'middle_name', 'surname', 'username', 'email', 'phone'])
            ->get();

        return Inertia::render('Individuals/Index', [
            'individuals' => $individuals,
        ]);
    }
}
