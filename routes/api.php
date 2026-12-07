<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileUserController;
use App\Http\Controllers\Api\Sa7sa7Controller;
use App\Http\Controllers\Api\WhatsBotFlowController;
use Illuminate\Support\Facades\Route;

Route::post('/whatsapp/flow-handler', [WhatsBotFlowController::class, 'handle']);

Route::prefix('auth')->controller(AuthController::class)->group(function (): void {
    Route::post('/register', 'register');
    Route::post('/verify-otp', 'verifyOtp');
    Route::post('/resend-otp', 'resendOtp')->middleware('throttle:5,1');
    Route::post('/login', 'login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', 'logout');
        Route::get('/me', 'me');
    });
});

Route::middleware('auth:sanctum')->controller(ProfileUserController::class)->group(function (): void {
    Route::get('/profile-user', 'show');
    Route::match(['post', 'put', 'patch'], '/profile-user', 'update');
    Route::delete('/profile-user/photo', 'destroyPhoto');
});

Route::controller(Sa7sa7Controller::class)->middleware('api.cache.public')->group(function (): void {
    Route::get('/home', 'home');
    Route::get('/home/hero', 'homeHero');
    Route::get('/home/modules-hub', 'homeModulesHub');
    Route::get('/home/modules-showcase', 'homeModulesShowcase');
    Route::get('/home/modules-showcase/{tabKey}', 'homeModulesShowcaseTab');
    Route::get('/home/workflow-sync', 'homeWorkflowSync');
    Route::get('/home/workflow-sync/{flowKey}', 'homeWorkflowSyncFlow');
    Route::get('/home/sectors-showcase', 'homeSectorsShowcase');
    Route::get('/home/sectors-showcase/{sectorKey}', 'homeSectorsShowcaseItem');
    Route::get('/home/why-sa7sa7', 'homeWhySa7sa7');
    Route::get('/home/tech-security', 'homeTechSecurity');
    Route::get('/advantages/hero', 'advantagesHero');
    Route::get('/advantages/units', 'advantagesUnits');
    Route::get('/advantages/units/{unitKey}', 'advantagesUnit');
    Route::get('/advantages/units-linkage', 'advantagesUnitsLinkage');
    Route::get('/advantages/general-features', 'advantagesGeneralFeatures');
    Route::get('/pages/{slug}', 'page');

    Route::get('/modules', 'modules');
    Route::get('/modules/{slug}', 'module');

    Route::get('/features', 'features');
    Route::get('/solutions/hero', 'solutionsHero');
    Route::get('/solutions/by-activity', 'solutionsByActivity');
    Route::get('/solutions/by-activity/{activityKey}', 'solutionsByActivityItem');
    Route::get('/solutions/cta', 'solutionsCta');
    Route::get('/solutions', 'solutions');
    Route::get('/sectors/hero', 'sectorsHero');
    Route::get('/sectors/served', 'sectorsServed');
    Route::get('/sectors/served/{sectorKey}', 'sectorsServedItem');
    Route::get('/sectors/details', 'sectorsDetails');
    Route::get('/sectors/details/{sectorKey}', 'sectorsDetailsItem');
    Route::get('/sectors/cta', 'sectorsCta');
    Route::get('/sectors', 'sectors');
    Route::get('/pricing/hero', 'pricingHero');
    Route::get('/pricing/plans', 'pricingPagePlans');
    Route::get('/pricing/plans/{planKey}', 'pricingPagePlanItem');
    Route::get('/pricing/comparison', 'pricingComparison');
    Route::get('/pricing/faq', 'pricingFaq');
    Route::get('/pricing/cta', 'pricingCta');
    Route::get('/pricing-plans', 'pricingPlans');
    Route::get('/explain/hero', 'explainHero');
    Route::get('/explain/topics', 'explainTopics');
    Route::get('/explain/topics/{topicKey}', 'explainTopicItem');
    Route::get('/about/hero', 'aboutHero');
    Route::get('/about/our-story', 'aboutOurStory');
    Route::get('/about/our-vision', 'aboutOurVision');
    Route::get('/about/our-mission', 'aboutOurMission');
    Route::get('/about/values', 'aboutValues');
    Route::get('/about/cta', 'aboutCta');
    Route::get('/contact/hero', 'contactHero');
    Route::get('/contact/inquiry', 'contactInquiry');
    Route::post('/contact/inquiry', 'storeContactInquiry');
    Route::get('/contact/cta', 'contactCta');
    Route::get('/tutorials', 'tutorials');
    Route::get('/settings', 'settings');

    Route::post('/contact-messages', 'storeContactMessage')
        ->middleware('throttle:10,1');

    // Comments & Reviews
    Route::get('/comments', 'comments');
    Route::post('/comments', 'storeComment')->middleware('auth:sanctum');
    Route::get('/reviews', 'reviews');
    Route::post('/reviews', 'storeReview')->middleware('auth:sanctum');
});
