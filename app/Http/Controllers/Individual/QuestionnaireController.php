<?php

namespace App\Http\Controllers\Individual;

use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionnaireController extends Controller
{
    public function index(Request $request, Individual $individual): Response
    {
        return Inertia::render('Individuals/Questionnaire/Index', [
            'individual' => $individual,
            'questionnaire' => $individual->questionnaire,
        ]);
    }
}
