<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DataPageController;
use App\Http\Controllers\DataSensorController;
use App\Http\Controllers\DataUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\LoginUserController;
use App\Http\Controllers\MapsController;
use App\Http\Controllers\ProfileUserController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\MqttController;
use App\Http\Controllers\SensorController;
// use App\Http\Controllers\Auth\LoginUserController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Profiler\Profile;


/*
    |--------------------------------------------------------------------------
    | Web Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider and all of them will
    | be assigned to the "web" middleware group. Make something great!
    |
    */

//Route::get('/', function () {
//  return view('welcome');
//});

Route::get('/', [HomeController::class, 'index']);
// Route::get('/halamanpilih', [HalamanPilihController::class, 'index'])->name('halaman_pilih');
Route::get('/user/login', [LoginUserController::class, 'index'])->name('user.login');
Route::post('/user/login', [LoginUserController::class, 'login'])->name('user.login.submit');
Route::post('/user/logout', [LoginUserController::class, 'logout'])->name('user.logout');

Route::get('/admin/login', [LoginAdminController::class, 'index'])->name('admin.login');
Route::post('/admin/login-proses', [LoginAdminController::class, 'login_proses'])->name('login-proses');
Route::post('/admin/logout', [LoginAdminController::class, 'logout'])->name('admin.logout');

// Route::get('/user/dashboard', [DashboardUserController::class, 'index'])->name('user.dashboard');
Route::get('/user/profile', [ProfileUserController::class, 'index'])->name('user.profile');
Route::get('/user/profile', [ProfileUserController::class, 'show'])->name('user.profile');

Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/datasensor', [DataSensorController::class, 'index'])->name('admin.datasensor');
Route::get('/admin/datasensor/api', [DataSensorController::class, 'getAllSensorData'])->name('admin.datasensor.api');
Route::get('/admin/datasensor/pdf', [DataSensorController::class, 'cetakPDFsensors'])->name('admin.datasensor.pdf');

// Route::post('/admin/datasensor', [DataSensorController::class, 'store'])->name('admin.datasensor.store');

Route::get('/admin/datauser', [DataUserController::class, 'index'])->name('admin.datauser');
Route::get('/admin/datauser/api', [DataUserController::class, 'getUserData'])->name('admin.datauser.api');

Route::get('/admin/registeruser', [RegisterUserController::class, 'index'])->name('admin.registeruser');
Route::post('/admin/registeruser', [RegisterUserController::class, 'store'])->name('admin.storeuser');
Route::get('/admin/datauser/pdf', [DataUserController::class, 'cetakPDFusers'])->name('admin.datauser.pdf');

Route::put('/admin/edit/{id}', [DataUserController::class, 'updateUser'])->name('admin.update');
Route::get('/admin/user/{id}/edit', [DataUserController::class, 'editUser'])->name('admin.edit.form');
Route::delete('/admin/delete/{id}', [DataUserController::class, 'deleteUser'])->name('admin.delete');
// Route::get('/admin/edit/{id}', [DataUserController::class, 'editUser'])->name('admin.edit'); // Dihapus

// Route::get('/maps', [MapsController::class, 'index'])->name('maps.index');
Route::post('/maps/search', [MapsController::class, 'searchLocation'])->name('maps.search');
Route::get('/admin/maps', [MapsController::class, 'index'])->name('admin.maps');
Route::get('/homepage', [HomePageController::class, 'index'])->name('homepage');
Route::get('/aboutus', [AboutUsController::class, 'index'])->name('aboutus');
Route::get('/datapage', [DataPageController::class, 'index'])->name('datapage');

Route::get('/mqtt/connect', [MqttController::class, 'connectAndSubscribe']);
Route::post('/mqtt/publish/{id}', [MqttController::class, 'publishMessage']);
Route::post('/mqtt/publish', [MqttController::class, 'publishMessageForUser']);
// Route::post('/mqtt/publish', [MqttController::class, 'publishMessage']);

Route::get('/api/sensor/{sensorId}', [MqttController::class, 'getSensorStatus']);
Route::get('/api/status', [SensorController::class, 'getSensorStatus']);
// Route::get('/user/dashboard', function () {
//     return view('user.dashboard');
// });

Route::get('/api/user-sensor-id', [SensorController::class, 'getSensorIdForUser']);
Route::get('/api/sensor-status', [SensorController::class, 'getSensorStatus']);
Route::get('/api/sensor-status/{sensorId}', [SensorController::class, 'getSensorStatus']);
Route::get('/api/user-sensor-status/{userId}', [SensorController::class, 'getUserSensorStatus']);
