<?php
use App\Http\Controllers\Web\Backend\CMS\AboutUsController;
use App\Http\Controllers\Web\Backend\CMS\HomeController;
use App\Http\Controllers\Web\Backend\CMS\ListOfficersController;
use App\Http\Controllers\Web\Backend\CMS\ReadyToMakeController;
use App\Http\Controllers\Web\Backend\CMS\WeyChooseController;
use App\Http\Controllers\Web\Backend\CommunicationController;
use App\Http\Controllers\Web\Backend\MarketAnalysisController;
use App\Http\Controllers\Web\Backend\ResourcesCategoryController;
use App\Http\Controllers\Web\Backend\ResourcesController;
use App\Http\Controllers\Web\Backend\ShareHolderController;
use App\Http\Controllers\Web\Backend\UserController;
use Illuminate\Support\Facades\Route;



//user routes
Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index')->name('admin.users.index');
    Route::get('/users/create', 'create')->name('admin.users.create');
    Route::post('/users/store', 'store')->name('admin.users.store');
    Route::get('/users/edit/{id}', 'edit')->name('admin.users.edit');
    Route::post('/users/update/{id}', 'update')->name('admin.users.update');
    Route::get('/users/status/{id}', 'status')->name('admin.users.status');
    Route::delete('/users/destroy/{id}', 'destroy')->name('admin.users.destroy');
});

//admin.shareholders.index routes
Route::controller(ShareHolderController::class)->group(function () {
    Route::get('/shareholders/index', 'index')->name('admin.shareholders.index');
    Route::get('/shareholders/status/{id}', 'status')->name('admin.shareholders.status');
    Route::delete('/shareholders/destroy/{id}', 'destroy')->name('admin.shareholders.destroy');

    Route::get('/shareholders/edit/{id}', 'edit')->name('admin.share_holders.edit');
    Route::post('/shareholders/update/{id}', 'update')->name('admin.share_holders.update');

});



Route::controller(HomeController::class)->group(function () {
    Route::get('/cms/home/banner/index', 'index')->name('admin.cms.home.banner.index');
    Route::post('/cms/home/banner/store', 'store')->name('admin.cms.home_banner.store');

    //home page about us section routes
    Route::get('/cms/home/about/index', 'aboutIndex')->name('admin.cms.home.about_us.index');
    Route::post('/cms/home/about/update', 'aboutStore')->name('admin.cms.home.about_us.update');

    //admin.cms.home.about_us.item.routes
    Route::get('/cms/home/about/item/create', 'aboutItemCreate')->name('admin.cms.home.about_us.item.create');
    Route::post('/cms/home/about/item/store', 'aboutItemStore')->name('admin.cms.home.about_us.item.store');

    //admin.cms.home.about_us.item.edit routes
    Route::get('/cms/home/about/item/edit/{id}', 'aboutItemEdit')->name('admin.cms.home.about_us.item.edit');
    Route::post('/cms/home/about/item/update/{id}', 'aboutItemUpdate')->name('admin.cms.home.about_us.item.update');

    //admin.cms.home.about_us.item.delete routes
    Route::delete('/cms/home/about/item/delete/{id}', 'aboutItemDelete')->name('admin.cms.home.about_us.item.delete');
    Route::post('/cms/home/about/item/status/{id}', 'aboutItemStatus')->name('admin.cms.home.about_us.item.status');
});

Route::controller(AboutUsController::class)->group(function () {
    Route::get('/cms/sales-transactions/index', 'index')->name('admin.cms.sales_transactions.index');
    Route::post('/cms/about-us/sales/store', 'salesUpdate')->name('admin.cms.about_us.sales.update');
    Route::post('/cms/about-us/satisfaction/store', 'satisfactionUpdate')->name('admin.cms.about_us.satisfaction.update');
    Route::post('/cms/about-us/total-transaction/store', 'transactionUpdate')->name('admin.cms.about_us.total_transaction.update');
    Route::post('/cms/about-us/total-revenue/store', 'revenueUpdate')->name('admin.cms.about_us.total_revenue.update');

    //admin.cms.about_us_welcome_text routes
    Route::get('/cms/about-us-welcome-text', 'welcomeIndex')->name('admin.cms.about_us_welcome_text');
    Route::post('/cms/about-us-welcome-text/store', 'welcomeStore')->name('admin.cms.about_us.welcome_text.update');

    //admin.cms.about_us.our_mission routes
    Route::get('/cms/about-us/our-mission', 'ourMissionIndex')->name('admin.cms.about_us.our_mission');
    Route::post('/cms/about-us/our-mission/store', 'ourMissionStore')->name('admin.cms.about_us.our_mission.update');

    //admin.cms.about_us.our_vision routes
    Route::get('/cms/about-us/our-vision', 'ourVisionIndex')->name('admin.cms.about_us.our_vision');
    Route::post('/cms/about-us/our-vision/store', 'ourVisionStore')->name('admin.cms.about_us.our_vision.update');

    //admin.cms.about_us.our_values routes
    Route::get('/cms/about-us/core-values', 'coreValuesIndex')->name('admin.cms.about_us.core_values');
    Route::post('/cms/about-us/core-values/store', 'coreValuesStore')->name('admin.cms.about_us.core_values.update');

});

