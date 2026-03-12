<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\User;
use App\Models\Article;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use App\Jobs\VeryLongJob;
use App\Notifications\NewCommentNotify;



class CommentController extends Controller
{
    public function index(){
        $page = (isset($_GET['page'])) ? $_GET["page"] : 0;
        $comments = Cache::rememberForever('comments_'.$page, function(){
        return Comment::latest()->paginate(10);
        });
        return view('comment.index', ['comments'=>$comments]);
    }

    public function store(Request $request){

        $request->validate([
            'text'=>'min:10|required',
        ]);
        $article = Article::FindOrFail($request->article_id);
        $comment = new Comment;
        $comment-> text = $request->text;
        $comment->article_id = $request->article_id;
        $comment->user_id = auth()->id();
        if($comment->save()){
            VeryLongJob::dispatch($article, $comment, auth()->user()->name);
            // Drop all cached comment pages so new entries are visible to moderators immediately
            Cache::flush();
        }
        return redirect()->route('article.show', $request->article_id)->with('message', "Comment add succesful and enter for moderation");
    }

    public function edit(Comment $comment){
        $this->authorizeComment($comment);
        return view('comment.edit', ['comment' => $comment]);
    }

    public function update(Request $request, Comment $comment){
        $this->authorizeComment($comment);

        $request->validate([
            'text' => 'required|min:10',
        ]);

        $comment->text = $request->text;

        if ($comment->save()) {
            Cache::flush();
        }

        return redirect()
            ->route('article.show', $comment->article_id)
            ->with('message', 'Комментарий обновлён');
    }

    public function delete(Comment $comment){
        $this->authorizeComment($comment);

        $articleId = $comment->article_id;

        if ($comment->delete()) {
            Cache::flush();
        }

        return redirect()
            ->route('article.show', $articleId)
            ->with('message', 'Комментарий удалён');
    }

    public function accept(Comment $comment){
        $comment->accept = true;
        $article = Article::findOrFail($comment->article_id);
        $users = User::where('id', '!=', $comment->user_id)->get();
        if($comment->save()){
            Notification::send($users, new NewCommentNotify($article->title, $article->id));
            Cache::flush();
        }
        return redirect()->route('comment.index');
    }

    public function reject(Comment $comment){
        $comment->accept = false;
        $comment->save();
        return redirect()->route('comment.index');
    }

    protected function authorizeComment(Comment $comment): void
    {
        $user = auth()->user();

        if (!$user || ($user->id !== $comment->user_id && $user->role !== 'moderator')) {
            abort(403);
        }
    }
}
