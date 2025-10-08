<?php

namespace App\Http\Controllers\Individual;

use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class SessionController extends Controller
{
    public function index(Request $request, Individual $individual): Response
    {
        $sessions = QueryBuilder::for($individual->sessions())
            ->defaultSort('-date', '-id')
            ->allowedSorts('date', 'ip_address', 'location', 'user_agent')
            ->select(['id', 'date', 'ip_address', 'location', 'user_agent']);

        return Inertia::render('Individuals/Sessions/Index', [
            'individual' => $individual,
            'sessions' => $sessions->get(),
        ]);
    }
}
