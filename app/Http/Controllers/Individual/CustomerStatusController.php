<?php

namespace App\Http\Controllers\Individual;

use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerStatusController extends Controller
{
    public function index(Request $request, Individual $individual): Response
    {
        return Inertia::render('Individuals/CustomerStatus/Index', [
            'individual' => $individual,
        ]);
    }
}
