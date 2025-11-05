<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function like($image_id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'message' => 'No autenticado',
            ], 401);
        }

        $image = Image::findOrFail($image_id);

        $isset_like = Like::where('users_id', $user->id)
            ->where('image_id', $image_id)
            ->count();

        if ($isset_like == 0) {
            $like = new Like();
            $like->users_id = $user->id;
            $like->image_id = (int) $image_id;

            $like->save();

            return response()->json([
                'status' => 'liked',
                'like'   => $like,
            ]);
        } else {
            return response()->json([
                'status'  => 'exists',
                'message' => 'Ya existe el like',
            ]);
        }
    }

    public function dislike($image_id)
    {
        $user = Auth::user();

        $like = Like::where('users_id', $user->id)
            ->where('image_id', $image_id)
            ->first();

        if ($like) {
            $like->delete();

            return response()->json([
                'status' => 'disliked',
            ]);
        } else {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'No existe el like',
            ]);
        }
    }

    public function likes()
    {
        $user = Auth::user();
        $likes = Like::where('users_id', $user->id)->orderBy('id', 'desc')->paginate(5);

        return view('like.likes', [
            'likes' => $likes
        ]);
    }
}
