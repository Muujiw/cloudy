<?php

namespace App\Http\Controllers;
use App\Models\shared_files;
use App\Models\Subfolders;
use App\Models\User;
use App\Models\Files;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use ZipArchive;

class FilesController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function getdirectorysize($dir)
    {
        $size = 0;

        foreach (glob(rtrim($dir, '/') . '/*', GLOB_NOSORT) as $each) {
            $size += is_file($each) ? filesize($each) : $this->getdirectorysize($each);
        }

        return $size;
    }
    public function upload(Request $request)
    {
        $user = auth()->user();

        $subfolder = $request->input('subfolder');

        $files = $request->file('files');

        $hashorno = $request->input('chiffrer');

        $hashedpassword = $request->input('key');

        $userDirectory = base_path('storage/app/files/' . $user->name);

        $dir = $userDirectory;

        if ($files == null) {
            return redirect()->back();
        }

        if ($hashorno == '1') {

            
            

        foreach ($files as $file) {

            

        
        

        if ($file->isValid()) {
            if ($user->used_storage + $file->getSize() > $user->max_storage) {
                return redirect()->back()->with('error', 'La taille de vos fichiers dépasse votre limite de stockage');
            }
            $content = file_get_contents($file->path());
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('AES-256-CBC'));

            $ivToStore = substr($iv, 0, 16);

            $ivToStoreBase64 = base64_encode($ivToStore);

            $encryptedContent = openssl_encrypt($content, 'AES-256-CBC', $hashedpassword, 0, $iv);

            $fileName =  $file->getClientOriginalName() . '.' .
                $file->getClientOriginalExtension();
            $file->getClientOriginalExtension();

            
      

            $path = 'files' . DIRECTORY_SEPARATOR . $user->name . DIRECTORY_SEPARATOR . $fileName;

            
            if ($subfolder == null) {
            Files::create([
                'user_id' => $user->id,
                'name' => $fileName,
                'path' => $path,
                'iv' => $ivToStoreBase64,
                'size' => $file->getSize(),
                'type' => $file->getMimeType(),
                'encryption_key' => Hash::make($hashedpassword),
                'subfolder_id' => NULL,
            ]);
            Storage::put($path, $encryptedContent);
            } else {
                $subfolderfind = Subfolders::where('id', $subfolder)->first();
                Files::create([
                    'user_id' => $user->id,
                    'name' => $fileName,
                    'path' => 'files' . DIRECTORY_SEPARATOR . $user->name . DIRECTORY_SEPARATOR . $subfolderfind->path . DIRECTORY_SEPARATOR . $fileName,
                    'iv' => $ivToStoreBase64,
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                    'encryption_key' => Hash::make($hashedpassword),
                    'subfolder_id' => $subfolderfind->id,
                ]);
                Storage::put('files/' . $user->name . DIRECTORY_SEPARATOR . $subfolderfind->path . DIRECTORY_SEPARATOR . $fileName, $encryptedContent);
            }

                $size = $this->getdirectorysize($dir);

                $getdirectorysize = $size;
                


                $user->used_storage = $getdirectorysize;

                $user->save();

                



        } else {
            
            exit('File is not valid');
        }
    } 
    if ($user->used_storage > $user->max_storage) {
        $user->notify(new \App\Notifications\OverStorage($user));
        $user->warned_at = now();
        $user->save();
    }
    return redirect()->back();
    } else {
        foreach ($files as $file) {

            

        
        

            if ($file->isValid()) {
                if ($user->used_storage + $file->getSize() > $user->max_storage) {
                    return redirect()->back()->with('error', 'La limite de stockage est atteinte !');
                }
                $content = file_get_contents($file->path());
    
    
    
    
                $fileName =  $file->getClientOriginalName() . '.' .
                    $file->getClientOriginalExtension();
                $file->getClientOriginalExtension();
    
                $userDirectory = base_path('storage/app/files/' . $user->name);
    
                $path = 'files' . DIRECTORY_SEPARATOR . $user->name . DIRECTORY_SEPARATOR . $fileName;
                $checkname = Files::where('name', $fileName)->where('user_id', $user->id)->first();

                if ($checkname) {
                    $fileName =  $file->getClientOriginalName() . '1';                    

                }
                    
                
                if ($subfolder == null) {
                Files::create([
                    'user_id' => $user->id,
                    'name' => $fileName,
                    'path' => $path,
                    'iv' => '0',
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                    'encryption_key' => '0',
                    'subfolder_id' => NULL,
                ]);
                Storage::put($path, $content);
            } else {
                $subfolderfind = Subfolders::where('id', $subfolder)->first();
                Files::create([
                    'user_id' => $user->id,
                    'name' => $fileName,
                    'path' => 'files' . DIRECTORY_SEPARATOR . $user->name . DIRECTORY_SEPARATOR . $subfolderfind->path . DIRECTORY_SEPARATOR . $fileName,
                    'iv' => '0',
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                    'encryption_key' => '0',
                    'subfolder_id' => $subfolderfind->id,
                ]);
                Storage::put('files/' . $user->name . DIRECTORY_SEPARATOR . $subfolderfind->path . DIRECTORY_SEPARATOR . $fileName, $content);
            }
    
    
                User::where('id', $user->id)->update([
                    'used_storage' => $user->used_storage + $file->getSize(),
                ]);
                
            
                $dir = $userDirectory;

                

               
                $size = $this->getdirectorysize($dir);

                $getdirectorysize = $size;
                


                $user->used_storage = $getdirectorysize;

                $user->save();
    
    
    
            } else {
                exit('File is not valid');
            }
        }
        if ($user->used_storage > $user->max_storage) {
            $user->notify(new \App\Notifications\OverStorage($user));
            $user->warned_at = now();
            $user->save();
        }
        
        return redirect()->back();
    }
    }

    public function downloadFile(Files $file, Request $request)
{
    
    $file = Files::findOrfail($file->id);

    $user = auth()->user();

    if ($user->id != $file->user_id) {
        return response()->json(403);
    }

    if ($file->encryption_key == '0') {
        $headers = [
            'Content-Type' => $file->type,
            'Content-Disposition' => 'attachment; filename="' . $file->name . '"',
        ];

        return response()->streamDownload(function () use ($file) {
            echo Storage::get($file->path);
        }, $file->name, $headers);
    }

    $hashedpassword = $request->input('key');
    

    $encryptedContent = Storage::get($file->path);

    $ivToUse = base64_decode($file->iv);

    


    if (!Hash::check($hashedpassword, $file->encryption_key)) {
        return response()->json([
            'message' => 'Wrong key',
        ], 400);
    }

    $decryptedContent = openssl_decrypt($encryptedContent, 'AES-256-CBC', $hashedpassword, 0, $ivToUse);

    $headers = [
        'Content-Type' => $file->type,
        'Content-Disposition' => 'attachment; filename="' . $file->name . '"',
    ];

    return response()->streamDownload(function () use ($decryptedContent) {
        echo $decryptedContent;
    }, $file->name, $headers);
}



