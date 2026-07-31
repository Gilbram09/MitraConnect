<?php

use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\BenefitController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\PartnerRegistrationController;
use App\Http\Controllers\Admin\RegistrationStepController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/hero', [HeroSectionController::class, 'edit'])->name('hero.edit');
    Route::put('/hero', [HeroSectionController::class, 'update'])->name('hero.update');

    Route::get('/about', [AboutSectionController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutSectionController::class, 'update'])->name('about.update');

    Route::resource('benefits', BenefitController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('registration-steps', RegistrationStepController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);
    Route::resource('faqs', FaqController::class)->except(['show']);

    Route::get('/contact', [ContactController::class, 'edit'])->name('contact.edit');
    Route::put('/contact', [ContactController::class, 'update'])->name('contact.update');

    Route::get('/registrations', [PartnerRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [PartnerRegistrationController::class, 'show'])->name('registrations.show');
    Route::put('/registrations/{registration}/status', [PartnerRegistrationController::class, 'updateStatus'])->name('registrations.status');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
});
