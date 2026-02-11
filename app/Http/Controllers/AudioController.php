<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use getID3;
class AudioController extends Controller
{
   private function getAudioDuration(string $path): ?string
    {
        if (!file_exists($path)) {
            return null;
        }

        $getID3 = new getID3();
        $info = $getID3->analyze($path);

        return isset($info['playtime_seconds'])
            ? gmdate('H:i:s', (int)$info['playtime_seconds'])
            : null;
    }

    public function create()
    {
        return view('audio.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'audio' => 'required|mimes:mp3,wav|max:5120'
        ]);

        $audioPath = $request->file('audio')->store('temp-audio', 'public');

        $fullPath = storage_path('app/public/' . $audioPath);

        $duration = $this->getAudioDuration($fullPath);

        return view('audio.result', [
            'audioPath' => $audioPath,
            'duration'  => $duration
        ]);
    }
}
