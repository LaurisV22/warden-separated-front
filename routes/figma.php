<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('tenant')->prefix('figma')->group(function () {
    Route::get('/', function () {
        $routes = collect(Route::getRoutes())->filter(function ($route) {
            return str_starts_with($route->uri(), 'figma/') && in_array('GET', $route->methods()) && $route->getName() !== 'figma.index';
        })->map(function ($route) {
            return [
                'uri' => $route->uri(),
                'name' => $route->getName(),
            ];
        })->values()->all();

        return Inertia::render('Figma/Index', [
            'routes' => $routes,
        ]);
    })->name('figma.index');

    Route::get('/customer/customer-status', function () {
        return Inertia::render('Figma/Customer/CustomerStatus');
    })->name('figma.customer.customer-status');

    Route::get('/risk-indicator-alert', function () {
        return Inertia::render('Figma/RiskIndicatorAlerts/Show');
    })->name('figma.risk.indicator-alert');

    Route::get('/internal-investigation', function () {
        return Inertia::render('Figma/InternalInvestigations/Show');
    })->name('figma.investigations.show');
});
