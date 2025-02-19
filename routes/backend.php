<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\JobController;
use App\Http\Controllers\Web\Backend\BlogController;
use App\Http\Controllers\Web\Backend\TeamController;
use App\Http\Controllers\Web\Backend\ReviewController;
use App\Http\Controllers\Web\Backend\VotingController;
use App\Http\Controllers\Web\Backend\MeetingController;
use App\Http\Controllers\Web\Backend\ServiceController;
use App\Http\Controllers\Web\Backend\ApplyJobController;
use App\Http\Controllers\Web\Backend\PropertyController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\SubPropertyController;
use App\Http\Controllers\Web\Backend\BlogCategoryController;
use App\Http\Controllers\Web\Backend\PropertyTypeController;
use App\Http\Controllers\Web\Backend\CMS\ShareValuesController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

//Team Routes
Route::controller(TeamController::class)->group(function () {
    Route::get('/teams', 'index')->name('admin.teams.index');
    Route::get('/teams/create', 'create')->name('admin.teams.create');
    Route::post('/teams/store', 'store')->name('admin.teams.store');
    Route::get('/teams/edit/{id}', 'edit')->name('admin.teams.edit');
    Route::post('/teams/update/{id}', 'update')->name('admin.teams.update');
    Route::get('/teams/status/{id}', 'status')->name('admin.teams.status');
    Route::delete('/teams/destroy/{id}', 'destroy')->name('admin.teams.destroy');
});

//Review Routes
Route::controller(ReviewController::class)->group(function () {
    Route::get('/reviews', 'index')->name('admin.reviews.index');
    Route::post('/reviews/status/{id}', 'status')->name('admin.reviews.status');
    Route::delete('/reviews/destroy/{id}', 'destroy')->name('admin.reviews.destroy');
});

//FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});

//Blog Category Routes
Route::controller(BlogCategoryController::class)->group(function () {
    Route::get('/blog-categories', 'index')->name('admin.blog_categories.index');
    Route::get('/blog-categories/create', 'create')->name('admin.blog_categories.create');
    Route::post('/blog-categories/store', 'store')->name('admin.blog_categories.store');
    Route::get('/blog-categories/edit/{id}', 'edit')->name('admin.blog_categories.edit');
    Route::post('/blog-categories/update/{id}', 'update')->name('admin.blog_categories.update');
    Route::post('/blog-categories/status/{id}', 'status')->name('admin.blog_categories.status');
    Route::post('/blog-categories/destroy/{id}', 'destroy')->name('admin.blog_categories.destroy');
});

//Blog Routes
Route::controller(BlogController::class)->group(function () {
    Route::get('/blog-posts', 'index')->name('admin.blog_posts.index');
    Route::get('/blog-posts/create', 'create')->name('admin.blog_posts.create');
    Route::post('/blog-posts/store', 'store')->name('admin.blog_posts.store');
    Route::get('/blog-posts/edit/{id}', 'edit')->name('admin.blog_posts.edit');
    Route::post('/blog-posts/update/{id}', 'update')->name('admin.blog_posts.update');
    Route::post('/blog-posts/status/{id}', 'status')->name('admin.blog_posts.status');
    Route::post('/blog-posts/destroy/{id}', 'destroy')->name('admin.blog_posts.destroy');
    Route::post('/blog-posts/popular/{id}', 'popular')->name('admin.blog_posts.popular');
});

//Property Type Routes
Route::controller(PropertyTypeController::class)->group(function () {
    Route::get('/property-types', 'index')->name('admin.property_types.index');
    Route::get('/property-types/create', 'create')->name('admin.property_types.create');
    Route::post('/property-types/store', 'store')->name('admin.property_types.store');
    Route::get('/property-types/edit/{id}', 'edit')->name('admin.property_types.edit');
    Route::post('/property-types/update/{id}', 'update')->name('admin.property_types.update');
    Route::post('/property-types/status/{id}', 'status')->name('admin.property_types.status');
    Route::post('/property-types/destroy/{id}', 'destroy')->name('admin.property_types.destroy');
});

//Sub Property Type Routes
Route::controller(SubPropertyController::class)->group(function () {
    Route::get('/sub-properties', 'index')->name('admin.sub_properties.index');
    Route::get('/sub-properties/create', 'create')->name('admin.sub_properties.create');
    Route::post('/sub-properties/store', 'store')->name('admin.sub_properties.store');
    Route::get('/sub-properties/edit/{id}', 'edit')->name('admin.sub_properties.edit');
    Route::post('/sub-properties/update/{id}', 'update')->name('admin.sub_properties.update');
    Route::post('/sub-properties/status/{id}', 'status')->name('admin.sub_properties.status');
    Route::delete('/sub-properties/destroy/{id}', 'destroy')->name('admin.sub_properties.destroy');
});

