<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Genre;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::with('genre')->latest();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('developer', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        // Filter by genre
        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        $games = $query->get();
        $genres = Genre::orderBy('name')->get();

        return view('dashboard', compact('games', 'genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
            'release_year' => 'required|digits:4|integer',
            'developer' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('game-photos', 'public');
        }

        Game::create($validated);
        return redirect()->back()->with('success', 'Game added successfully');
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
            'release_year' => 'required|digits:4|integer',
            'developer' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,jpg,png|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($game->photo && Storage::disk('public')->exists($game->photo)) {
                Storage::disk('public')->delete($game->photo);
            }
            $validated['photo'] = $request->file('photo')->store('game-photos', 'public');
        }

        $game->update($validated);
        return redirect()->back()->with('success', 'Game updated successfully');
    }
    
    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->back()->with('success', 'Game moved to trash successfully');
    }

    public function exportPdf(Request $request)
    {
        $query = Game::with('genre')->latest();

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('developer', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        $games = $query->get();

        $pdf = Pdf::loadView('pdf.games', compact('games'));
        $filename = 'games_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}
