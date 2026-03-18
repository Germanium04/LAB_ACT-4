@extends('app')

<div class="dashcontainer">
    <h1>Welcome, {{ auth()->user()->name }}!</h1>
    <p>You are logged in as {{ auth()->user()->email }}</p>
    
    
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="dashexclu">Logout</button>
    </form>
</div>