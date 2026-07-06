 <?php

 use App\Http\Controllers\api\AuthController;
 use App\Http\Controllers\api\PostApiController;


// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\CommentController;
// use App\Http\Controllers\PostController;
// use App\Http\Controllers\TagController;

// //rest api => restfull api =>http standards
// //request types (get , post , put , patch , delete)
// //response (200 , 201 , 404 , 204 , 500 , 400)

Route::prefix('auth')->group(function (){
    Route::post('login' , [AuthController::class , 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me' , [AuthController::class , 'me']);
        Route::post('logout' , [AuthController::class , 'logout']);
        Route::post('refresh' , [AuthController::class , 'refresh']);
    });
});
Route::apiResource('post' , PostApiController::class);


