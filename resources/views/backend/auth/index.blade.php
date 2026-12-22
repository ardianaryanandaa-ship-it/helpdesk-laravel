@extends('backend.layouts.main_auth')

@section('title', 'Masuk - Helpdesk')

@section('back_link')
	<div class="m-0">
		<a href="{{ url('/') }}" class="btn btn-sm btn-light-success rounded-pill d-inline-flex align-items-center gap-2 fw-semibold px-4">
			<i class="ki-duotone ki-arrow-left fs-5"><span class="path1"></span><span class="path2"></span></i>
			<span>Kembali ke Beranda</span>
		</a>
	</div>
@endsection

@section('header_link')
	<a href="{{ url('/') }}" class="d-none d-lg-flex align-items-center" aria-label="Helpdesk - Beranda">
		<img alt="Helpdesk" src="{{ asset('gambar/Helpdeskk Logoo.png') }}" class="h-40px" />
	</a>
@endsection

@section('content')
	<form class="form w-100" method="POST" action="{{ url('/login') }}" id="kt_sign_in_form" novalidate>
		@csrf
		<div class="card-body">
			<div class="text-start mb-10">
				<h1 class="text-gray-900 mb-3 fs-3x">Masuk ke Helpdesk</h1>
				<div class="text-gray-500 fw-semibold fs-6">Kelola tiket, status penanganan, dan laporan dukungan.</div>
			</div>

			@if (session('status'))
				<div class="alert alert-warning" role="status">{{ session('status') }}</div>
			@endif

			<div class="fv-row mb-8">
				<label for="login-email" class="form-label">Email</label>
				<input id="login-email" type="email" placeholder="nama@email.com" name="email" value="{{ old('email') }}" autocomplete="username" class="form-control form-control-solid @error('email') is-invalid @enderror" @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror required />
				@error('email')
					<div id="login-email-error" class="invalid-feedback" role="alert">{{ $message }}</div>
				@enderror
			</div>
			<div class="fv-row mb-7">
				<label for="login-password" class="form-label">Password</label>
				<input id="login-password" type="password" placeholder="Masukkan password" name="password" autocomplete="current-password" class="form-control form-control-solid @error('password') is-invalid @enderror" @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror required />
				@error('password')
					<div id="login-password-error" class="invalid-feedback" role="alert">{{ $message }}</div>
				@enderror
			</div>
			<div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-10">
				<label class="form-check form-check-custom form-check-solid">
					<input type="checkbox" name="remember" value="1" class="form-check-input" @checked(old('remember'))>
					<span class="form-check-label text-gray-700">Tetap masuk</span>
				</label>
			</div>
			<button type="submit" id="kt_sign_in_submit" class="btn btn-success w-100">
				<i class="ki-duotone ki-entrance-right fs-3 me-2"><span class="path1"></span><span class="path2"></span></i>
				Masuk
			</button>
		</div>
	</form>
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const loginForm = document.getElementById('kt_sign_in_form');

			loginForm.addEventListener('submit', function (event) {
				const invalidInput = loginForm.querySelector(':invalid');

				if (!invalidInput) {
					return;
				}

				event.preventDefault();

				let message = 'Periksa kembali data yang Anda masukkan.';

				if (invalidInput.id === 'login-email') {
					message = invalidInput.validity.valueMissing
						? 'Email wajib diisi.'
						: 'Masukkan alamat email yang valid.';
				} else if (invalidInput.id === 'login-password') {
					message = 'Password wajib diisi.';
				}

				Swal.fire({
					icon: 'warning',
					title: 'Periksa kembali',
					text: message,
					confirmButtonText: 'Mengerti'
				}).then(function () {
					invalidInput.focus();
				});
			});
		});
	</script>
@endpush