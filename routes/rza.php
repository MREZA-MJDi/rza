<?php
use Illuminate\Support\Facades\Route;
Route::prefix('{locale}')->where(['locale'=>'en|fa'])->group(function(){
 Route::get('/portfolio', function(string $locale){app()->setLocale($locale);return view('portfolio.index');})->name('rza.portfolio');
 Route::get('/{room?}', function(string $locale,string $room='hall'){app()->setLocale($locale);return view('house.index',compact('room'));})->where('room','hall|workshop|apothecary|observatory|study|post')->name('rza.room');
});
