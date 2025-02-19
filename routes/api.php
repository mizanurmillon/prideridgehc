<?php

use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\BlogCategoryController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\ShareHolderDashboard\GraphChartController;
use App\Http\Controllers\Api\HomeBannerController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\ListOfficersController;
use App\Http\Controllers\Api\PropertyStatusController;
use App\Http\Controllers\Api\PropertyTypeController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ShareHolderDashboard\CommunicationController;
use App\Http\Controllers\Api\ShareHolderDashboard\MeetingController;
use App\Http\Controllers\Api\ShareHolderDashboard\ReportsController;
use App\Http\Controllers\Api\ShareHolderDashboard\ResourcesController;
use App\Http\Controllers\Api\ShareHolderDashboard\TotalCountController;
use App\Http\Controllers\Api\ShareHolderDashboard\UserController;
use App\Http\Controllers\Api\ShareHolderDashboard\VotingController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\TreasurerDashboard\CountController;
use App\Http\Controllers\Api\TreasurerDashboard\DividendStatementController;
use App\Http\Controllers\Api\TreasurerDashboard\FinancialReportController;
use App\Http\Controllers\Api\TreasurerDashboard\InvestmentReportsController;
use App\Http\Controllers\Api\TreasurerDashboard\PropertyController;
use App\Http\Controllers\Api\TreasurerDashboard\TexDocumentController;
use App\Http\Controllers\Api\TreasurerDashboard\UserListController;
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

