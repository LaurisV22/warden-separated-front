<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuestionnaireController extends Controller
{
    public function index(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/Questionnaire/Index', [
            'corporate' => $corporate,
            'questionnaire' => $corporate->questionnaire,
        ]);
    }

    public function businessInfo(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/Questionnaire/BusinessInfo', [
            'corporate' => $corporate,
            'questionnaire' => $corporate->questionnaire,
        ]);
    }

    public function representatives(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/Questionnaire/Representatives', [
            'corporate' => $corporate,
            'questionnaire' => $corporate->questionnaire,
        ]);
    }

    public function majorShareholders(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/Questionnaire/MajorShareholders', [
            'corporate' => $corporate,
            'questionnaire' => $corporate->questionnaire,
        ]);
    }

    public function ubo(Request $request, Corporate $corporate): Response
    {
        return Inertia::render('Corporates/Questionnaire/UBO', [
            'corporate' => $corporate,
            'questionnaire' => $corporate->questionnaire,
        ]);
    }
}