public function checkKey(Request $request)
{
    $user = auth()->user();

    $hashedpassword = $request->input('key');
    $file = $request->input('file');

    $fileid = Files::where('id', $file)->first();

    if ($user->id != $fileid->user_id) {
        return response()->json(403);
    }

    if (!Hash::check($hashedpassword, $fileid->encryption_key)) {
        return response()->json([
            'message' => 'Wrong key',
        ], 400);
    }

    return response()->json([
        'message' => 'success',
    ]);
}

public function delete(Files $file)
{

    
    $user = auth()->user();

    if ($user->id != $file->user_id) {
        return response()->json(403);
    }

    $file = Files::findOrfail($file->id);

    $userDirectory = base_path('storage/app/files/' . $user->name); 

  
        Storage::delete($file->path);
        

    User::where('id', $user->id)->update([
        'used_storage' => $user->used_storage - $file->size,
    ]);

    if ($file->shared()->exists()) {
        $this->stopSharing($file);
    }

    $file->delete();

    

    $dir = $userDirectory;

    $size = $this->getdirectorysize($dir);

    $getdirectorysize = $size;

    $user->used_storage = $getdirectorysize;

    $user->save();

    return response()->json([
        'message' => 'success',
    ]);
}

public function deleteMultipleFiles(Request $request) {

    $user = auth()->user();

    $files = $request->input('files');

    foreach ($files as $file) {

        $file = Files::findOrfail($file);

        $userDirectory = base_path('storage/app/files/' . $user->name); 

    
            Storage::delete($file->path);
            

        User::where('id', $user->id)->update([
            'used_storage' => $user->used_storage - $file->size,
        ]);

        if ($file->shared()->exists()) {
            $this->stopSharing($file);
        }

        $file->delete();

        $dir = $userDirectory;

        $size = $this->getdirectorysize($dir);

        $getdirectorysize = $size;

        $user->used_storage = $getdirectorysize;

        $user->save();
    }
    return response()->json([
        'message' => 'success',
    ]);
}

