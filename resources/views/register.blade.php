@extends('layout')
@section('content')
@php $roles=['admin'=>'Administrator','instructor'=>'Instructor','student'=>'Student']; @endphp
<section class="register"><span class="eyebrow">QUIZHUB REGISTRATION</span><h1>Create {{ $roles[$selected] }} account</h1><p>Choose your role:</p><p>@foreach($roles as $key=>$label)<a href="/register?role={{ $key }}" @if($selected===$key) style="font-weight:bold" aria-current="page" @endif>{{ $label }}</a> &nbsp; @endforeach</p><form method="post" action="/register">@csrf<input type="hidden" name="role" value="{{ $selected }}">
<label>Full name<input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name"></label>
<label>Email<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
<label>Password<input id="new-password" name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
<label>Confirm password<input id="confirm-password" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></label>
<label class="check"><input type="checkbox" onchange="for(const id of ['new-password','confirm-password'])document.getElementById(id).type=this.checked?'text':'password'"> Show passwords</label>
@if($selected==='admin')<p>The first administrator can sign in immediately. Additional administrators require approval.</p>@elseif($selected==='instructor')<p>Your account must be approved by an administrator before you can sign in.</p>@else<p>You can sign in immediately after registration.</p>@endif
<button class="wide">Create {{ $roles[$selected] }} account</button></form><p class="center">Already registered? <a href="/?role={{ $selected }}">Sign in</a></p></section>
@endsection
