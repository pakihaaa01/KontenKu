<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeadersProfile;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DebugController extends Controller
{
    /**
     * Simple debug route to test basic content update
     */
    public function simpleUpdate(Request $request, $id)
    {
        try {
            $user = Auth::user();
            
            $leaderProfile = LeadersProfile::where('user_id', $user->id)->firstOrFail();
            
            $content = Content::where('leader_id', $leaderProfile->id)->findOrFail($id);

            // Minimal validation
            $validated = $request->validate([
                'title' => 'required|string|max:200',
                'platform' => 'required|in:tiktok,instagram',
                'status' => 'required|in:draft,scheduled,uploaded',
                'short_description' => 'nullable|string|max:255',
            ]);

            DB::beginTransaction();
            
            // Simple update without file handling
            $content->update([
                'title' => $validated['title'],
                'platform' => $validated['platform'],
                'status' => $validated['status'],
                'short_description' => $validated['short_description'] ?? null,
            ]);

            // Refresh to get updated data
            $content->refresh();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Simple update successful!',
                'data' => [
                    'id' => $content->id,
                    'title' => $content->title,
                    'platform' => $content->platform,
                    'status' => $content->status,
                    'updated_at' => $content->updated_at->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            return response()->json([
                'success' => false,
                'error' => 'Update failed: ' . $e->getMessage()
            ], 500);
        }
    }
}

