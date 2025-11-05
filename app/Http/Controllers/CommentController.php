<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function save(Request $request)
    {
        // Validation
        $validate = $this->validate($request, [
            'image_id' => 'integer|required',
            'content' => 'string|required'
        ]);

        // Get data
        $user = Auth::user();
        $image_id = $request->input('image_id');
        $content = $request->input('content');

        // Set values
        $comment = new Comment();
        $comment->users_id = $user->id;
        $comment->image_id = $image_id;
        $comment->content = $content;

        // Save on DB
        $comment->save();

        // Redirect
        return redirect()->route('detail', ['id' => $image_id])
            ->with([
                'message' => 'Has publicado es comentario correctamente'
            ]);
    }

    public function delete($id)
    {

        // Get logged user data
        $user = Auth::user();

        // Get comment object
        $comment = Comment::find($id);

        // Check if comment owner
        if ($user && ($comment->users_id == $user->id || $comment->image->user->id == $user->id)) {
            $comment->delete();
            return redirect()->route('detail', ['id' => $comment->image_id])
                ->with([
                    'message' => 'Has eliminado el comentario correctamente'
                ]);
        } else {
            return redirect()->route('image.detail', ['id' => $comment->image_id])
                ->with([
                    'message' => 'Comentario no eliminado'
                ]);
        }
    }
}
