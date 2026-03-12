@extends('layout')
@section('content')

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h1 class="h4 mb-3 text-center">Вход в аккаунт</h1>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="/auth/authenticate" method="POST">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
              type="email"
              class="form-control"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
            >
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
              required
            >
          </div>

          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Запомнить меня</label>
          </div>

          <button type="submit" class="btn btn-primary w-100">Войти</button>
        </form>

        <p class="mt-3 mb-0 text-center text-muted">
          Нет аккаунта?
          <a href="/auth/signin">Зарегистрироваться</a>
        </p>
      </div>
    </div>
  </div>
</div>
@endsection