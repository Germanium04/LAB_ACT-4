@extends('app')
<div class="registercontainer">
    <label>Registration Form</label>
    <form method="POST" action="/register" class="register">
        @csrf
        <input name="name" placeholder="Name" required>
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <input name="password_confirmation" type="password" placeholder="Confirm Password" required>
        <button type="submit">Submit</button>
    </form>
</div>