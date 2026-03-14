<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArriveController;

Route::post('/arrive_register', [ArriveController::class, 'register']);
Route::post('/arrive_login', [ArriveController::class, 'login']);
Route::post('/save_mood', [ArriveController::class, 'save_mood']);
Route::post('/save_journal', [ArriveController::class, 'save_journal']);
Route::post('get_home_data', [ArriveController::class, 'get_home_data']);
Route::post('save_detailed_journal', [ArriveController::class, 'save_detailed_journal']);
Route::post('get_tags', [ArriveController::class, 'get_tags']);
Route::post('save_advanced_mood', [ArriveController::class, 'save_advanced_mood']);
Route::get('get_mood_colors', [ArriveController::class, 'get_mood_colors']);
Route::post('save_detailed_entry', [ArriveController::class, 'save_detailed_entry']);
Route::post('get_mood_analytics', [ArriveController::class, 'get_mood_analytics']);
Route::post('get_user_stats', [ArriveController::class, 'get_user_stats']);
Route::post('get_home_page', [ArriveController::class, 'get_home_page']);
Route::get('get_inspiration_feed', [ArriveController::class, 'get_inspiration_feed']);
Route::get('get_community_feed', [ArriveController::class, 'get_community_feed']);
Route::post('get_article_details', [ArriveController::class, 'get_article_details']);
Route::post('toggle_bookmark', [ArriveController::class, 'toggle_bookmark']);
Route::get('get_therapy_data', [ArriveController::class, 'get_therapy_data']);
Route::post('search_doctors', [ArriveController::class, 'search_doctors']);
Route::post('book_appointment', [ArriveController::class, 'book_appointment']);
Route::post('get_doctor_profile', [ArriveController::class, 'get_doctor_profile']);
Route::get('get_chat_list', [ArriveController::class, 'get_chat_list']);
Route::post('confirm_appointment', [ArriveController::class, 'confirm_appointment']);
Route::post('get_profile', [ArriveController::class, 'get_profile']);
Route::post('update_profile', [ArriveController::class, 'update_profile']);
Route::post('update_settings', [ArriveController::class, 'update_settings']);
Route::get('get_faqs', [ArriveController::class, 'get_faqs']);
Route::post('logout', [ArriveController::class, 'logout']);
Route::get('get_contact_links', [ArriveController::class, 'get_contact_links']);