public function downloadMultipleFiles(Request $request) {
    
    
        $files = $request->input('files');

        $key = $request->input('key');

        $user = auth()->user();    
        $zip = new ZipArchive;
        $fileName = base_path('storage/app/files/' . $user->name . '/files.zip');

        
    
        if ($zip->open($fileName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE)
        {
            foreach ($files as $file) {
    
                $file = Files::findOrFail($file);
                if ($file->iv == '0') {
                    $zip->addFile(Storage::path($file->path), $file->name);
                } else {

        $encryptedContent = Storage::get($file->path);

        $iv = base64_decode($file->iv);

        $decryptedContent = openssl_decrypt($encryptedContent, 'AES-256-CBC', $key, 0, $iv);

        $zip->addFromString($file->name, $decryptedContent);
                }
            }
            $zip->close();
        } else {
            return response()->json([
                'message' => 'error',
            ]);
        }
      

        return response()->json([
            'message' => 'success',
        ]);

    }

    public function zip() {

        $headers = [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="files.zip"',
        ];

        $user = auth()->user();

        $fileName = base_path('storage/app/files/' . $user->name . '/files.zip');

        return response()->download($fileName, 'files.zip', $headers)->deleteFileAfterSend(true);
    }

    public function displayDecryptedImage(Files $file, Request $request)
{
    $file = Files::findOrFail($file->id);

    $user = auth()->user();

    $hashedpassword = $request->header('key');

    $headers = [
        'Content-Type' => $file->type,

    ];


    if ($user->id != $file->user_id) {
        return response()->json(403);
    }

    

    

    $encryptedContent = Storage::get($file->path);

    if ($file->encryption_key == '0') {
        return response($encryptedContent, 200, $headers);
    }
    $ivToUse = base64_decode($file->iv);

    if (!Hash::check($hashedpassword, $file->encryption_key)) {
        return response()->json([
            'message' => 'Wrong key',
        ], 400);
    }

    $decryptedContent = openssl_decrypt($encryptedContent, 'AES-256-CBC', $hashedpassword, 0, $ivToUse);

    
    return response($decryptedContent, 200, $headers);
}

public function share(Files $file, Request $request) {

    $user = auth()->user();

    if ($user->id != $file->user_id) {
        return response()->json(403);
    }

    $file = Files::findOrFail($file->id);

    if ($file->shared()->exists()) {
        return response()->json([
            'message' => 'File already shared',
        ], 400);
    }

    $hashedpassword = $request->input('key');
    $encryptedContent = Storage::get($file->path);

    $path = base_path('storage/share/' . $user->name . '/' . $file->name);
    $sharefolder = base_path('storage/share/' . $user->name);

    if (!file_exists($sharefolder)) {
        mkdir($sharefolder, 0777, true);
    }

    if ($file->iv == '0') {
        file_put_contents($path, $encryptedContent);

        shared_files::create([
            'files_id' => $file->id,
            'user_id' => $user->id,
            'name' => $file->name,
            'size' => $file->size,
            'type' => $file->type,
            'path' => 'public/share/' . $file->name,
        ]);

        return response()->json([
            'url' => url('/storage/share/' . $user->name . '/' . $file->name),
            'message' => 'success',
        ]);
    }

    $ivToUse = base64_decode($file->iv);

    if (!Hash::check($hashedpassword, $file->encryption_key)) {
        return response()->json([
            'message' => 'Wrong key',
        ], 400);
    }

    $decryptedContent = openssl_decrypt($encryptedContent, 'AES-256-CBC', $hashedpassword, 0, $ivToUse);

    file_put_contents($path, $decryptedContent);

    shared_files::create([
        'files_id' => $file->id,
        'user_id' => $user->id,
        'name' => $file->name,
        'size' => $file->size,
        'type' => $file->type,
        'path' => base_path('storage/share/' . $user->name . '/' . $file->name),
        'share_link' => '/storage/share/' . $user->name . '/' . $file->name,
    ]);

    return response()->json([
        'url' => url('/storage/share/' . $user->name . '/' . $file->name),
        'message' => 'success',
    ]);

    

}

public function stopSharing(Files $file) {

    $user = auth()->user();

    if ($user->id != $file->user_id) {
        return response()->json(403);
    }

    $file = Files::findOrFail($file->id);

    $shared_file = $file->shared()->firstOrFail();

    $path = base_path('storage/share/' . $user->name . '/' . $file->name);

    if (file_exists($path)) {
        unlink($path);
    } else {
        return response()->json([
            'message' => 'File not found',
        ], 400);
    }

    $shared_file->delete();

    return response()->json([
        'message' => 'success',
    ]);
}

public function newsubfolder(Request $request) {

    $user = auth()->user();

    $issubfolder = $request->input('issubfolder');

    if ($issubfolder == '1') {
        $parentpath = $request->input('parent_id');

        $parent = Subfolders::findOrFail($parentpath);

        if ($user->id != $parent->user_id) {
            return response()->json(403);
        }

        $validate = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($validate) {
            $name = $request->input('name');

            $userDirectory = base_path('storage/app/files/' . $user->name);

            $dir = $userDirectory . '/' . $parent->path . '/' . $name;

            if (file_exists($dir)) {
                return response()->json([
                    'message' => 'Folder already exists',
                ], 400);
            }

            mkdir($dir, 0777, true);

            Subfolders::create([
                'user_id' => $user->id,
                'name' => $name,
                'path' => $parent->path . '/' . $name,
                'parent_id' => $parent->id,
                'slug' => Str::slug($parent->slug . '-' . $name)
            ]);

            return redirect('/dashboard/' . $parentpath);
        }
    } else {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($validate) {
            $name = $request->input('name');

            $userDirectory = base_path('storage/app/files/' . $user->name);

            $dir = $userDirectory . '/' . $name;

            if (file_exists($dir)) {
                return response()->json([
                    'message' => 'Folder already exists',
                ], 400);
            }

            mkdir($dir, 0777, true);

            Subfolders::create([
                'user_id' => $user->id,
                'name' => $name,
                'path' => $name,
                'parent_id' => NULL,
                'slug' => Str::slug($user->name . '-' . $name)
            ]);

            return redirect('/dashboard');
        }
    }

}

public function deleteSubfolder(Subfolders $subfolder) {

    $user = auth()->user();

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }

    Storage::deleteDirectory('files/' . $user->name . '/' . $subfolder->path);

    if ($subfolder->shared_zip()->exists()) {
        $this->stopSharingZip($subfolder);
    }

    $subfolder = Subfolders::findOrFail($subfolder->id);

    $subfolder->delete();

    $dir = base_path('storage/app/files/' . $user->name);

    $size = $this->getDirectorySize($dir);

    $user->used_storage = $size;

    $user->save();

    return response()->json([
        'message' => 'success',
    ]);
}

