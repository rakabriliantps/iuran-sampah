<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Services\SahabatSampah\AiDataToolbox;
use App\Services\SahabatSampah\GeminiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class SahabatSampahController extends Controller
{
    public function history(Request $request): JsonResponse
    {
        $conversation = AiConversation::firstOrCreate(['user_id' => $request->user()->id]);

        $messages = $conversation->messages()
            ->latest('id')
            ->limit(30)
            ->get()
            ->sortBy('id')
            ->values()
            ->map(fn($message) => [
                'role' => $message->role,
                'content' => $message->content,
            ]);

        return response()->json(['messages' => $messages]);
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $conversation = AiConversation::firstOrCreate(['user_id' => $request->user()->id]);

        try {
            $toolbox = new AiDataToolbox($request->user());
            $service = new GeminiChatService($toolbox);
            $answer = $service->ask($conversation, trim($validated['message']));

            $conversation->messages()->create([
                'role' => 'user',
                'content' => trim($validated['message']),
            ]);

            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $answer,
            ]);

            $oldMessageIds = $conversation->messages()
                ->latest('id')
                ->get()
                ->pluck('id')
                ->slice(60)
                ->values();

            if ($oldMessageIds->isNotEmpty()) {
                $conversation->messages()->whereIn('id', $oldMessageIds)->delete();
            }

            return response()->json(['answer' => $answer]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'answer' => 'Maaf, Sahabat Sampah belum dapat menjawab saat ini karena layanan AI atau konfigurasinya belum tersedia. Silakan coba lagi.',
                'error_code' => 'AI_UNAVAILABLE',
            ], 503);
        }
    }

    public function clear(Request $request): JsonResponse
    {
        $conversation = AiConversation::where('user_id', $request->user()->id)->first();

        if ($conversation) {
            $conversation->messages()->delete();
        }

        return response()->json(['cleared' => true]);
    }
}
