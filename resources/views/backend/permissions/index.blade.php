@extends('backend.layouts.main_admin')

@section('title', 'Pengaturan Hak Akses - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div>
				<h3 class="card-title fw-bold m-0">Pengaturan Hak Akses</h3>
				<div class="text-muted fs-7 mt-1">Atur izin menu dan tindakan untuk setiap role.</div>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif

			@if ($errors->any())
				<div class="alert alert-danger">
					<ul class="mb-0">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<div class="alert alert-light-primary mb-8">
				Hak akses diterapkan ke semua akun dengan role terkait. Izin mengelola hak akses untuk Super Admin selalu aktif agar pengaturan ini tetap dapat dibuka.
			</div>

			<form method="POST" action="{{ route('permissions.update') }}">
				@csrf
				@method('PUT')
				<div class="table-responsive">
					<table class="table align-middle table-row-dashed fs-6 gy-5">
						<thead>
							<tr class="text-muted fw-bold fs-7 text-uppercase">
								<th>Menu dan Hak Akses</th>
								@foreach ($roles as $role)
									<th class="text-center">{{ $role->name }}</th>
								@endforeach
							</tr>
						</thead>
						<tbody>
							@foreach ($permissions->groupBy('menu') as $menu => $menuPermissions)
								<tr class="bg-light">
									<td colspan="{{ $roles->count() + 1 }}" class="fw-bold text-gray-800">{{ $menu }}</td>
								</tr>
								@foreach ($menuPermissions as $permission)
									<tr>
										<td>
											<div class="fw-semibold text-gray-800">{{ $permission->name }}</div>
											<div class="text-muted fs-8">{{ $permission->slug }}</div>
										</td>
										@foreach ($roles as $role)
											@php
												$selectedRoleIds = old('permissions.'.$permission->id, $permissionRoles[$permission->id] ?? []);
												$selectedRoleIds = is_array($selectedRoleIds) ? $selectedRoleIds : [];
												$isRequired = $role->slug === \App\Models\Role::SUPER_ADMIN
													&& $permission->slug === \App\Models\Permission::PERMISSIONS_MANAGE;
												$isRestricted = $role->slug !== \App\Models\Role::SUPER_ADMIN
													&& $permission->slug === \App\Models\Permission::PERMISSIONS_MANAGE;
											@endphp
											<td class="text-center">
												<div class="form-check form-check-custom form-check-solid d-inline-flex">
													<input
														class="form-check-input"
														type="checkbox"
														name="permissions[{{ $permission->id }}][]"
														value="{{ $role->id }}"
														@checked($isRequired || (! $isRestricted && in_array($role->id, array_map('intval', $selectedRoleIds), true)))
														@disabled($isRequired || $isRestricted)
														aria-label="{{ $permission->name }} untuk {{ $role->name }}">
												</div>
											</td>
										@endforeach
									</tr>
								@endforeach
							@endforeach
						</tbody>
					</table>
				</div>

				<div class="d-flex justify-content-end mt-6">
					<button type="submit" class="btn btn-primary">
						<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
						Simpan Hak Akses
					</button>
				</div>
			</form>
		</div>
	</div>
@endsection
