@extends('layouts.master')


@section('breadcrumb')
<div class="products-breadcrumb">
		<div class="container">
			<ul>
				<li><i class="fa fa-home" aria-hidden="true"></i><a href="{{ route('home') }}">Home</a><span>|</span></li>
				<li>Reset Password</li>
			</ul>
		</div>
</div>
@stop


@section('content')
<div class="w3_login">
	<h3>Reset Password</h3>
	<div class="w3_login_module">
		<div class="module form-module">
			{{-- The theme CSS shows the 2nd child of .form-module, so keep this spacer first. --}}
			<div style="display:none"></div>
			<div class="form">
				<h2>Choose a new password</h2>
				<form action="{{ route('password.update') }}" method="post">
					{{ csrf_field() }}
					<input type="hidden" name="token" value="{{ $token }}">
					<input type="email" name="email" placeholder="Email Address" value="{{ $email ?? old('email') }}" required=" ">
					@if($errors->has('email'))
						<span style="color:red">* {{ $errors->first('email') }}</span>
					@endif
					<input type="password" name="password" placeholder="New Password" required=" ">
					@if($errors->has('password'))
						<span style="color:red">* {{ $errors->first('password') }}</span>
					@endif
					<input type="password" name="password_confirmation" placeholder="Confirm New Password" required=" ">
					<input type="submit" value="Reset Password">
				</form>
			</div>
		</div>
	</div>
</div>
@stop
