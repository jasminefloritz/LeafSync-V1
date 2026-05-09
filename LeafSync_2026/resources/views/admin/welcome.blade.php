@extends('master')

@section('title', 'Login - LeafSync')

@section('content')


<nav>
    <h1>LeafSync</h1>
</nav>

@if($errors->any())
@foreach($errors->all() as $err)
<div style="color:red;">{{$err}}</div>
@endforeach
@endif

<div class="content-wrapper">
    <div class="login-card">
        <form class="login-form" action="/login" method="POST">
            @csrf
            <p style="color:#2F6F4F;">Email:</p> 
            <input type="email" name="email" placeholder="Enter your email">
           <p style="color:#2F6F4F;">Password:</p> 
           <input type="password" name="password" placeholder="Enter your password">
            <button type="submit">Login</button>
        </form>
    </div>
</div>
@endsection