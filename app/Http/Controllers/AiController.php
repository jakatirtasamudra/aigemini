<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function ai()
    {
        return view('ai');
    }

    public function ai_proses(Request $request)
    {
        $request->validate([
            'prompt' => 'required'
        ]);

        $prompt = $request->prompt;
        $apiKey = env('GEMINI_API_KEY');

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";
        $data = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "x-goog-api-key: $apiKey"
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
        ]);

        $response = curl_exec($ch);
        curl_close($ch);
        
        \Log::info("GEMINI RAW RESPONSE: " . $response);

        $json = json_decode($response, true);

        if (isset($json['error'])) {
            return response()->json([
                'answer' => "API Error: " . $json['error']['message']
            ]);
        }
        if (!isset($json['candidates'][0]['content']['parts'][0]['text'])) {
            return response()->json([
                'answer' => "Response tidak sesuai format."
            ]);
        }
        
        $answer = $json['candidates'][0]['content']['parts'][0]['text'] ?? "Maaf, saya tidak dapat menjawab.";
        if (!$answer) {
            return response()->json([
                'answer' => "Response tidak sesuai format."
            ]);
        }

        return response()->json([
            'answer' => nl2br($answer)
        ]);
    }

    public function video_upload(Request $request)
    {
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $filename = time() . '_' . $file->getClientOriginalName();
            $targetPath = public_path('videos');

            if (!is_dir($targetPath)) {
                mkdir($targetPath, 0777, true);
            }

            $file->move($targetPath, $filename);
            return response()->json([
                'success' => true,
                'file' => asset('videos/' . $filename)
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function chatgpt()
    {
        return view('chatgpt');
    }

    public function chatgpt_proses(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string'
        ]);

        $response = Http::withHeaders([
                "Content-Type" => "application/json",
                "Authorization" => "bearer " . env('OPENAI_API_KEY')
            ])->post('https://api.openai.com/v1/responses', [
                "model" => "gpt-4o",
                "input" => $request->prompt,
            ]);  dd($response);

        if ($response->failed()) {
            return back()->with('answer', 'Gagal menghubungi OpenAI');
        } dd($response);

        $answer = $response->json('choices.0.message.content'); dd($answer);

        return back()->with('answer', $answer);
    }
}