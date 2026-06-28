<?php

use App\Services\GeminiService;

Route::get('/test-gemini', function () {
    try {
        $service = new GeminiService();
        
        Log::info('Testing Gemini API...');
        
        $result = $service->generateFromRequest('tutorial programming populer', 'instagram', 2);
        
        Log::info('Result:', $result);
        
        return response()->json([
            'success' => true,
            'count' => count($result),
            'data' => $result
        ]);
        
    } catch (\Exception $e) {
        Log::error('Test Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});
