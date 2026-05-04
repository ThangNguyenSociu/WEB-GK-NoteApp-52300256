<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $query = $user->notes()->orderBy('is_pinned', 'desc')->orderBy('updated_at', 'desc');
        if ($request->has('label')) {
            $query->whereHas('labels', function($q) use ($request) {
                $q->where('labels.id', $request->label);
            });
        }

        $myNotes = $query->get();
        $sharedNotes = $user->sharedNotes()->get();
        $labels = $user->labels;

        return view('home', compact('myNotes', 'sharedNotes', 'labels'));
    }
}
