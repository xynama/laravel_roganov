@extends('layout')
@section('content')
<h1 class="mb-4">Галерея статей</h1>

<table class="table">
  <thead>
  <tr>
      <th scope="col">Date</th>
      <th scope="col">Name</th>
      <th scope="col">ShortDesc</th>
      <th scope="col">Desc</th>
      <th scope="col">Preview image</th>
    </tr>
  </thead>
  <tbody>
    @foreach($articles as $article)
    <tr>
      <th scope="row">{{$article->date}}</th>
      <td>{{$article->name}}</td>
      <td>{{$article->shortDesc}}</td>
      <td>{{$article->desc}}</td>
      <td>
        <a href="/full_image/{{$article->full_image}}">
          <img src="{{URL::asset($article->preview_image)}}" alt="" style="max-width: 120px;">
        </a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@if(isset($dbArticles) && $dbArticles->count())
  <hr class="my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Новые статьи</h2>
    @auth
      <a href="{{ route('article.create') }}" class="btn btn-primary btn-sm">Новая статья</a>
    @else
      <a href="/auth/login" class="btn btn-outline-primary btn-sm">Войти, чтобы писать</a>
    @endauth
  </div>
  <div class="row g-3">
    @foreach($dbArticles as $article)
      <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
              <small class="text-muted">
                {{ \Carbon\Carbon::parse($article->date_public)->format('d.m.Y') }}
              </small>
              <small class="text-muted">
                {{ \App\Models\User::find($article->users_id)?->name ?? 'Неизвестный автор' }}
              </small>
            </div>
            <h5 class="card-title mb-2">
              <a href="{{ route('article.show', $article) }}" class="text-decoration-none">
                {{ $article->title }}
              </a>
            </h5>
            <p class="card-text text-muted">
              {{ \Illuminate\Support\Str::limit($article->text, 140) }}
            </p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection