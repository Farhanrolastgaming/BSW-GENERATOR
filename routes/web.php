<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MassPublishController;
use App\Http\Controllers\WordpressSiteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active.activation'])
    ->name('dashboard');

// Rute Aktivasi Akun Tim Internal
Route::middleware('auth')->group(function () {
    Route::get('/activate', [\App\Http\Controllers\ActivationController::class, 'showForm'])->name('activation.form');
    Route::post('/activate', [\App\Http\Controllers\ActivationController::class, 'activate'])->name('activation.submit');
});

// BSW Real-Time Public Tracker Endpoints (Zero-Fake Data Engine)
Route::match(['get', 'post', 'options'], '/bsw-tracker/record', [\App\Http\Controllers\SeoPortalController::class, 'recordTrackerVisit'])->name('seo.tracker.record');
Route::get('/bsw-tracker.js', [\App\Http\Controllers\SeoPortalController::class, 'serveTrackerScript'])->name('seo.tracker.script');
Route::get('/bsw-tracker/pixel.png', [\App\Http\Controllers\SeoPortalController::class, 'recordTrackerPixel'])->name('seo.tracker.pixel');
Route::get('/bsw-tracker/visit', [\App\Http\Controllers\SeoPortalController::class, 'visitLivePost'])->name('seo.tracker.visit_link');
Route::get('/blogger/callback', [\App\Http\Controllers\BloggerController::class, 'handleCallback'])->name('blogger.callback');

