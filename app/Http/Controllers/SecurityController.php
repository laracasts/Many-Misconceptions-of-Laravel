<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SecurityController extends Controller
{
    public function create() {
        return view('security.create');
    }

    public function store(Request $request) {
        return view('security.store');
    }

    public function xss(Request $request) {
        $username = $request->input('username');
        
        return view('security.xss', compact('username'));
    }

    public function hash($valueToHash) {
        $hashed = Hash::make($valueToHash);

        return [
            'value' => $valueToHash,
            'hashed' => $hashed,
            'result' => Hash::check($valueToHash, $hashed),
        ];
    }

    public function inject(Request $request) {
        $search = $request->input('search');

        $users = DB::select(
            "SELECT * FROM users WHERE email = ?",
            [$search]
        );

        return response()->json($users);
    }
}
