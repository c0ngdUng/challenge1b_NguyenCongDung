<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Challenge;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'students' => User::where('role', 'student')->count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'assignmentCount' => Assignment::count(),
            'challengeCount' => Challenge::count(),
            'assignments' => Assignment::with('teacher')->latest()->limit(4)->get(),
            'challenges' => Challenge::latest()->limit(3)->get(),
        ]);
    }
}
