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
				<h2>Forgot your password?</h2>
				@if(session('status'))
					<p style="color:green">{{ session('status') }}</p>
				@endif
				<form action="{{ route('password.email') }}" method="post">
					{{ csrf_field() }}
					<input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required=" ">
					@if($errors->has('email'))
						<span style="color:red">* {{ $errors->first('email') }}</span>
					@endif
					<input type="submit" value="Send Password Reset Link">
				</form>
			</div>
			<div class="cta"><a href="{{ route('home.auth') }}">Back to Sign In</a></div>
		</div>
	</div>
</div>
@stop
