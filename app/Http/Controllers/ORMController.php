<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ORMController extends Controller
{
    public function testRelations() {
        $publication = Publication::with(['user', 'category', 'comments', 'collaborators'])->first();
        $user = User::with(['roles', 'publications', 'comments', 'collaboratedPublications'])->first();
    
        return response()->json([
            'publication' => $publication,
            'user' => $user
        ]);
    }
}
