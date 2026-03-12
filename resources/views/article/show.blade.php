@extends('layout')
@section('content')

 @if(session()->has('message'))
  <div class="alert alert-success" role="alert">
      {{session('message')}}
  </div>
@endif

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h1 class="h3 card-title mb-2 text-center">{{ $article->title }}</h1>
    <div class="d-flex justify-content-between text-muted mb-3">
      <small>{{ \Carbon\Carbon::parse($article->date_public)->format('d.m.Y') }}</small>
      <small>
        Автор: {{ \App\Models\User::find($article->users_id)?->name ?? 'Неизвестный автор' }}
      </small>
    </div>
    <p class="card-text">{{ $article->text }}</p>

    @can('create', \App\Models\Article::class)
      <div class="mt-3 d-flex gap-2">
        <a href="/article/{{ $article->id }}/edit" class="btn btn-outline-primary btn-sm">Редактировать</a>
        <form action="/article/{{ $article->id }}" method="post" onsubmit="return confirm('Удалить статью?')">
          @method('DELETE')
          @csrf
          <button type="submit" class="btn btn-outline-danger btn-sm">Удалить</button>
        </form>
      </div>
    @endcan
  </div>
</div>

<div class="mb-4">
  <h2 class="h5 mb-3">Новый комментарий</h2>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @auth
    <form action="/comment" method="POST">
      @csrf
      <div class="mb-3">
        <label for="text" class="form-label">Текст комментария</label>
        <textarea
          name="text"
          id="text"
          class="form-control"
          rows="3"
          required
        >{{ old('text') }}</textarea>
      </div>
      <input type="hidden" name="article_id" value="{{ $article->id }}">
      <button type="submit" class="btn btn-primary">Отправить</button>
    </form>
  @else
    <div class="alert alert-info">
      Чтобы оставить комментарий, <a href="/auth/login" class="alert-link">войдите в аккаунт</a>.
    </div>
  @endauth
</div>

<div>
  <h2 class="h5 mb-3">Комментарии ({{ $comments->count() }})</h2>

  @if($comments->isEmpty())
    <p class="text-muted">Комментариев пока нет.</p>
  @else
    <div class="list-group">
      @foreach($comments as $comment)
        <div class="list-group-item">
          <div class="d-flex justify-content-between mb-1">
            <strong>{{ $comment->user->name ?? 'Гость' }}</strong>
            <small class="text-muted">
              {{ \Carbon\Carbon::parse($comment->created_at)->format('d.m.Y H:i') }}
            </small>
          </div>
          <p class="mb-1">{{ $comment->text }}</p>

          @auth
            @if(auth()->id() === $comment->user_id || auth()->user()->role === 'moderator')
              <div class="mt-2 d-flex gap-2">
                <a href="/comment/edit/{{ $comment->id }}" class="btn btn-sm btn-outline-primary">
                  Редактировать
                </a>
                <a
                  href="/comment/delete/{{ $comment->id }}"
                  class="btn btn-sm btn-outline-danger"
                  onclick="return confirm('Удалить комментарий?')"
                >
                  Удалить
                </a>
              </div>
            @endif
          @endauth
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection