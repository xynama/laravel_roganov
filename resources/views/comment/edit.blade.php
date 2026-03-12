@extends('layout')
@section('content')

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h1 class="h5 mb-3">Редактировать комментарий</h1>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="/comment/update/{{ $comment->id }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="text" class="form-label">Текст комментария</label>
            <textarea
              name="text"
              id="text"
              class="form-control"
              rows="3"
              required
            >{{ old('text', $comment->text) }}</textarea>
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('article.show', $comment->article_id) }}" class="btn btn-outline-secondary">
              Отмена
            </a>
            <button type="submit" class="btn btn-primary">Сохранить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

