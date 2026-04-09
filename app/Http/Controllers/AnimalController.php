<?php
namespace App\Http\Controllers;

use App\Models\Animal;

class AnimalController extends Controller {
    public function index() {
        $animals = Animal::latest()->paginate(9);
        return view('animals.index', compact('animals'));
    }

    public function show(Animal $animal) {
        return view('animals.show', compact('animal'));
    }
}