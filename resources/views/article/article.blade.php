@extends('layout')
@section('content')

 @if(session()->has('message'))
  <div class="alert alert-success" role="alert">
      {{session('message')}}
  </div>
@endif
<div class="row mb-4">
  <div class="col-lg-8">
    <h1 class="display-6 fw-bold mb-3">Все статьи</h1>
  </div>
  <div class="col-lg-4 text-lg-end">
    @auth
      <a href="{{ route('article.create') }}" class="btn btn-primary">Новая статья</a>
    @endauth
  </div>
</div>

@if($articles->isEmpty())
  <div class="alert alert-info">
    Статей пока нет.
  </div>
@else
  <div class="list-group">
    @foreach($articles as $article)
      <a href="{{ route('article.show', $article) }}" class="list-group-item list-group-item-action">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1">{{ $article->title }}</h5>
          <small class="text-muted">
            {{ \Carbon\Carbon::parse($article->date_public)->format('d.m.Y') }}
          </small>
        </div>
        <p class="mb-1 text-muted">
          {{ \Illuminate\Support\Str::limit($article->text, 200) }}
        </p>
        <small class="text-muted">
          Автор: {{ $article->users->name ?? 'Неизвестный автор' }}
        </small>
      </a>
    @endforeach
  </div>

  <div class="mt-4">
    {{ $articles->links() }}
  </div>
@endif
@endsection