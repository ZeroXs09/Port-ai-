<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ChatController;
use Illuminate\Http\Request;

class OpenRouterFallbackChatController extends Controller
{
    public function chat(Request $request)
    {
        return (new ChatController())->chat($request);
    }
}
