<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ExpertController;
use App\Http\Controllers\Admin\PlanController;

// 首页
Route::get('/', [HomeController::class, 'index']);
// 方案筛选 API（Tab 切换）
Route::get('/api/plans', [HomeController::class, 'filterPlans'])->name('api.plans');
// 专家主页
Route::get('/expert/{expert}', [HomeController::class, 'expertProfile'])->name('expert.profile');
// 方案详情
Route::get('/plan/{plan}', [HomeController::class, 'planShow'])->name('plan.show');

// 后台登录
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// 后台管理（需要登录）
Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminAuth::class)->group(function () {
    Route::resource('experts', ExpertController::class);
    Route::resource('plans', PlanController::class);
});