//Login API
Route::controller(LoginController::class)->prefix('users/login')->group(function () {

    // User Login
    Route::post('/', 'userLogin');

    // Verify Email
    Route::post('/email-verify', 'emailVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    //Two Factor Authentication
    Route::post('/two-factor-verify', 'twoFactorVerify');

    //Reset Password
    Route::post('/reset-password', 'resetPassword');
});

//FAQ APIs
Route::controller(FaqController::class)->group(function () {
    Route::get('/faq/all', 'FaqAll');
});

//Team APIs
Route::controller(TeamController::class)->group(function () {
    Route::get('/team/all', 'TeamAll');
});

//List Of Officers APIs
Route::controller(ListOfficersController::class)->group(function () {
    Route::get('/list-of-officer/all', 'ListOfficersAll');
});

//Blog Category APIs
Route::controller(BlogCategoryController::class)->group(function () {
    Route::get('/blog-category/all', 'BlogCategoryAll');
});

//Blog APIs
Route::controller(BlogController::class)->group(function () {
    Route::get('/blog/all', 'BlogAll');
});

//Property APIs
Route::controller(PropertyTypeController::class)->group(function () {
    Route::get('/property-type/all', 'PropertyTypeAll');
});

//Services APIs
Route::controller(ServiceController::class)->group(function () {
    Route::get('/service/all', 'ServiceAll');
    Route::get('/service/single/{slug}', 'single');
    Route::get('/service/why-Choose', 'whyChoose');
});

//Job APIs
Route::controller(JobController::class)->group(function () {
    Route::get('/job/all', 'JobAll');
    Route::post('/job/apply', 'jobApply');
});

//home banner api routes
Route::controller(HomeBannerController::class)->group(function () {
    Route::get('/home-banner', 'homeBanner');
});

//about us api routes
Route::controller(AboutUsController::class)->group(function () {
    Route::get('/about-us/all', 'aboutUs');
});

//properties status route
Route::controller(PropertyStatusController::class)->group(function () {
    Route::get('/property-status/all', 'status');
});

//review route
Route::controller(ReviewController::class)->group(function () {
    Route::get('/review/all', 'reviewAll');
});

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::group(['middleware' => ['share_holder']], function () {
        //user routes
        Route::controller(UserController::class)->prefix('users')->group(function () {
            Route::get('/data', 'userData');
            Route::post('/data/update', 'userUpdate');
            Route::post('/logout', 'logoutUser');
            Route::delete('/delete', 'deleteUser');
            Route::post('/password/change', 'changePassword');
            Route::get('/login-history', 'getLoginHistory');

            //User Beneficiary Designation update routes
            Route::post('/beneficiary/update', 'userBeneficiaryUpdated'); //

            // Two Factor Authentication
            Route::post('/two-factor-on/off', 'twoFactorOnOff');

            //User property list routes
            Route::get('/property/list', 'userPropertyList');

        });

        Route::controller(ReviewController::class)->group(function () {
            Route::post('/review/store', 'reviewStore');
        });

        //meeting routes
        Route::controller(MeetingController::class)->group(function () {
            Route::get('/meetings/all', 'meetingAll');
            Route::get('/mettings/document', 'meetingDocument');
        });

        //voting routes
        Route::controller(VotingController::class)->group(function () {
            Route::get('/voting/all', 'votingAll');
            Route::post('/voting/vote', 'votingVote');
        });

        // Communication routes
        Route::controller(CommunicationController::class)->group(function () {
            Route::get('/communication/all', 'communicationAll');
            Route::get('/communication/single/{slug}', 'communicationSingle');
        });

        // Resources Library routes
        Route::controller(ResourcesController::class)->group(function () {
            Route::get('/resources/all', 'resourcesAll');
        });

        //Investment routes
        Route::controller(InvestmentReportsController::class)->group(function () {
            Route::get('/investment-reports/user/all', 'userAll');
        });

        //Total count routes
        Route::controller(TotalCountController::class)->group(function () {
            Route::get('/total-count', 'count');
        });

        //Report routes
        Route::controller(ReportsController::class)->group(function () {
            Route::get('/financial-report/all', 'FinancialReportAll');
            Route::get('/tax-report/all', 'TaxReportAll');
            Route::get('/dividend-statements-report/all', 'DividendStatementsAll');

            Route::get('/profits','getProfits');

            Route::get('/investment-reports-chert', 'InvestmentReportsChart');

            Route::get('/market-analysis', 'MarketAnalysis');
        });

        // Chart Data
        Route::controller(GraphChartController::class)->group(function () {
            Route::get('/graph-chart', 'GraphChart');
        });

    });

    Route::group(['middleware' => ['treasurer']], function () {
        //Investment routes
        Route::controller(InvestmentReportsController::class)->group(function () {
            Route::post('/investment-reports/create', 'create');
            Route::get('/investment-reports/all', 'all');
            Route::get('/investment-reports/single/{id}', 'single');
            Route::post('/investment-reports/update/{id}', 'update');
            Route::delete('/investment-reports/destroy/{id}', 'destroy');
        });

        //Tex Documents routes
        Route::controller(TexDocumentController::class)->group(function () {
            Route::post('/tex-documents/create', 'create');
            Route::get('/tex-documents/all', 'all');
            Route::get('/tex-documents/single/{id}', 'single');
            Route::post('/tex-documents/update/{id}', 'update');
            Route::post('/tex-documents/destroy/{id}', 'destroy');
        });

        //Financial reports routes
        Route::controller(FinancialReportController::class)->group(function () {
            Route::post('/financial-reports/create', 'create');
            Route::get('/financial-reports/all', 'all');
            Route::get('/financial-reports/single/{id}', 'single');
            Route::post('/financial-reports/update/{id}', 'update');
            Route::post('/financial-reports/destroy/{id}', 'destroy');
        });

        //user routes
        Route::controller(UserListController::class)->group(function () {
            Route::get('/share/holder/all', 'shareHolderUser');
            // Route::get('/share/holder/details/{id}', 'shareHolderUserDetails');
            Route::post('/share/holder/delete/{id}', 'shareHolderUserDelete');
        });

        //Dividend Statements routes
        Route::controller(DividendStatementController::class)->group(function () {
            Route::get('/dividend-statements/filter', 'filter');
            Route::post('/dividend-statements/store', 'store');

            // Route::post('/dividend-statements/create', 'create');
            // Route::get('/dividend-statements/all', 'all');
            // Route::get('/dividend-statements/single/{id}', 'single');
            // Route::post('/dividend-statements/update/{id}', 'update');

            // // Dividend Statement file list routes
            // Route::post('/dividend-statements/files/{id}', 'fileStore');
            // Route::post('/dividend-statements/files/delete/{id}', 'fileDelete');
        });

        //properties routes
        Route::controller(PropertyController::class)->group(function () {
            Route::get('/properties/all', 'allPropertyList');
            Route::get('/properties/single/{id}', 'propertyDetails');
        });

        //Total investment routes
        Route::controller(CountController::class)->group(function () {
            Route::get('/count', 'count');
        });
    });
});
