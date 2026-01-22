<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Genre;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    public function index()
    {
        $games = Game::onlyTrashed()->with('genre')->latest('deleted_at')->get();
        $genres = Genre::onlyTrashed()->latest('deleted_at')->get();

        return view('trash', compact('games', 'genres'));
    }

    public function restoreGame($id)
    {
        $game = Game::onlyTrashed()->findOrFail($id);
        $game->restore();
        
        return redirect()->back()->with('success', 'Game restored successfully');
    }

    public function forceDeleteGame($id)
    {
        $game = Game::onlyTrashed()->findOrFail($id);
        
        // Delete photo if exists
        if ($game->photo && Storage::disk('public')->exists($game->photo)) {
            Storage::disk('public')->delete($game->photo);
        }
        
        $game->forceDelete();
        
        return redirect()->back()->with('success', 'Game permanently deleted');
    }

    public function restoreGenre($id)
    {
        $genre = Genre::onlyTrashed()->findOrFail($id);
        $genre->restore();
        
        return redirect()->back()->with('success', 'Genre restored successfully');
    }

    public function forceDeleteGenre($id)
    {
        $genre = Genre::onlyTrashed()->findOrFail($id);
        $genre->forceDelete();
        
        return redirect()->back()->with('success', 'Genre permanently deleted');
    }
}