//admin.cms.why_choose.index routes
Route::controller(WeyChooseController::class)->group(function (){
    Route::get('/cms/why-choose/index', 'index')->name('admin.cms.why_choose.index');
    Route::post('/cms/why-choose/content/update', 'whyChooseUpdate')->name('admin.cms.why_choose.update');

    //why_Choose_item.create routes
    Route::get('/cms/why-choose-item/create', 'Create')->name('admin.cms.why_choose_item.create');
    Route::post('/cms/why-choose-item/store', 'Store')->name('admin.cms.why_choose_item.store');

    //why_Choose_item.edit routes
    Route::get('/cms/why-choose/item/edit/{id}', 'whyChooseItemEdit')->name('admin.cms.why_choose.item.edit');
    Route::post('/cms/why-choose-item/update/{id}', 'whyChooseItemUpdate')->name('admin.cms.why_choose_item.update');

    //why_Choose_item.delete routes
    Route::delete('/cms/why-choose_item/delete/{id}', 'whyChooseItemDelete')->name('admin.cms.why_choose_item.delete');
    Route::get('/cms/why-choose/item/status/{id}', 'whyChooseItemStatus')->name('admin.cms.why_choose.item.status');
});

//admin.cms.list_of_officer.index routes
Route::controller(ListOfficersController::class)->group(function () {
    Route::get('/list-of-officer/index', 'index')->name('admin.list.of.officer.index');
    Route::get('/list-of-officer/create', 'create')->name('admin.list.of.officer.create');
    Route::post('/list-of-officer/store', 'store')->name('admin.list.of.officer.store');
    Route::get('/list-of-officer/edit/{id}', 'edit')->name('admin.list.of.officer.edit');
    Route::post('/list-of-officer/update/{id}', 'update')->name('admin.list.of.officer.update');
    Route::get('/list-of-officer/status/{id}', 'status')->name('admin.list.of.officer.status');
    Route::delete('/list-of-officer/destroy/{id}', 'destroy')->name('admin.list.of.officer.destroy');
});

Route::controller(ReadyToMakeController::class)->group(function () {
    Route::get('/cms/ready/to/make/index', 'index')->name('admin.cms.ready_to_make.index');
    Route::post('/cms/ready/to/make/update', 'update')->name('admin.cms.ready_to_make.update');
});

//admin.communications.index routes
Route::controller(CommunicationController::class)->group(function () {
    Route::get('/cms/communications/index', 'index')->name('admin.communications.index');
    Route::get('/cms/communications/create', 'create')->name('admin.communications.create');
    Route::post('/cms/communications/store', 'store')->name('admin.communications.store');
    Route::get('/cms/communications/edit/{id}', 'edit')->name('admin.communications.edit');
    Route::post('/cms/communications/update/{id}', 'update')->name('admin.communications.update');
    Route::get('/cms/communications/status/{id}', 'status')->name('admin.communications.status');
    Route::delete('/cms/communications/destroy/{id}', 'destroy')->name('admin.communications.destroy');
});

//admin.resources_categories.index routes
Route::controller(ResourcesCategoryController::class)->group(function () {
    Route::get('/cms/resources_categories/index', 'index')->name('admin.resources_categories.index');
    Route::get('/cms/resources_categories/create', 'create')->name('admin.resources_categories.create');
    Route::post('/cms/resources_categories/store', 'store')->name('admin.resources_categories.store');
    Route::get('/cms/resources_categories/edit/{id}', 'edit')->name('admin.resources_categories.edit');
    Route::post('/cms/resources_categories/update/{id}', 'update')->name('admin.resources_categories.update');
    Route::post('/cms/resources_categories/status/{id}', 'status')->name('admin.resources_categories.status');
    Route::delete('/cms/resources_categories/destroy/{id}', 'destroy')->name('admin.resources_categories.destroy');
});

//admin.resources.index routes
Route::controller(ResourcesController::class)->group(function () {
    Route::get('/cms/resources/index', 'index')->name('admin.resources.index');
    Route::get('/cms/resources/create', 'create')->name('admin.resources.create');
    Route::post('/cms/resources/store', 'store')->name('admin.resources.store');
    Route::get('/cms/resources/edit/{id}', 'edit')->name('admin.resources.edit');
    Route::post('/cms/resources/update/{id}', 'update')->name('admin.resources.update');
    Route::post('/cms/resources/status/{id}', 'status')->name('admin.resources.status');
    Route::delete('/cms/resources/destroy/{id}', 'destroy')->name('admin.resources.destroy');
});

//market.analysis.index routes
Route::controller(MarketAnalysisController::class)->group(function () {
    Route::get('/market-analysis/index', 'index')->name('market.analysis.index');
    Route::get('/market-analysis/create', 'create')->name('market.analysis.create');
    Route::post('/market-analysis/store', 'store')->name('market.analysis.store');
    Route::get('/market-analysis/edit/{id}', 'edit')->name('market.analysis.edit');
    Route::post('/market-analysis/update/{id}', 'update')->name('market.analysis.update');
    Route::delete('/market-analysis/destroy/{id}', 'destroy')->name('market.analysis.destroy');
});
