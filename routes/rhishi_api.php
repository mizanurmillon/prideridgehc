<?php

use App\Http\Controllers\Api\BlogCategoryController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\GetInTouchController;
use App\Http\Controllers\Api\HomeBannerController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\ListOfficersController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertySearchController;
use App\Http\Controllers\Api\PropertyTypeController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ShareHolderDashboard\ShareHolderDashboardPropertyController;
use App\Http\Controllers\Api\SitesettingController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\TreasurerDashboard\InvestmentController;
use App\Http\Controllers\Api\TreasurerDashboard\ProfitController;
use App\Http\Controllers\Api\TreasurerDashboard\PropertyProgress;
use App\Http\Controllers\Api\TreasurerDashboard\UserController;
use App\Http\Controllers\Api\TreasurerDashboard\PropertyController as TreasurerDashboardPropertyController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Site Settings
Route::controller(SitesettingController::class)->group(function () {
    Route::get('/site-settings', 'siteSettings');
});

//Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic-pages', 'dynamicPages');
    Route::get('/dynamic-pages/single/{slug}', 'single');
});

//Social Links
Route::controller(SocialLinkController::class)->group(function () {
    Route::get('/social-links', 'socialLinks');
});

//Blog APIs
Route::controller(BlogController::class)->group(function () {
    Route::get('/blog/single/{slug}', 'single');
    Route::get('/blog/related/{id}', 'related');
});

//Jobs APIs
Route::controller(JobController::class)->group(function () {
    Route::get('/job/single/{slug}', 'single');
});

//Team APIs
Route::controller(TeamController::class)->group(function () {
    Route::get('/team/single/{id}', 'single');
});

//Contact APIs
Route::controller(GetInTouchController::class)->group(function () {
    Route::post('/contact', 'sendContactMessage');
});

//Property APIs
Route::controller(PropertyController::class)->group(function () {
    Route::get('/property/all', 'allProperty');
    Route::get('/property/latest', 'latestProperty');
    Route::get('/property/single/{slug}', 'single');
    Route::get('/property/related/{id}', 'related');
    Route::post('/property/contact', 'contact');
});

//Search Property APIs
Route::controller(PropertySearchController::class)->group(function () {
    Route::post('/property/search', 'search');
});

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::group(['middleware' => ['share_holder']], function () {

        //Share Holder Dashboard Property APIs
        Route::controller(ShareHolderDashboardPropertyController::class)->group(function () {
            Route::get('/property/current', 'current');
            Route::get('/property/ongoing', 'ongoing');
        });
    });

    Route::group(['middleware' => ['treasurer']], function () {

        //Investment Add APIs
        Route::controller(InvestmentController::class)->group(function () {
            Route::post('/invest/new-user', 'investNewUser');
            Route::post('/invest/old-user', 'investOldUser');
        });

        //Investment Add APIs
        Route::controller(ProfitController::class)->group(function () {
            Route::post('/add/profit', 'addProfit');
        });

        //Property APIs
        Route::controller(PropertyProgress::class)->group(function () {
            Route::get('/property/progress/{id}', 'editPropertyProgress');
            Route::post('/property/progress/update/{id}', 'updatePropertyProgress');
        });

        //User APIs
        Route::controller(UserController::class)->group(function () {
            Route::get('/share-holders/all', 'allShareHolder');
        });

        //Property APIs
        Route::controller(TreasurerDashboardPropertyController::class)->group(function () {
            Route::get('/treasurery/property/all', 'allProperty');
        });
    });
});
