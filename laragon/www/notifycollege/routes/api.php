<?php

use App\Http\Controllers\Admin\ChartController;
use App\Http\Controllers\Admin\ClientReviewController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\FooterController;
use App\Http\Controllers\Admin\HomePageEtcController;
use App\Http\Controllers\Admin\InformationController;
use App\Http\Controllers\Admin\ProjectsController;
use App\Http\Controllers\Admin\ServicesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/homepage/title', [HomePageEtcController::class, 'SelectHomeTitle']);
Route::get('/techhome', [HomePageEtcController::class, 'SelectTechHome']);
Route::get('/totalhome', [HomePageEtcController::class, 'SelectTotalHome']);
Route::get('/home/video', [HomePageEtcController::class, 'SelectVideo']);

Route::get('/services', [ServicesController::class, 'ServiceView']);

Route::get('/chartdata', [ChartController::class, 'onSelectAll']);

Route::get('/coursehome', [CoursesController::class, 'onSelectFour']);
Route::get('/courseall', [CoursesController::class, 'onSelectAll']);
Route::get('/courseDetails/{id}', [CoursesController::class, 'CoursesDetails']);

Route::get('/projecthome', [ProjectsController::class, 'onSelectThree']);
Route::get('/projectall', [ProjectsController::class, 'onSelectAll']);
Route::get('/projectdetails/{id}', [ProjectsController::class, 'ProjectDetails']);
Route::get('/clientReview', [ClientReviewController::class, 'onSelectAll']);

Route::post('/contactsend', [ContactController::class, 'onContactSend']);

Route::get('/information', [InformationController::class, 'onAllSelect']);

Route::get('/footerdata', [FooterController::class, 'onSelectAll']);


