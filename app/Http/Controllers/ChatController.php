<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OpenRouterService;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $openRouter = new OpenRouterService();
        $result = $openRouter->chat($request->message);

        return response()->json([
            'reply' => $result['reply'],
            'source' => $result['source']
        ]);
    }
}