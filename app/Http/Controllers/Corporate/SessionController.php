<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class SessionController extends Controller
{
    public function index(Request $request, Corporate $corporate): Response
    {
        $sessions = QueryBuilder::for($corporate->sessions())
            ->defaultSort('-date', '-id')
            ->allowedSorts('date', 'ip_address', 'location', 'user_agent')
            ->select(['id', 'date', 'ip_address', 'location', 'user_agent']);

        return Inertia::render('Corporates/Sessions/Index', [
            'corporate' => $corporate,
            'sessions' => $sessions->get(),
        ]);
    }
}