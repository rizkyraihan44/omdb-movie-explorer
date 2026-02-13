<?php

namespace App\Http\Controllers;

use App\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::orderBy('created_at', 'desc')->get();
        return view('favorites.index', compact('favorites'));
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'imdb_id' => 'required',
                'title' => 'required',
                'year' => 'required',
                'poster' => 'required'
            ]);

            $favorite = Favorite::firstOrCreate(
                ['imdb_id' => $request->imdb_id],
                [
                    'title' => $request->title,
                    'year' => $request->year,
                    'poster' => $request->poster
                ]
            );

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Added to favorites'
                ]);
            }

            return redirect('/favorites')->with('success', 'Added to favorites');
        } catch (\Exception $e) {
            Log::error('Add Favorite Error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to add: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to add to favorites');
        }
    }

    public function destroy(Request $request)
    {
        try {
            Log::info('=== FAVORITE REMOVE ===');
            Log::info('Request Data:', $request->all());

            $request->validate([
                'imdb_id' => 'required'
            ]);

            $favorite = Favorite::where('imdb_id', $request->imdb_id)->first();

            Log::info('Favorite Found:', $favorite ? $favorite->toArray() : 'NULL');

            if ($favorite) {
                $favorite->delete();
                Log::info('Favorite Deleted Successfully');

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Removed from favorites'
                    ]);
                }

                return redirect('/favorites')->with('success', 'Removed from favorites');
            }

            Log::warning('Favorite Not Found for imdb_id: ' . $request->imdb_id);

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Favorite not found'
                ], 404);
            }

            return redirect('/favorites')->with('error', 'Favorite not found');
        } catch (\Exception $e) {
            Log::error('Delete Favorite Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Server error: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to remove from favorites');
        }
    }
}
