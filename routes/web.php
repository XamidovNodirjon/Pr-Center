<?php

use App\Models\Slider;

Route::get('/', function () {
    $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();
    $teamMembers = \App\Models\TeamMember::orderBy('sort_order')->get();
    $news = \App\Models\News::latest('published_at')->take(4)->get();
    $announcements = \App\Models\Announcement::latest('published_at')->take(4)->get();
    $categories = \App\Models\Category::all(); // Or limit if needed
    $statistics = \App\Models\Statistic::all();
    return view('welcome', compact('sliders', 'teamMembers', 'news', 'announcements', 'categories', 'statistics'));
});

Route::get('/announcements', function () {
    $announcements = \App\Models\Announcement::latest('published_at')->paginate(12);
    return view('announcements', compact('announcements'));
});

Route::get('/announcements/{id}', function ($id) {
    $announcement = \App\Models\Announcement::findOrFail($id);
    return view('announcements.show', compact('announcement'));
});

Route::get('/leadership', function () {
    $teamMembers = \App\Models\TeamMember::where('type', 'leadership')->orderBy('sort_order')->get();
    return view('leadership', compact('teamMembers'));
});

Route::get('/staff', function () {
    $staffMembers = \App\Models\TeamMember::where('type', 'staff')->orderBy('sort_order')->get();
    return view('staff', compact('staffMembers'));
});

Route::get('/news', function () {
    $mainNews = \App\Models\News::where('is_main', true)->latest('published_at')->get();
    $otherNews = \App\Models\News::where('is_main', false)->latest('published_at')->paginate(12);
    return view('news', compact('mainNews', 'otherNews'));
});

Route::get('/news/{id}', function ($id) {
    $news = \App\Models\News::findOrFail($id);
    $news->increment('views_count');
    return view('news.show', compact('news'));
});

Route::get('/vacancies', function () {
    $vacancies = \App\Models\Vacancy::where('is_active', true)->orderBy('created_at', 'desc')->paginate(20);
    return view('vacancies.index', compact('vacancies'));
});

Route::get('/vacancies/{slug}', function ($slug) {
    $vacancy = \App\Models\Vacancy::where('slug', $slug)->where('is_active', true)->firstOrFail();
    return view('vacancies.show', compact('vacancy'));
});

Route::get('/projects', [\App\Http\Controllers\ProjectController::class, 'index']);

Route::get('/lang/{locale}', [\App\Http\Controllers\LocaleController::class, 'setLocale'])->name('locale.switch');

Route::get('/contacts', function () {
    return view('contacts');
});

Route::post('/applications', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('applications.store');