public function showSubfolder($slug) {

    $user = auth()->user();

    $subfolder = Subfolders::where('slug', $slug)->firstOrFail();

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }

    $subfolder = Subfolders::findOrFail($subfolder->id);

    $files = $subfolder->files()->get();

    $subfolders = $subfolder->subfolders()->get();

    if (!isset($_GET['order'])) {
        $order = 'created_at';
      } else {
        $order = $_GET['order'];
      }

    return view('subfolder', [
        'subfolder' => $subfolder,
        'files' => $files,
        'subfolders' => $subfolders,
        'order' => $order,
        'slug' => $slug,
    ]);
}

public function redirectToSlug(Subfolders $subfolder) {

    $user = auth()->user();

    $subfolder = Subfolders::where('id', $subfolder->id)->firstOrFail();

    $slug = $subfolder->slug;

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }

    return redirect('/dashboard/' . $slug . '/show');
}

public function downloadSubfolder(Subfolders $subfolder, Request $request) {

    $user = auth()->user();

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }

    $key = $request->input('key');

    $subfolder = Subfolders::where('id', $subfolder->id)->firstOrFail();

    $subfolders = $subfolder->subfolders()->get();

    $files = $subfolder->files()->get();

    $zip = new ZipArchive;

    $filename = base_path('storage/app/files/' . $user->name . '/files.zip');

    function addFilesToZip($zip, $parentFolderName, $subfolderId, $key) {
        $files = Files::where('subfolder_id', $subfolderId)->get();

        if ($files->count() == 0) {
            return redirect()->back();
        }
    
        foreach ($files as $file) {
            $encryptedContent = Storage::get($file->path);
    
            if ($file->iv == '0') {
                $zip->addFromString($parentFolderName . '/' . $file->name, $encryptedContent);
            } else {
                $ivToUse = base64_decode($file->iv);
                $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $key, 0, $ivToUse);
                $zip->addFromString($parentFolderName . '/' . $file->name, $decryptedContent);
            }
        }
    
        $childSubfolders = Subfolders::where('parent_id', $subfolderId)->get();
    
        foreach ($childSubfolders as $childSubfolder) {
            $zip->addEmptyDir($parentFolderName . '/' . $childSubfolder->name);
            addFilesToZip($zip, $parentFolderName . '/' . $childSubfolder->name, $childSubfolder->id, $key);
        }
    }


    if ($zip->open($filename, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        foreach ($files as $file) {
            $encryptedContent = Storage::get($file->path);

            if ($file->iv == '0') {
                $zip->addFromString($file->name, $encryptedContent);
            } else {

            $ivToUse = base64_decode($file->iv);

            $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $key, 0, $ivToUse);

            $zip->addFromString($file->name, $decryptedContent);
            }
        }

        foreach ($subfolders as $subfolder) {
            $zip->addEmptyDir($subfolder->name);
            addFilesToZip($zip, $subfolder->name, $subfolder->id, $key);
        }
        $zip->close();

        return response()->download($filename)->deleteFileAfterSend(true);

        
    } else {
        return response()->json([
            'message' => 'error',
        ], 400);
    }
    
}