Route::middleware(['auth', 'active.activation'])->group(function () {
    // Wordpress Sites
    Route::get('wordpress-sites/analytics', [WordpressSiteController::class, 'analyticsIndex'])->name('wordpress-sites.analytics.index');
    Route::get('wordpress-sites/{wordpress_site}/analytics', [WordpressSiteController::class, 'analytics'])->name('wordpress-sites.analytics');
    Route::resource('wordpress-sites', WordpressSiteController::class)->except(['show']);
    Route::post('wordpress-sites/{wordpress_site}/test', [WordpressSiteController::class, 'testConnection'])->name('wordpress-sites.test');
    Route::post('wordpress-sites/{wordpress_site}/install-views-plugin', [WordpressSiteController::class, 'installViewsPlugin'])->name('wordpress-sites.install-views-plugin');
    Route::get('wordpress-sites/{wordpress_site}/media-library', [WordpressSiteController::class, 'mediaLibrary'])->name('wordpress-sites.media-library');

    // Google Blogger Sites
    Route::get('blogger/connect', [\App\Http\Controllers\BloggerController::class, 'redirectToGoogle'])->name('blogger.connect');
    Route::get('blogger/{blogger_site}/analytics', [\App\Http\Controllers\BloggerController::class, 'analytics'])->name('blogger.analytics');
    Route::post('blogger/{blogger_site}/sync', [\App\Http\Controllers\BloggerController::class, 'sync'])->name('blogger.sync');
    Route::delete('blogger/{blogger_site}', [\App\Http\Controllers\BloggerController::class, 'destroy'])->name('blogger.destroy');

    // Articles
    Route::get('articles/check-keyphrase', [ArticleController::class, 'checkKeyphrase'])->name('articles.check-keyphrase');
    Route::resource('articles', ArticleController::class)->except(['show']);
    Route::post('articles/bulk-delete', [ArticleController::class, 'bulkDestroy'])->name('articles.bulk-destroy');
    Route::post('articles/generate', [ArticleController::class, 'generate'])->name('articles.generate');
    Route::post('articles/multi-generate', [ArticleController::class, 'multiGenerate'])->name('articles.multi-generate');
    Route::get('articles/multi-preview', [ArticleController::class, 'multiPreview'])->name('articles.multi-preview');
    Route::post('articles/multi-confirm-publish', [ArticleController::class, 'multiConfirmPublish'])->name('articles.multi-confirm-publish');
    Route::post('articles/{article}/upload-image', [ArticleController::class, 'uploadImageAjax'])->name('articles.upload-image-ajax');
    Route::post('articles/{article}/set-image-url', [ArticleController::class, 'setImageUrlAjax'])->name('articles.set-image-url-ajax');
    Route::post('articles/{article}/remove-image', [ArticleController::class, 'removeImageAjax'])->name('articles.remove-image-ajax');

    // Mass Publish
    Route::get('mass-publish/{article}', [MassPublishController::class, 'create'])->name('mass-publish.create');
    Route::post('mass-publish/{article}', [MassPublishController::class, 'publish'])->name('mass-publish.publish');
    Route::get('mass-publish/{article}/status', [MassPublishController::class, 'status'])->name('mass-publish.status');

    // BSW SEO Client Portal & Monitoring Routes
    Route::prefix('seo')->name('seo.')->group(function () {
        Route::get('/traffic', [\App\Http\Controllers\SeoPortalController::class, 'traffic'])->name('traffic');
        Route::post('/traffic', [\App\Http\Controllers\SeoPortalController::class, 'storeTraffic'])->name('traffic.store');
        Route::post('/traffic/sync-views', [\App\Http\Controllers\SeoPortalController::class, 'syncArticleViews'])->name('traffic.sync_views');

        Route::get('/keywords', [\App\Http\Controllers\SeoPortalController::class, 'keywords'])->name('keywords');
        Route::post('/keywords', [\App\Http\Controllers\SeoPortalController::class, 'storeKeyword'])->name('keywords.store');
        Route::post('/keywords/{keyword}/ranking', [\App\Http\Controllers\SeoPortalController::class, 'storeKeywordRank'])->name('keywords.ranking.store');
        Route::delete('/keywords/{keyword}', [\App\Http\Controllers\SeoPortalController::class, 'deleteKeyword'])->name('keywords.destroy');

        // Google Search Console Integration Routes
        Route::post('/sites/{site}/gsc-settings', [\App\Http\Controllers\SeoPortalController::class, 'saveGscSettings'])->name('sites.gsc.settings');
        Route::post('/sites/{site}/gsc-sync', [\App\Http\Controllers\SeoPortalController::class, 'syncGscKeywords'])->name('sites.gsc.sync');
        Route::delete('/sites/{site}/gsc-disconnect', [\App\Http\Controllers\SeoPortalController::class, 'disconnectGsc'])->name('sites.gsc.disconnect');

        Route::post('/sites/{site}/sync', [\App\Http\Controllers\SeoPortalController::class, 'syncWp'])->name('sites.sync');
        Route::get('/sites/{site}/tracker-plugin', [\App\Http\Controllers\SeoPortalController::class, 'downloadTrackerPlugin'])->name('sites.tracker_plugin');
        Route::post('/blogger/{bloggerSite}/sync', [\App\Http\Controllers\SeoPortalController::class, 'syncBlogger'])->name('blogger.sync');

        Route::get('/reports', [\App\Http\Controllers\SeoPortalController::class, 'reports'])->name('reports');
        Route::get('/reports/pdf', [\App\Http\Controllers\SeoPortalController::class, 'downloadPdf'])->name('reports.pdf');
        Route::get('/reports/csv', [\App\Http\Controllers\SeoPortalController::class, 'downloadCsv'])->name('reports.csv');
        Route::patch('/reports/post-page/{wpPost}', [\App\Http\Controllers\SeoPortalController::class, 'updateReportPostPage'])->name('reports.update-page');
        Route::post('/reports/post-page/{wpPost}/auto-check', [\App\Http\Controllers\SeoPortalController::class, 'autoCheckReportPostPage'])->name('reports.auto-check');
    });


    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('users.index');
        Route::post('/users', [\App\Http\Controllers\AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/sites/{site}/ping', [\App\Http\Controllers\AdminController::class, 'pingSite'])->name('sites.ping');

        // WordPress Connection Radar
        Route::get('/radar', [\App\Http\Controllers\AdminController::class, 'radar'])->name('radar.index');
        Route::post('/radar/ping-all', [\App\Http\Controllers\AdminController::class, 'pingAllSites'])->name('radar.ping-all');

        // System Logs (Activity & REST API Error Logs)
        Route::get('/logs', [\App\Http\Controllers\AdminController::class, 'logs'])->name('logs.index');
        Route::delete('/logs/clear', [\App\Http\Controllers\AdminController::class, 'clearLogs'])->name('logs.clear');

        // Content Tracking & CSV/XLSX Export
        Route::get('/content-tracking', [\App\Http\Controllers\AdminController::class, 'contentTracking'])->name('content-tracking.index');
        Route::match(['get', 'post'], '/content-tracking/export', [\App\Http\Controllers\AdminController::class, 'exportContentTracking'])->name('content-tracking.export');
        Route::match(['get', 'post'], '/content-tracking/export-xlsx', [\App\Http\Controllers\AdminController::class, 'exportContentTrackingXlsx'])->name('content-tracking.export-xlsx');

        // Kode Aktivasi Tim Internal (Lisensi Karyawan)
        Route::get('/activation-codes', [\App\Http\Controllers\AdminController::class, 'activationCodesIndex'])->name('activation-codes.index');
        Route::post('/activation-codes', [\App\Http\Controllers\AdminController::class, 'storeActivationCode'])->name('activation-codes.store');
        Route::post('/activation-codes/{activation_code}/revoke', [\App\Http\Controllers\AdminController::class, 'revokeActivationCode'])->name('activation-codes.revoke');
        Route::post('/activation-codes/{activation_code}/restore', [\App\Http\Controllers\AdminController::class, 'restoreActivationCode'])->name('activation-codes.restore');
        Route::delete('/activation-codes/{activation_code}', [\App\Http\Controllers\AdminController::class, 'destroyActivationCode'])->name('activation-codes.destroy');

        // Security Guard (Domain & IP Blacklist + SSRF Guard)
        Route::get('/security-guard', [\App\Http\Controllers\AdminController::class, 'securityGuardIndex'])->name('security-guard.index');
        Route::post('/security-guard', [\App\Http\Controllers\AdminController::class, 'storeBlacklist'])->name('security-guard.store');
        Route::post('/security-guard/blacklist-site', [\App\Http\Controllers\AdminController::class, 'blacklistConnectedSite'])->name('security-guard.blacklist-site');
        Route::delete('/security-guard/{blacklist}', [\App\Http\Controllers\AdminController::class, 'destroyBlacklist'])->name('security-guard.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
