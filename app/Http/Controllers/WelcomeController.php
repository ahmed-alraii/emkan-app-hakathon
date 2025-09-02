<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenAI;

class WelcomeController extends Controller
{

    public function index()
    {
        return view('landing');
    }

    public function getOpenAIResponseByInput($input): string
    {
        $apiKey = getenv('OPENAI_API_KEY');
        $client = OpenAI::client($apiKey);

        $response = $client->responses()->create([
            'model' => 'gpt-4o',
            'input' =>  $input,
        ]);

        return $response->outputText;
    }

    public function aiRespond(Request $request): JsonResponse
    {
        $message = (string)($request->input('message') ?? '');
        if (trim($message) === '') {
            return response()->json([
                'ok' => false,
                'error' => 'Empty message.'
            ], 422);
        }

        try {
            $reply = $this->getOpenAIResponseByInput($message);
            return response()->json([
                'ok' => true,
                'reply' => $reply,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'error' => config('app.debug') ? $e->getMessage() : 'Failed to get response from AI.'
            ], 500);
        }
    }
}
