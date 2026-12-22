@extends('backend.layouts.main_admin')

@section('title', 'Teknisi - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div>
				<h3 class="card-title fw-bold m-0">Pengguna & Peran Helpdesk</h3>
				<div class="text-muted fs-7 mt-1">{{ $users->total() }} pengguna terdaftar</div>
			</div>
			<div class="card-toolbar">
				<button type="button" class="btn btn-icon btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createAccountModal" title="Tambah Akun" aria-label="Tambah Akun">
					<i class="ki-duotone ki-plus fs-4"><span class="path1"></span><span class="path2"></span></i>
				</button>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif
			<div class="alert alert-light-primary mb-8">
				Super Admin dapat mengelola seluruh sistem dan tiket. Teknisi dapat menangani tiket yang ditugaskan kepadanya. User dapat membuat tiket dan melihat tiket miliknya.
			</div>
			<div class="table-responsive">
				<table class="table align-middle table-row-dashed fs-6 gy-5">
					<thead>
						<tr class="text-muted fw-bold fs-7 text-uppercase">
							<th>Nama</th>
							<th>Email</th>
							<th>Peran</th>
							<th>Status</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($users as $user)
							<tr>
								<td class="fw-bold">{{ $user->name }}</td>
								<td>{{ $user->email }}</td>
								<td>
									<span class="badge badge-light-primary">{{ $user->role->name }}</span>
								</td>
								<td>
									<span class="badge {{ $user->is_active ? 'badge-success' : 'badge-danger' }}">
										{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
									</span>
								</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<button type="button" class="btn btn-icon btn-sm btn-light-primary js-edit-account"
											data-bs-toggle="modal"
											data-bs-target="#editAccountModal"
											title="Edit Akun"
											aria-label="Edit Akun"
											data-update-url="{{ route('agents.update', $user) }}"
											data-name="{{ $user->name }}"
											data-email="{{ $user->email }}"
											data-role-id="{{ $user->role_id }}"
											data-active="{{ $user->is_active ? '1' : '0' }}">
											<i class="ki-duotone ki-notepad-edit fs-4"></i>
										</button>
										@if (auth()->id() !== $user->id)
											<form method="POST" action="{{ route('agents.status.toggle', $user) }}" class="d-inline">
												@csrf
												@method('PATCH')
												<button type="submit" class="btn btn-icon btn-sm {{ $user->is_active ? 'btn-light-warning' : 'btn-light-success' }}"
													title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
													aria-label="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
													<i class="ki-duotone {{ $user->is_active ? 'ki-eye-slash' : 'ki-eye' }} fs-4"><span class="path1"></span><span class="path2"></span></i>
												</button>
											</form>
											<button type="button" class="btn btn-icon btn-sm btn-light-danger js-delete-account"
												data-bs-toggle="modal"
												data-bs-target="#deleteAccountModal"
												title="Hapus Akun"
												aria-label="Hapus Akun"
												data-delete-url="{{ route('agents.destroy', $user) }}"
												data-name="{{ $user->name }}">
												<i class="ki-duotone ki-trash fs-4"></i>
											</button>
										@endif
									</div>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
			{{ $users->links() }}
		</div>
	</div>

	<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<form method="POST" action="{{ route('agents.store') }}">
					@csrf
					<div class="modal-header">
						<div>
							<h5 class="modal-title" id="createAccountModalLabel">Tambah Akun</h5>
							<div class="text-muted fs-7 mt-1">Tambahkan pengguna baru ke Helpdesk.</div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="row g-5">
							<div class="col-md-6">
								<label for="create-account-name" class="form-label required">Nama Lengkap</label>
								<input id="create-account-name" name="name" type="text" value="{{ old('name') }}" class="form-control form-control-solid" maxlength="255" required>
							</div>
							<div class="col-md-6">
								<label for="create-account-email" class="form-label required">Email</label>
								<input id="create-account-email" name="email" type="email" value="{{ old('email') }}" class="form-control form-control-solid" maxlength="255" required>
							</div>
							<div class="col-md-6">
								<label for="create-account-password" class="form-label required">Password</label>
								<input id="create-account-password" name="password" type="password" class="form-control form-control-solid" minlength="8" autocomplete="new-password" required>
							</div>
							<div class="col-md-6">
								<label for="create-account-password-confirmation" class="form-label required">Konfirmasi Password</label>
								<input id="create-account-password-confirmation" name="password_confirmation" type="password" class="form-control form-control-solid" minlength="8" autocomplete="new-password" required>
							</div>
							<div class="col-md-6">
								<label for="create-account-role" class="form-label required">Peran</label>
								<select id="create-account-role" name="role_id" class="form-select form-select-solid" required>
									@foreach ($roles as $role)
										<option value="{{ $role->id }}" @selected((int) old('role_id', $roles->firstWhere('slug', \App\Models\Role::USER)?->id) === $role->id)>{{ $role->name }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-6">
								<label for="create-account-status" class="form-label required">Status Akun</label>
								<select id="create-account-status" name="is_active" class="form-select form-select-solid" required>
									<option value="1" @selected(old('is_active', '1') === '1')>Aktif</option>
									<option value="0" @selected(old('is_active') === '0')>Nonaktif</option>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary">
							<i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Tambah Akun
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="editAccountModal" tabindex="-1" aria-labelledby="editAccountModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<form id="editAccountForm" method="POST">
					@csrf
					@method('PATCH')
					<div class="modal-header">
						<div>
							<h5 class="modal-title" id="editAccountModalLabel">Edit Akun</h5>
							<div class="text-muted fs-7 mt-1">Ubah identitas, peran, dan status akun.</div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="row g-5">
							<div class="col-md-6">
								<label for="edit-account-name" class="form-label required">Nama Lengkap</label>
								<input id="edit-account-name" name="name" type="text" class="form-control form-control-solid" maxlength="255" required>
							</div>
							<div class="col-md-6">
								<label for="edit-account-email" class="form-label required">Email</label>
								<input id="edit-account-email" name="email" type="email" class="form-control form-control-solid" maxlength="255" required>
							</div>
							<div class="col-md-6">
								<label for="edit-account-password" class="form-label">Password Baru</label>
								<input id="edit-account-password" name="password" type="password" class="form-control form-control-solid" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah">
							</div>
							<div class="col-md-6">
								<label for="edit-account-password-confirmation" class="form-label">Konfirmasi Password</label>
								<input id="edit-account-password-confirmation" name="password_confirmation" type="password" class="form-control form-control-solid" minlength="8" autocomplete="new-password">
							</div>
							<div class="col-md-6">
								<label for="edit-account-role" class="form-label required">Peran</label>
								<select id="edit-account-role" name="role_id" class="form-select form-select-solid" required>
									@foreach ($roles as $role)
										<option value="{{ $role->id }}">{{ $role->name }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-6">
								<label for="edit-account-status" class="form-label required">Status Akun</label>
								<select id="edit-account-status" name="is_active" class="form-select form-select-solid" required>
									<option value="1">Aktif</option>
									<option value="0">Nonaktif</option>
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary">
							<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan Perubahan
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<form id="deleteAccountForm" method="POST">
					@csrf
					@method('DELETE')
					<div class="modal-header">
						<h5 class="modal-title" id="deleteAccountModalLabel">Hapus Akun</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<p class="mb-0">Yakin ingin menghapus akun <strong id="deleteAccountName"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-danger">
							<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Akun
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
			document.querySelectorAll('.js-edit-account').forEach(function (button) {
				button.addEventListener('click', function () {
					const form = document.getElementById('editAccountForm');
					form.action = this.dataset.updateUrl;
					form.elements.name.value = this.dataset.name;
					form.elements.email.value = this.dataset.email;
					form.elements.role_id.value = this.dataset.roleId;
					form.elements.is_active.value = this.dataset.active;
					form.elements.password.value = '';
					form.elements.password_confirmation.value = '';
				});
			});

			document.querySelectorAll('.js-delete-account').forEach(function (button) {
				button.addEventListener('click', function () {
					const form = document.getElementById('deleteAccountForm');
					form.action = this.dataset.deleteUrl;
					document.getElementById('deleteAccountName').textContent = this.dataset.name;
				});
			});
		});
	</script>
@endpush
