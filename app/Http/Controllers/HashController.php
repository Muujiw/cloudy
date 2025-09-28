<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use PHPUnit\Framework\TestStatus\Success;


class HashController extends Controller
{
    public function hash(Request $request)
    {
        $hash = $request->input('key');
        $hashed = Hash::make($hash);

        User::where('id', auth()->user()->id)->update([
            'decryption_key' => $hashed,
        ]);

        return response()->json([
            'message' => 'success', 'value' => $hashed
        ]);
    }

    public function newKey(Request $request)
    {
        $newstring = \Illuminate\Support\Str::random(32);
        $hashed = Hash::make($newstring);

        User::where('id', auth()->user()->id)->update([
            'decryption_key' => $hashed,
        ]);

        return response()->json([
            'message' => 'success', 'value' => $newstring
        ]);
    }
}
