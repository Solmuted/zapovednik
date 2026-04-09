<?php
namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller {
    public function toggle(Request $request, $animalId) {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('animal_id', $animalId)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Удалено из избранного';
        } else {
            Favorite::create(['user_id' => auth()->id(), 'animal_id' => $animalId]);
            $message = 'Добавлено в избранное';
        }

        return back()->with('success', $message);
    }

    public function index() {
        $animals = auth()->user()->favoriteAnimals()->paginate(9);
        return view('favorites.index', compact('animals'));
    }
}