<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\ContentCategory;
use App\Models\NicheAkun;

class AdminController extends Controller
{

    public function index()
    {
        // Dashboard Overview Statistics
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'total_leaders' => User::where('role', 'leader')->count(),
            'total_teams' => User::where('role', 'team')->count(),
            'total_categories' => ContentCategory::count(),
            'total_niches' => NicheAkun::count(),
        ];

        return view('users.admin.index', compact('stats'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.admin.users', compact('users'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent admin from deactivating themselves
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah status akun sendiri'
            ], 400);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return response()->json([
            'success' => true,
            'message' => "User berhasil {$status}",
            'is_active' => $user->is_active
        ]);
    }

    public function categories()
    {
        $categories = ContentCategory::withCount('contents')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('users.admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        // Debug: Log incoming data
        \Log::info('StoreCategory - Request Data:', $request->all());
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:content_category,name',
                'description' => 'nullable|string|max:500',
                'publish' => 'nullable|boolean'
            ]);
            
            // Debug: Log validated data
            \Log::info('StoreCategory - Validated Data:', $validated);
            
            // Create category with proper column mapping
            $category = ContentCategory::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'publish' => 1  // Default to 1 (published) - checkbox indicates if unchecked it should be draft
            ]);
            
            // Debug: Log created category
            \Log::info('StoreCategory - Created Category:', $category->toArray());
            
            return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Debug: Log validation errors
            \Log::error('StoreCategory - Validation Errors:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Data tidak valid: ' . implode(', ', collect($e->errors())->flatten()->toArray()));
        } catch (\Exception $e) {
            // Debug: Log general errors
            \Log::error('StoreCategory - General Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateCategory(Request $request, $id)
    {
        $category = ContentCategory::findOrFail($id);
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('content_category', 'name')->ignore($id)
            ],
            'description' => 'nullable|string|max:500',
            'publish' => 'nullable|boolean'
        ]);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'publish' => $request->boolean('publish') ? 1 : 0  // Use boolean conversion
        ]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diupdate');
    }

    public function deleteCategory($id)
    {
        $category = ContentCategory::withCount('contents')->findOrFail($id);
        
        if ($category->contents_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena sedang digunakan oleh ' . $category->contents_count . ' konten'
            ], 400);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }

    public function niches()
    {
        $niches = NicheAkun::withCount('contents')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('users.admin.niches', compact('niches'));
    }

    public function storeNiche(Request $request)
    {
        // Debug: Log incoming data
        \Log::info('StoreNiche - Request Data:', $request->all());
        
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:niche_account,name',
                'description' => 'nullable|string|max:500',
                'publish' => 'nullable|boolean'
            ]);
            
            // Debug: Log validated data
            \Log::info('StoreNiche - Validated Data:', $validated);
            
            // Create niche with proper column mapping
            $niche = NicheAkun::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'publish' => $request->has('publish') ? 1 : 0  // Checked = 1, unchecked = 0
            ]);
            
            // Debug: Log created niche
            \Log::info('StoreNiche - Created Niche:', $niche->toArray());
            
            return redirect()->route('admin.niches')->with('success', 'Niche berhasil ditambahkan');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Debug: Log validation errors
            \Log::error('StoreNiche - Validation Errors:', $e->errors());
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Data tidak valid: ' . implode(', ', collect($e->errors())->flatten()->toArray()));
        } catch (\Exception $e) {
            // Debug: Log general errors
            \Log::error('StoreNiche - General Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updateNiche(Request $request, $id)
    {
        $niche = NicheAkun::findOrFail($id);
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('niche_account', 'name')->ignore($id)
            ],
            'description' => 'nullable|string|max:500',
            'publish' => 'nullable|boolean'
        ]);

        $niche->update([
            'name' => $request->name,
            'description' => $request->description,
            'publish' => $request->boolean('publish') ? 1 : 0  // Use boolean conversion
        ]);

        return redirect()->route('admin.niches')->with('success', 'Niche berhasil diupdate');
    }

    public function deleteNiche($id)
    {
        $niche = NicheAkun::withCount('contents')->findOrFail($id);
        
        if ($niche->contents_count > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Niche tidak dapat dihapus karena sedang digunakan oleh ' . $niche->contents_count . ' konten'
            ], 400);
        }

        $niche->delete();

        return response()->json([
            'success' => true,
            'message' => 'Niche berhasil dihapus'
        ]);
    }
}
