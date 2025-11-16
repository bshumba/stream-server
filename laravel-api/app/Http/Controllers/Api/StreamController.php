<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stream;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StreamController extends Controller
{
    public function createStream(Request $request)
    {
        $streamKey = Str::random(16);

        $stream = Stream::create([
            'user_id' => $request->user()->id ?? 1,
            'title' => $request->title ?? 'Test Stream',
            'stream_key' => $streamKey,
            'status' => 'waiting',
        ]);

        return response()->json([
            'message' => 'Stream created successfully',
            // 'rtmp_url' => 'rtmp://your-public-ip/live',
            'rtmp_url' => 'rtmp://nginx-rtmp/live',
            'stream_key' => $streamKey,
            // 'playback_url' => "http://your-public-ip:8080/hls/{$streamKey}.m3u8",
            'playback_url' => "http://localhost:8080/live/{$streamKey}/index.m3u8",
        ]);
    }

    public function start(Request $request)
    {
        $key = $request->input('name');
        $stream = Stream::where('stream_key', $key)->first();
        if ($stream) {
            $stream->update(['status' => 'live']);
        }
        return response('OK');
    }

    public function stop(Request $request)
    {
        $key = $request->input('name');
        $stream = Stream::where('stream_key', $key)->first();
        if ($stream) {
            $stream->update(['status' => 'ended']);
        }
        return response('OK');
    }

    public function index()
    {
        return Stream::where('status', 'live')->get();
    }
}