//Service Routes
Route::controller(ServiceController::class)->group(function () {
    Route::get('/services', 'index')->name('admin.services.index');
    Route::get('/services/create', 'create')->name('admin.services.create');
    Route::post('/services/store', 'store')->name('admin.services.store');
    Route::get('/services/edit/{id}', 'edit')->name('admin.services.edit');
    Route::post('/services/update/{id}', 'update')->name('admin.services.update');
    Route::get('/services/status/{id}', 'status')->name('admin.services.status');
    Route::delete('/services/destroy/{id}', 'destroy')->name('admin.services.destroy');

    //Service Image Upload
    Route::post('/services/image/delete/{id}', 'imageDelete')->name('admin.service.image.delete');
});

//Job Routes
Route::controller(JobController::class)->group(function () {
    Route::get('/jobs', 'index')->name('admin.jobs.index');
    Route::get('/jobs/create', 'create')->name('admin.jobs.create');
    Route::post('/jobs/store', 'store')->name('admin.jobs.store');
    Route::get('/jobs/edit/{id}', 'edit')->name('admin.jobs.edit');
    Route::post('/jobs/update/{id}', 'update')->name('admin.jobs.update');
    Route::get('/jobs/status/{id}', 'status')->name('admin.jobs.status');
    Route::delete('/jobs/destroy/{id}', 'destroy')->name('admin.jobs.destroy');
});

//admin.jobs.applied_jobs
Route::controller(ApplyJobController::class)->group(function () {
    Route::get('/applied-jobs', 'index')->name('admin.job.applied_jobs');
    Route::get('/applied-jobs/{id}', 'show')->name('admin.job.applied_jobs.show');
    Route::post('/applied-jobs/status/{id}', 'status')->name('admin.job.applied_jobs.status');
    Route::delete('/applied-jobs/destroy/{id}', 'destroy')->name('admin.job.applied_jobs.destroy');
});

//meetings Routes
Route::controller(MeetingController::class)->group(function () {
    Route::get('/meetings', 'index')->name('admin.meetings.index');
    Route::get('/meetings/create', 'create')->name('admin.meetings.create');
    Route::post('/meetings/store', 'store')->name('admin.meetings.store');
    Route::get('/meetings/edit/{id}', 'edit')->name('admin.meetings.edit');
    Route::post('/meetings/update/{id}', 'update')->name('admin.meetings.update');
    Route::get('/meetings/status/{id}', 'status')->name('admin.meetings.status');
    Route::delete('/meetings/destroy/{id}', 'destroy')->name('admin.meetings.destroy');
    Route::delete('/meetings/document/{id}', 'delete')->name('admin.meetings.document.delete');
});

// Votings routes
Route::controller(VotingController::class)->group(function () {
    Route::get('/votings', 'index')->name('admin.votings.index');
    Route::get('/votings/create', 'create')->name('admin.votings.create');
    Route::post('/votings/store', 'store')->name('admin.votings.store');
    Route::get('/votings/edit/{id}', 'edit')->name('admin.votings.edit');
    Route::post('/votings/update/{id}', 'update')->name('admin.votings.update');
    Route::get('/votings/status/{id}', 'status')->name('admin.votings.status');
    Route::delete('/votings/destroy/{id}', 'destroy')->name('admin.votings.destroy');
    Route::delete('/votings/delete/{id}', 'delete')->name('admin.votings.option.delete');

    Route::get('/votings/result', 'result')->name('admin.voting.result');
});

//Property Routes
Route::controller(PropertyController::class)->group(function () {
    Route::get('/property', 'index')->name('admin.property.index');
    Route::get('/property/create', 'create')->name('admin.property.create');
    Route::post('/property/store', 'store')->name('admin.property.store');
    Route::get('/property/edit/{id}', 'edit')->name('admin.property.edit');
    Route::post('/property/update/{id}', 'update')->name('admin.property.update');
    Route::post('/property/status/{id}', 'status')->name('admin.property.status');
    Route::post('/property/destroy/{id}', 'destroy')->name('admin.property.destroy');
    Route::get('/property/single/{id}', 'single')->name('admin.property.single');

    //Service Image Upload
    Route::post('/property/image/delete/{id}', 'imageDelete')->name('admin.property.image.delete');
});

Route::controller(ShareValuesController::class)->group(function () {
    Route::get('/share-value', 'index')->name('admin.share_values.index');
    Route::post('/share-value/update', 'update')->name('admin.share_values.update');
});
