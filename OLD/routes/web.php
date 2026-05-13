<?php

use App\Enums\UserRole;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\Agency\DashboardController as AgencyDashboardController;
use App\Http\Controllers\Agency\PackageController;
use App\Http\Controllers\Agency\ProfileController as AgencyProfileController;
use App\Http\Controllers\Agency\VerificationController as AgencyVerificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Traveler\DashboardController as TravelerDashboardController;
use App\Http\Controllers\Traveler\DestinationController;
use App\Http\Controllers\Traveler\ItineraryController;
use App\Http\Controllers\Traveler\AgencyController as TravelerAgencyController;
use App\Http\Controllers\Traveler\CommunityItineraryController;
use App\Http\Controllers\Traveler\ProfileController as TravelerProfileController;
use App\Http\Controllers\Traveler\QuestionnaireController;
use App\Http\Controllers\Traveler\ReviewController as TravelerReviewController;
use App\Http\Controllers\Traveler\SubmissionController as TravelerSubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role ?? UserRole::Traveler;

    return redirect()->route($role->dashboardRoute());
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:traveler'])->prefix('traveler')->name('traveler.')->group(function () {
    Route::get('/dashboard', TravelerDashboardController::class)->name('dashboard');
    Route::get('/questionnaire', [QuestionnaireController::class, 'edit'])->name('questionnaire.edit');
    Route::put('/questionnaire', [QuestionnaireController::class, 'update'])->name('questionnaire.update');
    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');
    Route::post('/destinations/{destination:slug}/reviews', [DestinationController::class, 'storeReview'])->name('destinations.reviews.store');

    Route::get('/community-itineraries', [CommunityItineraryController::class, 'index'])->name('community-itineraries.index');
    Route::get('/community-itineraries/{itinerary}', [CommunityItineraryController::class, 'show'])->name('community-itineraries.show');
    Route::post('/community-itineraries/{itinerary}/save', [CommunityItineraryController::class, 'save'])->name('community-itineraries.save');

    Route::get('/agencies', [TravelerAgencyController::class, 'index'])->name('agencies.index');
    Route::get('/agencies/{agencyProfile:slug}', [TravelerAgencyController::class, 'show'])->name('agencies.show');
    Route::get('/agencies/{agencyProfile:slug}/contact', [TravelerAgencyController::class, 'redirectContact'])->name('agencies.contact');

    Route::get('/submission-status', TravelerSubmissionController::class)->name('submission-status.index');
    Route::get('/reviews', TravelerReviewController::class)->name('reviews.index');
    Route::get('/profile', TravelerProfileController::class)->name('profile');

    Route::get('/itineraries', [ItineraryController::class, 'index'])->name('itineraries.index');
    Route::get('/itineraries/create', [ItineraryController::class, 'create'])->name('itineraries.create');
    Route::post('/itineraries', [ItineraryController::class, 'store'])->name('itineraries.store');
    Route::get('/itineraries/{itinerary}/edit', [ItineraryController::class, 'edit'])->name('itineraries.edit');
    Route::put('/itineraries/{itinerary}', [ItineraryController::class, 'update'])->name('itineraries.update');
    Route::delete('/itineraries/{itinerary}', [ItineraryController::class, 'destroy'])->name('itineraries.destroy');
    Route::get('/itineraries/{itinerary}', [ItineraryController::class, 'show'])->name('itineraries.show');
});

Route::middleware(['auth', 'role:travel_agency'])->prefix('agency')->name('agency.')->group(function () {
    Route::get('/dashboard', AgencyDashboardController::class)->name('dashboard');
    Route::get('/registration', [AgencyVerificationController::class, 'create'])->name('registration');
    Route::post('/registration', [AgencyVerificationController::class, 'store'])->name('registration.submit');
    Route::get('/verifying', [AgencyVerificationController::class, 'pending'])->name('verifying');
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
    Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
    Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
    Route::get('/profile', AgencyProfileController::class)->name('profile');
    Route::patch('/profile', [AgencyProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/moderate-content', [AdminPanelController::class, 'moderateContent'])->name('moderate-content');
    Route::get('/moderation/destinations', [ModerationController::class, 'destinations'])->name('moderation.destinations');
    Route::get('/moderation/destinations/{destination}', [ModerationController::class, 'showDestination'])->name('moderation.destinations.show');
    Route::patch('/moderation/destinations/{destination}', [ModerationController::class, 'updateDestinationStatus'])->name('moderation.destinations.update-status');
    Route::get('/moderation/itineraries', [ModerationController::class, 'itineraries'])->name('moderation.itineraries');
    Route::get('/moderation/itineraries/{itinerary}', [ModerationController::class, 'showItinerary'])->name('moderation.itineraries.show');
    Route::patch('/moderation/itineraries/{itinerary}', [ModerationController::class, 'updateItineraryStatus'])->name('moderation.itineraries.update-status');
    Route::get('/moderation/packages', [ModerationController::class, 'agencyPackages'])->name('moderation.packages');
    Route::get('/moderation/packages/{package}', [ModerationController::class, 'showAgencyPackage'])->name('moderation.packages.show');
    Route::patch('/moderation/packages/{package}', [ModerationController::class, 'updateAgencyPackageStatus'])->name('moderation.packages.update-status');
    Route::get('/agency-verification', [AdminPanelController::class, 'agencyVerification'])->name('agency-verification');
    Route::get('/agency-verification/{agencyProfile}', [AdminPanelController::class, 'showAgencyVerification'])->name('agency-verification.show');
    Route::patch('/agency-verification/{agencyProfile}', [AdminPanelController::class, 'updateAgencyVerificationStatus'])->name('agency-verification.update-status');
    Route::get('/user-management', [AdminPanelController::class, 'userManagement'])->name('user-management');
    Route::patch('/user-management/{user}', [AdminPanelController::class, 'updateUserStatus'])->name('user-management.update-status');
    Route::get('/reports-logs', [AdminPanelController::class, 'reportsLogs'])->name('reports-logs');
});

require __DIR__.'/auth.php';
