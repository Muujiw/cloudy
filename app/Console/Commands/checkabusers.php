<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class checkabusers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:checkabusers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $abusers = \App\Models\User::where('warned_at', '<', now()->subDays(7))->get();

        echo "Checking " . count($abusers) . " abusers\n";

        foreach ($abusers as $abuser) {
            if ($abuser->used_storage > $abuser->storage_limit) {
                echo "Deleting " . $abuser->name . "\n";
                $abuser->files()->delete();
                $abuser->shared_files()->delete();
                $abuser->delete();
                $folderPath = 'files/' . $abuser->name;
                Storage::disk()->deleteDirectory($folderPath);
                $publicPath = 'public/share/' . $abuser->name;
                Storage::disk()->deleteDirectory($publicPath);
            } else {
                echo "Resetting " . $abuser->name . "\n";
                $abuser->warned_at = NULL;
                $abuser->save();
            }
        }

        echo "Done";
        exit;
    }
}
