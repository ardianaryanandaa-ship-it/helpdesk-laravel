@extends('backend.layouts.main_admin')

@section('title', 'Data Pengguna - Helpdesk')

@section('content')
	<div class="row g-6">
		<div class="col-xl-4">
			<div class="card card-flush border border-gray-200 shadow-sm h-100">
				<div class="card-body p-8 text-center">
					<div class="position-relative d-inline-block mb-5">
						<div class="symbol symbol-120px">
							@if ($user->avatar_path)
								<img src="{{ asset('storage/'.$user->avatar_path) }}" alt="Foto profil {{ $user->name }}" class="symbol-label object-fit-cover">
							@else
								<div class="symbol-label bg-primary">
									<span class="fs-2x fw-bolder text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
								</div>
							@endif
						</div>
						<span class="position-absolute bottom-0 end-0 badge badge-circle badge-success border border-3 border-white w-25px h-25px" title="Akun aktif"></span>
					</div>
					<h2 class="fw-bolder text-gray-900 mb-2">{{ $user->name }}</h2>
					<div class="text-gray-600 fw-semibold mb-4">{{ $user->email }}</div>
					<span class="badge badge-light-primary fw-bold px-4 py-3">
						<i class="ki-duotone ki-security-user fs-5 me-1"><span class="path1"></span><span class="path2"></span></i>
						{{ $user->role->name }}
					</span>

					<div class="separator my-8"></div>

					<div class="d-flex justify-content-around">
						<div>
							<div class="fs-2x fw-bolder text-gray-900">{{ $ticketStats['total'] }}</div>
							<div class="text-muted fs-7">Seluruh Tiket</div>
						</div>
						<div class="separator separator-vertical"></div>
						<div>
							<div class="fs-2x fw-bolder text-success">{{ $ticketStats['resolved'] }}</div>
							<div class="text-muted fs-7">Selesai</div>
						</div>
						<div class="separator separator-vertical"></div>
						<div>
							<div class="fs-2x fw-bolder text-warning">{{ $ticketStats['in_progress'] }}</div>
							<div class="text-muted fs-7">Diproses</div>
						</div>
					</div>

					<div class="d-flex flex-column gap-3 mt-8">
						<a href="{{ route('tickets.index') }}" class="btn btn-primary">
							<i class="ki-duotone ki-element-11 fs-4 me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
							Lihat Semua Tiket
						</a>
						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<button type="submit" class="btn btn-light-danger w-100">
								<i class="ki-duotone ki-entrance-right fs-4 me-2"><span class="path1"></span><span class="path2"></span></i>
								Keluar dari Akun
							</button>
						</form>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-8">
			<div class="card card-flush border border-gray-200 shadow-sm mb-6">
				<div class="card-header border-0 pt-6">
					<div>
						<h3 class="fw-bolder text-gray-900 mb-1">Informasi Akun</h3>
						<div class="text-muted fs-7">Detail identitas pengguna yang sedang login.</div>
					</div>
					<div class="card-toolbar">
						<div class="d-flex gap-2">
							<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
								<i class="ki-duotone ki-notepad-edit fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Edit Profil
							</button>
							<button type="button" class="btn btn-sm btn-light-danger" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
								<i class="ki-duotone ki-lock-2 fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Ubah Password
							</button>
						</div>
					</div>
				</div>
				<div class="card-body pt-4">
					<div class="row g-5">
						<div class="col-md-6">
							<div class="border border-gray-200 rounded p-5 h-100">
								<div class="d-flex align-items-center mb-3">
									<span class="symbol symbol-40px me-3">
										<span class="symbol-label bg-light-primary">
											<i class="ki-duotone ki-profile-circle fs-3 text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
										</span>
									</span>
									<div>
										<div class="text-muted fs-8">Nama Lengkap</div>
										<div class="fw-bold text-gray-900">{{ $user->name }}</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="border border-gray-200 rounded p-5 h-100">
								<div class="d-flex align-items-center mb-3">
									<span class="symbol symbol-40px me-3">
										<span class="symbol-label bg-light-primary">
											<i class="ki-duotone ki-sms fs-3 text-primary"><span class="path1"></span><span class="path2"></span></i>
										</span>
									</span>
									<div class="min-w-0">
										<div class="text-muted fs-8">Email</div>
										<div class="fw-bold text-gray-900 text-break">{{ $user->email }}</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="border border-gray-200 rounded p-5 h-100">
								<div class="d-flex align-items-center">
									<span class="symbol symbol-40px me-3">
										<span class="symbol-label bg-light-success">
											<i class="ki-duotone ki-security-user fs-3 text-success"><span class="path1"></span><span class="path2"></span></i>
										</span>
									</span>
									<div>
										<div class="text-muted fs-8">Peran</div>
										<div class="fw-bold text-gray-900">{{ $user->role->name }}</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="border border-gray-200 rounded p-5 h-100">
								<div class="d-flex align-items-center">
									<span class="symbol symbol-40px me-3">
										<span class="symbol-label bg-light-warning">
											<i class="ki-duotone ki-calendar fs-3 text-warning"><span class="path1"></span><span class="path2"></span></i>
										</span>
									</span>
									<div>
										<div class="text-muted fs-8">Bergabung Sejak</div>
										<div class="fw-bold text-gray-900">{{ $user->created_at?->format('d M Y') ?? '-' }}</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card card-flush border border-gray-200 shadow-sm">
				<div class="card-header border-0 pt-6">
					<div>
						<h3 class="fw-bolder text-gray-900 mb-1">Tiket Terbaru</h3>
						<div class="text-muted fs-7">Aktivitas tiket terakhir yang tersedia di helpdesk.</div>
					</div>
					<div class="card-toolbar">
						<a href="{{ route('tickets.index') }}" class="btn btn-light-primary btn-sm">
							<i class="ki-duotone ki-element-11 fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
							Lihat Semua
						</a>
					</div>
				</div>
				<div class="card-body pt-4">
					<div class="table-responsive">
						<table class="table table-row-bordered align-middle mb-0">
							<thead>
								<tr class="text-gray-700 fw-bold fs-7 text-uppercase">
									<th>Tiket</th>
									<th>Kategori</th>
									<th>Status</th>
									<th class="text-end">Aksi</th>
								</tr>
							</thead>
							<tbody>
								@forelse ($recentTickets as $ticket)
									<tr>
										<td>
											<div class="fw-bold text-gray-900">{{ $ticket->subject }}</div>
											<div class="text-muted fs-8">{{ $ticket->displayNumber() }}</div>
										</td>
										<td>{{ $ticket->category }}</td>
										<td>
											<span class="badge fw-bold px-3 py-2 {{ $ticket->status === 'resolved' ? 'badge-success' : ($ticket->status === 'in_progress' ? 'badge-warning' : 'badge-danger') }}">
												{{ $ticket->statusMaster->name }}
											</span>
										</td>
										<td class="text-end">
											<a href="{{ route('tickets.show', $ticket) }}" class="btn btn-icon btn-sm btn-primary" data-bs-toggle="tooltip" title="Buka Tiket" aria-label="Buka Tiket">
												<i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
											</a>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="4" class="text-center text-muted py-8">Belum ada tiket.</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<form method="POST" action="{{ route('users.profile.update') }}" enctype="multipart/form-data">
					@csrf
					@method('PATCH')
					<div class="modal-header">
						<div>
							<h5 class="modal-title" id="editProfileModalLabel">Edit Profil</h5>
							<div class="text-muted fs-7 mt-1">Perbarui identitas dan foto profil akun.</div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="d-flex align-items-center mb-8">
							<div class="symbol symbol-90px me-5">
								@if ($user->avatar_path)
									<img id="profilePreview" src="{{ asset('storage/'.$user->avatar_path) }}" alt="Pratinjau foto profil" class="symbol-label object-fit-cover">
								@else
									<div id="profilePreview" class="symbol-label bg-primary">
										<span class="fs-3 fw-bolder text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
									</div>
								@endif
							</div>
							<div>
								<label for="profile-avatar" class="btn btn-light-primary btn-sm">
									<i class="ki-duotone ki-picture fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Pilih Foto
								</label>
								<input id="profile-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" class="d-none">
								<div class="text-muted fs-8 mt-2">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
							</div>
						</div>
						<div class="row g-5">
							<div class="col-md-6">
								<label for="profile-name" class="form-label required">Nama Lengkap</label>
								<input id="profile-name" name="name" type="text" value="{{ old('name', $user->name) }}" class="form-control form-control-solid @error('name') is-invalid @enderror" maxlength="255" required>
								@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-6">
								<label for="profile-email" class="form-label required">Email</label>
								<input id="profile-email" name="email" type="email" value="{{ old('email', $user->email) }}" class="form-control form-control-solid @error('email') is-invalid @enderror" maxlength="255" required>
								@error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary">
							<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan Profil
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<form method="POST" action="{{ route('users.password.update') }}">
					@csrf
					@method('PATCH')
					<div class="modal-header">
						<div>
							<h5 class="modal-title" id="changePasswordModalLabel">Ubah Password</h5>
							<div class="text-muted fs-7 mt-1">Gunakan password baru minimal 8 karakter.</div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="mb-6">
							<label for="current-password" class="form-label required">Password Saat Ini</label>
							<input id="current-password" name="current_password" type="password" class="form-control form-control-solid @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
							@error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
						</div>
						<div class="mb-6">
							<label for="new-password" class="form-label required">Password Baru</label>
							<input id="new-password" name="password" type="password" class="form-control form-control-solid @error('password') is-invalid @enderror" autocomplete="new-password" minlength="8" required>
							@error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
						</div>
						<div>
							<label for="new-password-confirmation" class="form-label required">Konfirmasi Password Baru</label>
							<input id="new-password-confirmation" name="password_confirmation" type="password" class="form-control form-control-solid" autocomplete="new-password" minlength="8" required>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-danger">
							<i class="ki-duotone ki-lock-2 fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Ubah Password
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const avatarInput = document.getElementById('profile-avatar');
			const avatarPreview = document.getElementById('profilePreview');

			avatarInput?.addEventListener('change', function () {
				const file = this.files?.[0];
				if (!file) return;

				const reader = new FileReader();
				reader.onload = function (event) {
					if (avatarPreview?.tagName === 'IMG') {
						avatarPreview.src = event.target.result;
						return;
					}

					const image = document.createElement('img');
					image.id = 'profilePreview';
					image.src = event.target.result;
					image.alt = 'Pratinjau foto profil';
					image.className = 'symbol-label object-fit-cover';
					avatarPreview.replaceWith(image);
				};
				reader.readAsDataURL(file);
			});

			@if ($errors->has('name') || $errors->has('email') || $errors->has('avatar'))
				bootstrap.Modal.getOrCreateInstance(document.getElementById('editProfileModal')).show();
			@endif

			@if ($errors->has('current_password') || $errors->has('password'))
				bootstrap.Modal.getOrCreateInstance(document.getElementById('changePasswordModal')).show();
			@endif
		});
	</script>
@endpush
