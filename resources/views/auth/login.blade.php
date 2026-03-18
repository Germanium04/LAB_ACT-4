@extends('app')
<div class="logincontainer">
    <label>Welcome User!</label>
    <form method="POST" action="/login" class="login">
        @csrf
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
