<?php

use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    if (auth()->user()->decryption_key == null) {
        $randomString = Str::random(32);
        $hashed = Hash::make($randomString);
        User::where('id', auth()->user()->id)->update([
            'decryption_key' => $hashed,
        ]);

    } else {
            $randomString = null;
        }

        $files = auth()->user()->files()->where('subfolder_id', null)->get();
        $plan = auth()->user()->subscription;
        if ($plan == 'free') {
            $plan = 'Gratuit';
        } 
        if (!isset($_GET['order'])) {
            $order = 'created_at';
          } else {
            $order = $_GET['order'];
          }
        $subfolders = auth()->user()->subfolders()->get();
    return view('dashboard', compact('files', 'plan', 'randomString', 'order', 'subfolders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/subtest', function () {
    
    return view('subtest');
})->middleware(['auth'])->name('subtest');

Route::post('/sub', [App\Http\Controllers\SubController::class, 'sub'])->name('sub');

Route::post('/webhook', [App\Http\Controllers\WebhookController::class, 'handlewebhook'])->name('webhook');

Route::post('/upload', [App\Http\Controllers\FilesController::class, 'upload'])->name('upload');

Route::post('/download/{file}', [App\Http\Controllers\FilesController::class, 'downloadFile'])->name('download');

Route::post('/hash', [App\Http\Controllers\HashController::class, 'hash'])->name('hash');

Route::post('/newkey', [App\Http\Controllers\HashController::class, 'newKey'])->name('newkey');

Route::post('/checkkey', [App\Http\Controllers\FilesController::class, 'checkKey'])->name('checkkey');

Route::post('/delete/{file}', [App\Http\Controllers\FilesController::class, 'delete'])->name('delete');

Route::post('/delete-multiple-files', [App\Http\Controllers\FilesController::class, 'deleteMultipleFiles'])->name('delete-multiple-files');

Route::post('/download-multiple-files', [App\Http\Controllers\FilesController::class, 'downloadMultipleFiles'])->name('download-multiple-files');

Route::get('/zip', [App\Http\Controllers\FilesController::class, 'zip'])->name('zip');

Route::get('/display-decrypted-image/{file}/', [App\Http\Controllers\FilesController::class, 'displayDecryptedImage'])->name('display-decrypted-image');

Route::post('/share/{file}', [App\Http\Controllers\FilesController::class, 'share'])->name('share');

Route::post('/unshare/{file}', [App\Http\Controllers\FilesController::class, 'stopSharing'])->name('unshare');

Route::get('/sub/{plan}', [App\Http\Controllers\SubController::class, 'subshow'])->name('subshow');

Route::get('/changemethod', [App\Http\Controllers\SubController::class, 'changemethod'])->name('changemethod');

Route::post('/changemethod/change', [App\Http\Controllers\SubController::class, 'changemethodchange'])->name('changemethodchange');

Route::post('/cancel', [App\Http\Controllers\SubController::class, 'cancel'])->name('cancel');

Route::get('/changeplan', [App\Http\Controllers\SubController::class, 'changeplan'])->name('changeplan');

Route::post('/changeplanaction', [App\Http\Controllers\SubController::class, 'changeplanaction'])->name('changeplanaction');

Route::post('/deletepm', [App\Http\Controllers\SubController::class, 'deletepm'])->name('deletepm');

Route::get('/dashboard/{slug}/show', [App\Http\Controllers\FilesController::class, 'showSubfolder'])->name('subfolder');

Route::get('/dashboard/{subfolder}', [App\Http\Controllers\FilesController::class, 'redirectToSlug'])->name('redirectToSlug');

Route::post('/newsubfolder', [App\Http\Controllers\FilesController::class, 'newsubfolder'])->name('newsubfolder');

Route::post('/download-subfolder/{subfolder}', [App\Http\Controllers\FilesController::class, 'downloadSubfolder'])->name('download-subfolder');

Route::post('/delete-subfolder/{subfolder}', [App\Http\Controllers\FilesController::class, 'deleteSubfolder'])->name('delete-subfolder');

Route::post('/share-subfolder/{subfolder}', [App\Http\Controllers\FilesController::class, 'shareSubfolder'])->name('share-subfolder');

Route::post('/stop-sharing-subfolder/{subfolder}', [App\Http\Controllers\FilesController::class, 'stopSharingZip'])->name('stop-sharing-subfolder');

Route::get('/partage', function () {
    return view('partage');
})->middleware(['auth'])->name('partage');

Route::get('/key', function () {
    return view('key');
})->middleware(['auth'])->name('key');
require __DIR__.'/auth.php';