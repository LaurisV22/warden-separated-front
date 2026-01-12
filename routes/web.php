<?php

use App\Http\Controllers\Corporate\AccountController as CorporateAccountController;
use App\Http\Controllers\Corporate\BankAccountController as CorporateBankAccountController;
use App\Http\Controllers\Corporate\BlockchainWalletController as CorporateBlockchainWalletController;
use App\Http\Controllers\Corporate\CustomerStatusController as CorporateCustomerStatusController;
use App\Http\Controllers\Corporate\HistoryController as CorporateHistoryController;
use App\Http\Controllers\Corporate\IndexController as CorporateIndexController;
use App\Http\Controllers\Corporate\QuestionnaireController as CorporateQuestionnaireController;
use App\Http\Controllers\Corporate\SessionController as CorporateSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Individual\AccountController;
use App\Http\Controllers\Individual\BankAccountController;
use App\Http\Controllers\Individual\BlockchainWalletController;
use App\Http\Controllers\Individual\CustomerStatusController as IndividualCustomerStatusController;
use App\Http\Controllers\Individual\HistoryController as IndividualHistoryController;
use App\Http\Controllers\Individual\IndexController as IndividualIndexController;
use App\Http\Controllers\Individual\QuestionnaireController;
use App\Http\Controllers\Individual\SessionController as IndividualSessionController;
use App\Http\Controllers\KriMonitoring\CddController;
use App\Http\Controllers\KriMonitoring\IndexController as KriMonitoringIndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['tenant', 'auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('kri-monitoring', [KriMonitoringIndexController::class, 'index'])->name('kri-monitoring');
    Route::get('kri-monitoring/cdd', [CddController::class, 'index'])->name('kri-monitoring.cdd');
    Route::get('kri-monitoring/cdd/completion', [CddController::class, 'showCompletionDetails'])->name('kri-monitoring.cdd.completion');
    Route::get('kri-monitoring/cdd/completion/customers', [CddController::class, 'showCompletionDetailsCustomers'])->name('kri-monitoring.cdd.completion.customers');
    Route::get('kri-monitoring/cdd/classification', [CddController::class, 'showClassifications'])->name('kri-monitoring.cdd.classification');
    Route::get('kri-monitoring/cdd/classification/individuals', [CddController::class, 'showClassificationIndividuals'])->name('kri-monitoring.cdd.classification.individuals');
    Route::get('kri-monitoring/cdd/classification/corporates', [CddController::class, 'showClassificationCorporates'])->name('kri-monitoring.cdd.classification.corporates');
    Route::get('kri-monitoring/cdd/expiration/projection', [CddController::class, 'showExpiredFilesProjection'])->name('kri-monitoring.cdd.expiration.projection');
    Route::get('kri-monitoring/cdd/expiration/current', [CddController::class, 'showExpiredFilesPercentage'])->name('kri-monitoring.cdd.expiration.current');

    Route::get('corporates', [CorporateIndexController::class, 'index'])->name('corporates.index');
    Route::get('corporates/{corporate}/customer-status', [CorporateCustomerStatusController::class, 'index'])->name('corporates.customer-status');
    Route::get('corporates/{corporate}/questionnaire', [CorporateQuestionnaireController::class, 'index'])->name('corporates.questionnaire');
    Route::get('corporates/{corporate}/questionnaire/business-info', [CorporateQuestionnaireController::class, 'businessInfo'])->name('corporates.questionnaire.business-info');
    Route::get('corporates/{corporate}/questionnaire/representatives', [CorporateQuestionnaireController::class, 'representatives'])->name('corporates.questionnaire.representatives');
    Route::get('corporates/{corporate}/questionnaire/major-shareholders', [CorporateQuestionnaireController::class, 'majorShareholders'])->name('corporates.questionnaire.major-shareholders');
    Route::get('corporates/{corporate}/questionnaire/ubo', [CorporateQuestionnaireController::class, 'ubo'])->name('corporates.questionnaire.ubo');
    Route::get('corporates/{corporate}/history', [CorporateHistoryController::class, 'index'])->name('corporates.history');
    Route::get('corporates/{corporate}/sessions', [CorporateSessionController::class, 'index'])->name('corporates.sessions');

    Route::get('corporates/{corporate}/accounts', [CorporateAccountController::class, 'index'])->name('corporates.accounts');
    Route::get('corporates/{corporate}/bank-accounts/{bankAccount}', [CorporateBankAccountController::class, 'show'])->name('corporates.bank-accounts.show');
    Route::get('corporates/{corporate}/bank-accounts/{bankAccount}/transactions/{transaction}', [CorporateBankAccountController::class, 'transaction'])->name('corporates.bank-accounts.transactions.show');
    Route::get('corporates/{corporate}/blockchain-wallets/{blockchainWallet}', [CorporateBlockchainWalletController::class, 'show'])->name('corporates.blockchain-wallets.show');
    Route::get('corporates/{corporate}/blockchain-wallets/{blockchainWallet}/transactions/{transaction}', [CorporateBlockchainWalletController::class, 'transaction'])->name('corporates.blockchain-wallets.transactions.show');

    Route::get('individuals', [IndividualIndexController::class, 'index'])->name('individuals.index');
    Route::get('individuals/{individual}/customer-status', [IndividualCustomerStatusController::class, 'index'])->name('individuals.customer-status');
    Route::get('individuals/{individual}/history', [IndividualHistoryController::class, 'index'])->name('individuals.history');
    Route::get('individuals/{individual}/questionnaire', [QuestionnaireController::class, 'index'])->name('individuals.questionnaire');
    Route::get('individuals/{individual}/sessions', [IndividualSessionController::class, 'index'])->name('individuals.sessions');

    Route::get('individuals/{individual}/accounts', [AccountController::class, 'index'])->name('individuals.accounts');
    Route::get('individuals/{individual}/bank-accounts/{bankAccount}', [BankAccountController::class, 'show'])->name('individuals.bank-accounts.show');
    Route::get('individuals/{individual}/bank-accounts/{bankAccount}/transactions/{transaction}', [BankAccountController::class, 'transaction'])->name('individuals.bank-accounts.transactions.show');
    Route::get('individuals/{individual}/blockchain-wallets/{blockchainWallet}', [BlockchainWalletController::class, 'show'])->name('individuals.blockchain-wallets.show');
    Route::get('individuals/{individual}/blockchain-wallets/{blockchainWallet}/transactions/{transaction}', [BlockchainWalletController::class, 'transaction'])->name('individuals.blockchain-wallets.transactions.show');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
require __DIR__.'/figma.php';
