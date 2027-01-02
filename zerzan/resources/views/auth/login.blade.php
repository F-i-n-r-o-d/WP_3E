@extends('layout')

@section('content')
<h1>Přihlášení</h1>
<form class="stack" method="POST" action="{{ route('login') }}">
    @csrf
    <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Heslo <input type="password" name="password" required></label>
    <label class="check"><input type="checkbox" name="remember"> Zapamatovat si mě</label>
    <button>Přihlásit se</button>
</form>
<p>Nemáte účet? <a href="{{ route('register') }}">Zaregistrujte se</a></p>
@endsection
