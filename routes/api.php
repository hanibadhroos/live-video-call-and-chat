<?php

use App\Events\NewMessage;
use App\Events\WebRTCSignal;
use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/send-messages', function(Request $request){
    $request->validate([
        'messages'=>'required||string'
    ]);
    broadcast(new NewMessage($request->messages))->toOthers();
    return response()->json(['status'=>'sent']);
});

Route::middleware('auth:sanctum')->post('/signal', function (Request $request) {
    broadcast(new WebRTCSignal(
        $request->receiver_id,
        $request->type,
        $request->signal_data
    ))->toOthers();

    return response()->json(['sent' => true]);
});

Route::get('/online-users',function(Request $request){
    $online_users = User::where('status', 'online')->count();
    return response()->json($online_users, 201);

});

Route::get('/get-random-user', function(){
    $user = Auth::guard('auth:sanctum')->user();
    $randomUser = User::where('status','online')
    ->where('id','!=' ,$user->id)
    ->inRandomOrder()
    ->first();

        if (!$randomUser) {
        return response()->json(['message' => 'No online users found'], 404);
    }
    echo $randomUser; exit;
    return response()->json($randomUser);

})->middleware('auth:sanctum');

Route::get('/getUser',[AuthController::class, 'getUser'])->middleware('auth:sanctum');
Route::post('/register',[AuthController::class,'register']);

Route::post('/login',[AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout',[AuthController::class,'logout']);

