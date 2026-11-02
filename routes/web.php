<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Support\Localized;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/locale/{locale}', LocaleController::class)
    ->whereIn('locale', array_keys(Localized::locales()))
    ->name('locale.switch');

Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
Route::get('/news/{post}', [NewsController::class, 'show'])->name('news.show');
Route::get('/album/{album}', [AlbumController::class, 'show'])->name('albums.show');

// Builder pages live at /{slug}. The admin path and other reserved words never match, so the
// admin panel keeps working even though this catch-all is a single path segment.
$reservedSlugs = collect([...config('admin.reserved_slugs'), config('admin.path')])
    ->reject(fn (string $slug): bool => $slug === 'home')
    ->map(fn (string $slug): string => preg_quote($slug, '/'))
    ->implode('|');

Route::get('/{page}', [PageController::class, 'show'])
    ->where('page', "(?!(?:{$reservedSlugs})$)[a-z0-9]+(?:-[a-z0-9]+)*")
    ->name('pages.show');
