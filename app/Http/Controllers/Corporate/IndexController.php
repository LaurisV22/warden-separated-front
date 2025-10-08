<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class IndexController extends Controller
{
    public function index(Request $request): Response
    {
        $corporates = QueryBuilder::for(Corporate::class)
            ->defaultSort('name', '-created_at')
            ->allowedSorts('name', 'customer_id', 'legal_name', 'registration_number', 'tax_id', 'email', 'phone', 'industry', 'country_of_incorporation')
            ->select(['id', 'customer_id', 'name', 'legal_name', 'registration_number', 'tax_id', 'email', 'phone', 'industry', 'country_of_incorporation'])
            ->get();

        return Inertia::render('Corporates/Index', [
            'corporates' => $corporates,
        ]);
    }
}
