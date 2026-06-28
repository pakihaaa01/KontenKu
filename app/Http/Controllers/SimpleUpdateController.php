<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Team;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SimpleUpdateController extends Controller
{
    /**
     * Simplified update method for testing - bypasses all complex logic
     */
    public function simpleUpdate(Request $request, $id)
    {
        Log::info('=== SIMPLE UPDATE START ===');
        Log::info('Request data:', $request->all());
        
        // Basic authentication check
        $user = Auth::user();
        Log::info('User:', ['id' => $user->id, 'email' => $user->email]);
        
        $team = Team::where('user_id', $user->id)->firstOrFail();
        Log::info('Team:', ['id' => $team->id, 'name' => $team->name]);
        
        $content = Content::where('team_id', $team->id)->findOrFail($id);
        Log::info('Content before update:', [
            'id' => $content->id,
            'title' => $content->title,
            'status' => $content->status,
            'updated_at' => $content->updated_at
        ]);
        
        // SIMPLE UPDATE - only basic fields, no file handling
        $content->title = $request->input('title', $content->title);
        $content->platform = $request->input('platform', $content->platform);
        $content->description = $request->input('description', $content->description);
        $content->status = $request->input('status', $content->status);
        
        $result = $content->save();
        
        Log::info('Content after update:', [
            'id' => $content->id,
            'title' => $content->title,
            'status' => $content->status,
            'updated_at' => $content->updated_at,
            'save_result' => $result
        ]);
        
        if ($result) {
            return redirect()->route('team.scheduler')
                            ->with('success', 'Content berhasil diupdate! (Simple Update)');
        } else {
            return redirect()->back()
                            ->with('error', 'Gagal mengupdate content (Simple Update)')
                            ->withInput();
        }
    }
}
