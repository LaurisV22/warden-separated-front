<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $tableData = [
            [
                'id' => '728ed52f',
                'amount' => 100,
                'status' => 'pending',
                'email' => 'm@example.com',
            ],
            [
                'id' => '489e1d42',
                'amount' => 150,
                'status' => 'done',
                'email' => 'd@example.com',
            ],
            [
                'id' => '573c2b8a',
                'amount' => 50,
                'status' => 'processing',
                'email' => 'c@example.com',
            ],
            [
                'id' => '935f7c61',
                'amount' => 15000,
                'status' => 'failure',
                'email' => 'a@example.com',
            ],
        ];

        return Inertia::render('Dashboard', [
            'tableData' => $tableData,
        ]);
    }
}
