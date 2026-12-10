<?php

use App\Http\Controllers\EmojiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\AssignVisitorId;
use App\Http\Middleware\BlockBot;
use App\Http\Middleware\CheckIp;
use App\Http\Middleware\Logger;
use App\Http\Middleware\StripEmptyParams;
use Illuminate\Support\Facades\Route;

Route::domain(config('app.url'))
    ->group(function () {
        Route::name('pages.')->group(function () {
            Route::get('/', [PageController::class, 'index'])
                ->middleware([AssignVisitorId::class, StripEmptyParams::class, CheckIp::class, Logger::class])
                ->name('index');
            Route::get('/api', [PageController::class, 'api'])->name('api');
            Route::get('/events', [EventController::class, 'index'])->name('events.index');
            Route::get('events/{event:slug}', [EventController::class, 'show'])->name('event');
            Route::get('emojis/{emoji:slug}', [EmojiController::class, 'show'])->name('emoji');
        });
        Route::post('emojis/{emoji:id}/increment', [EmojiController::class, 'increment'])
            ->middleware([AssignVisitorId::class, BlockBot::class, 'throttle:increment'])
            ->name('emojis.increment');
        Route::post('history/clear', [HistoryController::class, 'clear'])->name('history.clear');

        // SITEMAPS
        Route::controller(SitemapController::class)
            ->name('sitemap.')
            ->prefix('sitemaps')
            ->group(function () {
                Route::get('/emojis.xml', 'emojis')->name('emojis');
                Route::get('/events.xml', 'events')->name('events');
            });
    }
    );
