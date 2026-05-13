<?php

use App\Http\Controllers\Api\V1\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\AdminPanelController as AdminPanelApiController;
use App\Http\Controllers\Api\V1\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Api\V1\Agency\DashboardController as AgencyDashboardController;
use App\Http\Controllers\Api\V1\Agency\PackageController as AgencyPackageController;
use App\Http\Controllers\Api\V1\Agency\ProfileController as AgencyProfileController;
use App\Http\Controllers\Api\V1\Agency\VerificationController as AgencyVerificationController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\SystemController;
use App\Http\Controllers\Api\V1\Traveler\CommunityItineraryController as TravelerCommunityItineraryController;
use App\Http\Controllers\Api\V1\Traveler\DashboardController as TravelerDashboardController;
use App\Http\Controllers\Api\V1\Traveler\DestinationController as TravelerDestinationController;
use App\Http\Controllers\Api\V1\Traveler\AgencyController as TravelerAgencyController;
use App\Http\Controllers\Api\V1\Traveler\ItineraryController as TravelerItineraryController;
use App\Http\Controllers\Api\V1\Traveler\QuestionnaireController as TravelerQuestionnaireController;
use App\Http\Controllers\Api\V1\Traveler\ReviewController as TravelerReviewController;
use App\Http\Controllers\Api\V1\Traveler\SubmissionStatusController as TravelerSubmissionStatusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/ping', [SystemController::class, 'ping']);

Route::prefix('v1/auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware(['jwt.auth', 'throttle:30,1']);
});

Route::prefix('v1')->group(function (): void {
    Route::middleware('jwt.auth')->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return response()->json(['user' => $request->user()]);
        });

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::patch('/profile', [ProfileController::class, 'update']);
        Route::delete('/profile', [ProfileController::class, 'destroy']);

        Route::middleware('role:admin')->group(function (): void {
            Route::get('/admin/dashboard', AdminDashboardController::class);
            Route::get('/admin/moderate-content', [AdminPanelApiController::class, 'moderateContent']);
            Route::get('/admin/moderation/destinations', [AdminModerationController::class, 'destinations']);
            Route::get('/admin/moderation/destinations/{destination}', [AdminModerationController::class, 'showDestination']);
            Route::patch('/admin/moderation/destinations/{destination}', [AdminModerationController::class, 'updateDestinationStatus']);
            Route::get('/admin/moderation/itineraries', [AdminModerationController::class, 'itineraries']);
            Route::get('/admin/moderation/itineraries/{itinerary}', [AdminModerationController::class, 'showItinerary']);
            Route::patch('/admin/moderation/itineraries/{itinerary}', [AdminModerationController::class, 'updateItineraryStatus']);
            Route::get('/admin/moderation/packages', [AdminModerationController::class, 'agencyPackages']);
            Route::get('/admin/moderation/packages/{package}', [AdminModerationController::class, 'showAgencyPackage']);
            Route::patch('/admin/moderation/packages/{package}', [AdminModerationController::class, 'updateAgencyPackageStatus']);
            Route::get('/admin/agency-verification', [AdminPanelApiController::class, 'agencyVerification']);
            Route::get('/admin/agency-verification/{agencyProfile}', [AdminPanelApiController::class, 'showAgencyVerification']);
            Route::patch('/admin/agency-verification/{agencyProfile}', [AdminPanelApiController::class, 'updateAgencyVerificationStatus']);
            Route::get('/admin/user-management', [AdminPanelApiController::class, 'userManagement']);
            Route::patch('/admin/user-management/{user}', [AdminPanelApiController::class, 'updateUserStatus']);
            Route::get('/admin/reports-logs', [AdminPanelApiController::class, 'reportsLogs']);
        });

        Route::middleware('role:travel_agency')->group(function (): void {
            Route::get('/agency/dashboard', AgencyDashboardController::class);
            Route::get('/agency/profile', [AgencyProfileController::class, 'show']);
            Route::patch('/agency/profile', [AgencyProfileController::class, 'update']);
            Route::get('/agency/verification', [AgencyVerificationController::class, 'show']);
            Route::post('/agency/verification', [AgencyVerificationController::class, 'store']);
            Route::get('/agency/packages', [AgencyPackageController::class, 'index']);
            Route::post('/agency/packages', [AgencyPackageController::class, 'store']);
            Route::get('/agency/packages/{package}', [AgencyPackageController::class, 'show']);
            Route::put('/agency/packages/{package}', [AgencyPackageController::class, 'update']);
        });

        Route::middleware('role:traveler')->group(function (): void {
            Route::get('/traveler/dashboard', TravelerDashboardController::class);
            Route::get('/traveler/questionnaire', [TravelerQuestionnaireController::class, 'show']);
            Route::put('/traveler/questionnaire', [TravelerQuestionnaireController::class, 'update']);
            Route::get('/traveler/destinations', [TravelerDestinationController::class, 'index']);
            Route::get('/traveler/destinations/{destination}', [TravelerDestinationController::class, 'show']);
            Route::post('/traveler/destinations/{destination}/reviews', [TravelerDestinationController::class, 'storeReview']);
            Route::get('/traveler/community-itineraries', [TravelerCommunityItineraryController::class, 'index']);
            Route::get('/traveler/community-itineraries/{itinerary}', [TravelerCommunityItineraryController::class, 'show']);
            Route::post('/traveler/community-itineraries/{itinerary}/save', [TravelerCommunityItineraryController::class, 'save']);
            Route::get('/traveler/agencies', [TravelerAgencyController::class, 'index']);
            Route::get('/traveler/agencies/{agencyProfile}', [TravelerAgencyController::class, 'show']);
            Route::post('/traveler/agencies/{agencyProfile}/contact', [TravelerAgencyController::class, 'contact']);
            Route::get('/traveler/reviews', TravelerReviewController::class);
            Route::delete('/traveler/reviews', [TravelerReviewController::class, 'destroy']);
            Route::get('/traveler/submission-status', TravelerSubmissionStatusController::class);
            Route::get('/traveler/itineraries', [TravelerItineraryController::class, 'index']);
            Route::get('/traveler/itineraries/form-meta', [TravelerItineraryController::class, 'formMeta']);
            Route::post('/traveler/itineraries', [TravelerItineraryController::class, 'store']);
            Route::get('/traveler/itineraries/{itinerary}', [TravelerItineraryController::class, 'show']);
            Route::put('/traveler/itineraries/{itinerary}', [TravelerItineraryController::class, 'update']);
            Route::delete('/traveler/itineraries/{itinerary}', [TravelerItineraryController::class, 'destroy']);
        });
    });
});