public function shareSubfolder(Subfolders $subfolder, Request $request) {

    $user = auth()->user();

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }

    $key = $request->input('key');

    $subfolder = Subfolders::where('id', $subfolder->id)->firstOrFail();

    $subfolders = $subfolder->subfolders()->get();

    $files = $subfolder->files()->get();

    $zip = new ZipArchive;

    $sharefolder = base_path('storage/share/' . $user->name);

    if (!file_exists($sharefolder)) {
        mkdir($sharefolder, 0777, true);
    }

    $filename = base_path('storage/share/' . $user->name . '/' . $subfolder->name . '.zip');

    
    function addFilesToZip($zip, $parentFolderName, $subfolderId, $key) {
        $files = Files::where('subfolder_id', $subfolderId)->get();

        if ($files->count() == 0) {
            return redirect()->back();
        }
    
        foreach ($files as $file) {
            $encryptedContent = Storage::get($file->path);
    
            if ($file->iv == '0') {
                $zip->addFromString($parentFolderName . '/' . $file->name, $encryptedContent);
            } else {
                $ivToUse = base64_decode($file->iv);
                $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $key, 0, $ivToUse);
                $zip->addFromString($parentFolderName . '/' . $file->name, $decryptedContent);
            }
        }
    
        $childSubfolders = Subfolders::where('parent_id', $subfolderId)->get();
    
        foreach ($childSubfolders as $childSubfolder) {
            $zip->addEmptyDir($parentFolderName . '/' . $childSubfolder->name);
            addFilesToZip($zip, $parentFolderName . '/' . $childSubfolder->name, $childSubfolder->id, $key);
        }

    }

    if ($zip->open($filename, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        foreach ($files as $file) {
            $encryptedContent = Storage::get($file->path);

            if ($file->iv == '0') {
                $zip->addFromString($file->name, $encryptedContent);
            } else {

            $ivToUse = base64_decode($file->iv);

            $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $key, 0, $ivToUse);

            $zip->addFromString($file->name, $decryptedContent);
            }
        }

        foreach ($subfolders as $subfolder) {
            $zip->addEmptyDir($subfolder->name);
            addFilesToZip($zip, $subfolder->name, $subfolder->id, $key);
        }
        $zip->close();
        
        shared_files::create([
            'user_id' => $user->id,
            'subfolder_id' => $subfolder->id,
            'files_id' => NULL,
            'name' => $subfolder->name,
            'path' => 'public/share/' . $user->name . '/' . $subfolder->name . '.zip',
            'type' => 'application/zip',
            'size' => 'ok',
            'share_link' => '/storage/share/' . $user->name . '/' . $subfolder->name . '.zip',
        ]);

        file_put_contents(base_path('storage/share/' . $user->name . '/' . $subfolder->name . '.zip'), file_get_contents($filename));

        return response()->json([
            'message' => 'success', 'url' => url('/storage/share/' . $user->name . '/' . $subfolder->name . '.zip')
        ], 200);
    } else {
        return response()->json([
            'message' => 'error',
        ], 400);
    }
}


public function stopSharingZip(Subfolders $subfolder) {

    $user = auth()->user();

    if ($user->id != $subfolder->user_id) {
        return response()->json(403);
    }


    $path = base_path('storage/share/' . $user->name . '/' . $subfolder->name . '.zip');

    if (file_exists($path)) {
        unlink($path);
    }

    $sharedFile = shared_files::where('subfolder_id', $subfolder->id)->firstOrFail();

    $sharedFile->delete();

    return response()->json([
        'message' => 'success',
    ], 200);
}
}