<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request) {
        $request->validate(['incident_id' => 'required', 'stars' => 'required|integer|min:1|max:5']);
        $rating = Rating::create([
            'user_id' => $request->user()->id,
            'incident_id' => $request->incident_id,
            'comment' => $request->comment,
            'stars' => $request->stars
        ]);
        return response()->json($rating, 201);
    }
}