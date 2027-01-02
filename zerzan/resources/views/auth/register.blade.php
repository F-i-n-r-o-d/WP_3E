@extends('layout')

@section('content')
<h1>Registrace</h1>
<form class="stack" method="POST" action="{{ route('register') }}">
    @csrf
    <label>Jméno <input name="name" value="{{ old('name') }}" required autofocus></label>
    <label>E-mail <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Heslo (alespoň 8 znaků) <input type="password" name="password" required minlength="8"></label>
    <label>Heslo znovu <input type="password" name="password_confirmation" required></label>
    <button>Vytvořit účet</button>
</form>
<p>Už účet máte? <a href="{{ route('login') }}">Přihlaste se</a></p>
@endsection
