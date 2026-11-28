<?php

use App\Http\Controllers\Admin\CsvController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Livewire\Admin\Analytics;
use App\Livewire\Admin\CsvImport;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\MediaLibrary;
use App\Livewire\Admin\ResourceForm;
use App\Livewire\Admin\ResourceIndex;
use App\Livewire\Admin\Submissions;
use App\Livewire\Admin\VerificationQueue;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/', Dashboard::class)->name('dashboard');
    Route::livewire('media', MediaLibrary::class)->name('media');
    Route::livewire('verification', VerificationQueue::class)->name('verification');
    Route::livewire('submissions', Submissions::class)->name('submissions');
    Route::livewire('analytics', Analytics::class)->name('analytics');
    Route::post('newsletter/draft/{list}', [NewsletterController::class, 'draft'])->whereIn('list', ['this-week', 'business-brief'])->name('newsletter.draft');
    Route::post('newsletter/{issue}/test', [NewsletterController::class, 'test'])->whereNumber('issue')->name('newsletter.test');
    Route::get('r/{resource}/export.csv', [CsvController::class, 'export'])->name('csv.export');
    Route::get('r/{resource}/template.csv', [CsvController::class, 'template'])->name('csv.template');
    Route::livewire('r/{resource}/import', CsvImport::class)->name('csv.import');
    Route::livewire('r/{resource}', ResourceIndex::class)->name('index');
    Route::livewire('r/{resource}/create', ResourceForm::class)->name('create');
    Route::livewire('r/{resource}/{id}', ResourceForm::class)->whereNumber('id')->name('edit');
});
