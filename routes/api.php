<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LogicielController;
use App\Http\Controllers\MaterielController;
use App\Http\Controllers\AbonnementController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\AchatClientController;
use App\Http\Controllers\PackMaterielController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\ConcurrentController;
use App\Http\Controllers\AbonnementClientController;
use App\Http\Controllers\HistoriqueAbonnementController;
use App\Http\Controllers\AvisClientController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::apiResource('clients', ClientController::class);
Route::apiResource('logiciels', LogicielController::class);
Route::apiResource('materiels', MaterielController::class);
Route::apiResource('abonnements', AbonnementController::class);
Route::apiResource('packs', PackController::class);
Route::apiResource('achats', AchatClientController::class);
Route::apiResource('pack-materiels', PackMaterielController::class);
Route::apiResource('projets', ProjetController::class);
Route::apiResource('concurrents', ConcurrentController::class);
Route::get('abonnement-clients', [AbonnementClientController::class, 'index']);
Route::get('abonnement-clients/{id_client}', [AbonnementClientController::class, 'show']);
Route::post('abonnement-clients', [AbonnementClientController::class, 'store']);

Route::put('abonnement-clients/{id_client}/{id_abonnement}',
    [AbonnementClientController::class, 'update']);

Route::delete('abonnement-clients/{id_client}/{id_abonnement}',
    [AbonnementClientController::class, 'destroy']);

Route::apiResource('historique-abonnements', HistoriqueAbonnementController::class);
Route::apiResource('avis-clients', AvisClientController::class);

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
