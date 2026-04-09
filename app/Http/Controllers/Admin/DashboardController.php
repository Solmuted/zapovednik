<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\News;
use App\Models\User;
use App\Models\Comment;
use App\Models\LoginLog;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'animals'   => Animal::count(),
            'news'      => News::count(),
            'users'     => User::count(),
            'comments'  => Comment::count(),
            'rare'      => Animal::where('status', 'rare')->count(),
            'endangered'=> Animal::where('status', 'endangered')->count(),
            'protected' => Animal::where('status', 'protected')->count(),
        ];
        $latestUsers    = User::latest()->take(5)->get();
        $latestAnimals  = Animal::latest()->take(5)->get();
        $latestLogs     = LoginLog::with('user')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'latestUsers', 'latestAnimals', 'latestLogs'));
    }
}