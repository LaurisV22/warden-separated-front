<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerStatusController extends Controller
{
    public function index(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/CustomerStatus/Index', [
            'corporate' => $corporate,
        ]);
    }
}
