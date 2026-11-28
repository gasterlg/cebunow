<?php

use App\Http\Middleware\TrackPageView;
use Illuminate\Support\Facades\Route;

Route::redirect('dashboard', 'admin')->middleware('auth')->name('dashboard');

require __DIR__.'/admin.php';
Route::middleware(TrackPageView::class)->group(base_path('routes/site.php'));

require __DIR__.'/settings.php';
