@extends('backend.layouts.main_admin')

@section('title', 'Prioritas Tiket - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<div>
					<h3 class="fw-bold m-0">Prioritas Tiket</h3>
					<div class="text-muted fs-7 mt-1">{{ $priorities->count() }} prioritas tersedia</div>
				</div>
			</div>
			<div class="card-toolbar">
				<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createPriorityModal">
					<i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Tambah Prioritas
				</button>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif
			@if ($errors->has('priority'))
				<div class="alert alert-danger">{{ $errors->first('priority') }}</div>
			@endif
			<div class="table-responsive">
				<table id="priorityTable" class="table align-middle table-row-bordered fs-6 gy-5">
					<thead>
						<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase">
							<th>Urutan</th>
							<th>Kode</th>
							<th>Nama Prioritas</th>
							<th>Jumlah Tiket</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@foreach ($priorities as $priority)
							<tr>
								<td>{{ $priority->sort_order }}</td>
								<td><code>{{ $priority->code }}</code></td>
								<td>{{ $priority->name }}</td>
								<td>{{ $priority->tickets_count }}</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<button type="button" class="btn btn-icon btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#editPriorityModal-{{ $priority->id }}" aria-label="Ubah {{ $priority->name }}">
											<i class="ki-duotone ki-notepad-edit fs-4"><span class="path1"></span><span class="path2"></span></i>
										</button>
										<button type="button" class="btn btn-icon btn-sm btn-light-danger" data-bs-toggle="modal" data-bs-target="#deletePriorityModal-{{ $priority->id }}" aria-label="Hapus {{ $priority->name }}">
											<i class="ki-duotone ki-trash fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
										</button>
									</div>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="modal fade" id="createPriorityModal" tabindex="-1" aria-labelledby="createPriorityModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form method="POST" action="{{ route('priorities.store') }}">
					@csrf
					<input type="hidden" name="modal" value="createPriorityModal">
					<div class="modal-header">
						<h5 class="modal-title" id="createPriorityModalLabel">Tambah Prioritas</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="mb-5">
							<label for="new-priority-code" class="form-label required">Kode</label>
							<input id="new-priority-code" name="code" type="text" value="{{ old('modal') === 'createPriorityModal' ? old('code') : '' }}" class="form-control form-control-solid @if (old('modal') === 'createPriorityModal' && $errors->has('code')) is-invalid @endif" maxlength="20" pattern="[A-Za-z0-9_-]+" required>
							<div class="form-text">Gunakan huruf, angka, tanda hubung, atau garis bawah. Kode tidak dapat diubah setelah disimpan.</div>
							@if (old('modal') === 'createPriorityModal')
								@error('code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							@endif
						</div>
						<div class="mb-5">
							<label for="new-priority-name" class="form-label required">Nama Prioritas</label>
							<input id="new-priority-name" name="name" type="text" value="{{ old('modal') === 'createPriorityModal' ? old('name') : '' }}" class="form-control form-control-solid @if (old('modal') === 'createPriorityModal' && $errors->has('name')) is-invalid @endif" maxlength="100" required>
							@if (old('modal') === 'createPriorityModal')
								@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							@endif
						</div>
						<div>
							<label for="new-priority-order" class="form-label required">Urutan</label>
							<input id="new-priority-order" name="sort_order" type="number" min="0" max="65535" value="{{ old('modal') === 'createPriorityModal' ? old('sort_order', 0) : 0 }}" class="form-control form-control-solid @if (old('modal') === 'createPriorityModal' && $errors->has('sort_order')) is-invalid @endif" required>
							@if (old('modal') === 'createPriorityModal')
								@error('sort_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							@endif
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
						<button type="submit" class="btn btn-primary">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	@foreach ($priorities as $priority)
		<div class="modal fade" id="editPriorityModal-{{ $priority->id }}" tabindex="-1" aria-labelledby="editPriorityModalLabel-{{ $priority->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('priorities.update', $priority) }}">
						@csrf
						@method('PUT')
						<input type="hidden" name="modal" value="editPriorityModal-{{ $priority->id }}">
						<div class="modal-header">
							<h5 class="modal-title" id="editPriorityModalLabel-{{ $priority->id }}">Ubah Prioritas</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<div class="mb-5">
								<label for="priority-code-{{ $priority->id }}" class="form-label">Kode</label>
								<input id="priority-code-{{ $priority->id }}" type="text" value="{{ $priority->code }}" class="form-control form-control-solid" disabled>
							</div>
							<div class="mb-5">
								<label for="priority-name-{{ $priority->id }}" class="form-label required">Nama Prioritas</label>
								<input id="priority-name-{{ $priority->id }}" name="name" type="text" value="{{ old('modal') === 'editPriorityModal-'.$priority->id ? old('name', $priority->name) : $priority->name }}" class="form-control form-control-solid @if (old('modal') === 'editPriorityModal-'.$priority->id && $errors->has('name')) is-invalid @endif" maxlength="100" required>
								@if (old('modal') === 'editPriorityModal-'.$priority->id)
									@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
								@endif
							</div>
							<div>
								<label for="priority-order-{{ $priority->id }}" class="form-label required">Urutan</label>
								<input id="priority-order-{{ $priority->id }}" name="sort_order" type="number" min="0" max="65535" value="{{ old('modal') === 'editPriorityModal-'.$priority->id ? old('sort_order', $priority->sort_order) : $priority->sort_order }}" class="form-control form-control-solid @if (old('modal') === 'editPriorityModal-'.$priority->id && $errors->has('sort_order')) is-invalid @endif" required>
								@if (old('modal') === 'editPriorityModal-'.$priority->id)
									@error('sort_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
								@endif
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
							<button type="submit" class="btn btn-primary">Simpan Perubahan</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="modal fade" id="deletePriorityModal-{{ $priority->id }}" tabindex="-1" aria-labelledby="deletePriorityModalLabel-{{ $priority->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('priorities.destroy', $priority) }}">
						@csrf
						@method('DELETE')
						<div class="modal-header">
							<h5 class="modal-title" id="deletePriorityModalLabel-{{ $priority->id }}">Hapus Prioritas</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<p class="mb-0">Hapus prioritas <strong>{{ $priority->name }}</strong>? Data bawaan sistem dan prioritas yang digunakan tiket tidak dapat dihapus.</p>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
							<button type="submit" class="btn btn-danger">Hapus</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	@endforeach
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			if (window.jQuery && window.jQuery.fn.DataTable) {
				jQuery('#priorityTable').DataTable({
					order: [[0, 'asc']],
					columnDefs: [{targets: -1, orderable: false, searchable: false}],
					language: {
						search: 'Cari:',
						lengthMenu: 'Tampilkan _MENU_ data',
						info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ prioritas',
						zeroRecords: 'Prioritas tidak ditemukan',
						emptyTable: 'Belum ada data prioritas',
						paginate: {previous: 'Sebelumnya', next: 'Berikutnya'},
					},
				});
			}

			const modalId = @json(old('modal'));
			const modalElement = modalId ? document.getElementById(modalId) : null;

			if (modalElement) {
				bootstrap.Modal.getOrCreateInstance(modalElement).show();
			}
		});
	</script>
@endpush
