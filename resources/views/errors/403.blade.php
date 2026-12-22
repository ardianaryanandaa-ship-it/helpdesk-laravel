<!DOCTYPE html>
<html lang="id">
	<head>
		<title>403 - Akses Ditolak | Helpdesk</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<link rel="shortcut icon" href="{{ asset('assets/media/logos/favicon.ico') }}" />
		<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
	</head>
	<body>
		<div class="d-flex flex-column flex-root min-vh-100">
			<div class="d-flex flex-column flex-center flex-column-fluid p-10">
				<div class="text-center">
					<div class="fw-bolder text-primary mb-5" style="font-size: 8rem; line-height: 1;">403</div>
					<h1 class="text-gray-900 fw-bolder mb-3">Akses Ditolak</h1>
					<p class="text-gray-600 fs-5 mb-8">Anda tidak memiliki izin untuk membuka halaman ini.</p>
					<a href="{{ auth()->user()?->can('dashboard.view') ? route('dashboard') : route('landingpage') }}" class="btn btn-primary">
						Kembali
					</a>
				</div>
			</div>
		</div>
	</body>
</html>
