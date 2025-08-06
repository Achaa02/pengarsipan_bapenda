<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KumdagController;
use App\Http\Controllers\SekretariatController;
use App\Http\Controllers\AlamandaController;
use App\Http\Controllers\NusantaraController;
use App\Http\Controllers\PertanianController;
use App\Http\Controllers\VictoryController;
use App\Http\Controllers\PandawaController;
use App\Http\Controllers\NasionalController;



//kumdag
Route::get('/kumdag', [KumdagController::class, 'index'])->name('kumdag.index');
Route::get('/kumdag/create', [KumdagController::class, 'create'])->name('kumdag.create');
Route::post('/kumdag', [KumdagController::class, 'store'])->name('kumdag.store');
Route::get('/kumdag/{kumdag}/edit', [KumdagController::class, 'edit'])->name('kumdag.edit');
Route::put('/kumdag/{kumdag}', [KumdagController::class, 'update'])->name('kumdag.update');
Route::delete('/kumdag/{kumdag}', [KumdagController::class, 'destroy'])->name('kumdag.destroy');

//sekretariat
Route::get('/sekretariat', [SekretariatController::class, 'index'])->name('sekretariat.index');
Route::get('/sekretariat/create', [SekretariatController::class, 'create'])->name('sekretariat.create');
Route::post('/sekretariat', [SekretariatController::class, 'store'])->name('sekretariat.store');
Route::get('/sekretariat/{sekretariat}/edit', [SekretariatController::class, 'edit'])->name('sekretariat.edit');
Route::put('/sekretariat/{sekretariat}', [SekretariatController::class, 'update'])->name('sekretariat.update');
Route::delete('/sekretariat/{sekretariat}', [SekretariatController::class, 'destroy'])->name('sekretariat.destroy');

//alamanda
Route::get('/alamanda', [AlamandaController::class, 'index'])->name('alamanda.index');
Route::get('/alamanda/create', [AlamandaController::class, 'create'])->name('alamanda.create');
Route::post('/alamanda', [AlamandaController::class, 'store'])->name('alamanda.store');
Route::get('/alamanda/{alamanda}/edit', [AlamandaController::class, 'edit'])->name('alamanda.edit');
Route::put('/alamanda/{alamanda}', [AlamandaController::class, 'update'])->name('alamanda.update');
Route::delete('/alamanda/{alamanda}', [AlamandaController::class, 'destroy'])->name('alamanda.destroy');

//nusantara
Route::get('/nusantara', [NusantaraController::class, 'index'])->name('nusantara.index');
Route::get('/nusantara/create', [NusantaraController::class, 'create'])->name('nusantara.create');
Route::post('/nusantara', [NusantaraController::class, 'store'])->name('nusantara.store');
Route::get('/nusantara/{nusantara}/edit', [NusantaraController::class, 'edit'])->name('nusantara.edit');
Route::put('/nusantara/{nusantara}', [NusantaraController::class, 'update'])->name('nusantara.update');
Route::delete('/nusantara/{nusantara}', [NusantaraController::class, 'destroy'])->name('nusantara.destroy');

//pertanian
Route::get('/pertanian', [PertanianController::class, 'index'])->name('pertanian.index');
Route::get('/pertanian/create', [PertanianController::class, 'create'])->name('pertanian.create');
Route::post('/pertanian', [PertanianController::class, 'store'])->name('pertanian.store');
Route::get('/pertanian/{pertanian}/edit', [PertanianController::class, 'edit'])->name('pertanian.edit');
Route::put('/pertanian/{pertanian}', [PertanianController::class, 'update'])->name('pertanian.update');
Route::delete('/pertanian/{pertanian}', [PertanianController::class, 'destroy'])->name('pertanian.destroy');

//victory
Route::get('/victory', [VictoryController::class, 'index'])->name('victory.index');
Route::get('/victory/create', [VictoryController::class, 'create'])->name('victory.create');
Route::post('/victory', [VictoryController::class, 'store'])->name('victory.store');
Route::get('/victory/{victory}/edit', [VictoryController::class, 'edit'])->name('victory.edit');
Route::put('/victory/{victory}', [VictoryController::class, 'update'])->name('victory.update');
Route::delete('/victory/{victory}', [VictoryController::class, 'destroy'])->name('victory.destroy');

//pandawa
Route::get('/pandawa', [PandawaController::class, 'index'])->name('pandawa.index');
Route::get('/pandawa/create', [PandawaController::class, 'create'])->name('pandawa.create');
Route::post('/pandawa', [PandawaController::class, 'store'])->name('pandawa.store');
Route::get('/pandawa/{pandawa}/edit', [PandawaController::class, 'edit'])->name('pandawa.edit');
Route::put('/pandawa/{pandawa}', [PandawaController::class, 'update'])->name('pandawa.update');
Route::delete('/pandawa/{pandawa}', [PandawaController::class, 'destroy'])->name('pandawa.destroy');

//nasional
Route::get('/nasional', [NasionalController::class, 'index'])->name('nasional.index');
Route::get('/nasional/create', [NasionalController::class, 'create'])->name('nasional.create');
Route::post('/nasional', [NasionalController::class, 'store'])->name('nasional.store');
Route::get('/nasional/{nasional}/edit', [NasionalController::class, 'edit'])->name('nasional.edit');
Route::put('/nasional/{nasional}', [NasionalController::class, 'update'])->name('nasional.update');
Route::delete('/nasional/{nasional}', [NasionalController::class, 'destroy'])->name('nasional.destroy');