@extends('backend.layouts.main_admin')

@section('title', 'Status Tiket - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<div>
					<h3 class="fw-bold m-0">Status Tiket</h3>
					<div class="text-muted fs-7 mt-1">{{ $ticketStatuses->count() }} status tersedia</div>
				</div>
			</div>
			<div class="card-toolbar">
				<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createTicketStatusModal">
					<i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Tambah Status
				</button>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif
			@if ($errors->has('ticket_status'))
				<div class="alert alert-danger">{{ $errors->first('ticket_status') }}</div>
			@endif
			<div class="table-responsive">
				<table id="ticketStatusTable" class="table align-middle table-row-bordered fs-6 gy-5">
					<thead>
						<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase">
							<th>Urutan</th>
							<th>Kode</th>
							<th>Nama Status</th>
							<th>Jumlah Tiket</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@foreach ($ticketStatuses as $ticketStatus)
							<tr>
								<td>{{ $ticketStatus->sort_order }}</td>
								<td><code>{{ $ticketStatus->code }}</code></td>
								<td>{{ $ticketStatus->name }}</td>
								<td>{{ $ticketStatus->tickets_count }}</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<button type="button" class="btn btn-icon btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#editTicketStatusModal-{{ $ticketStatus->id }}" aria-label="Ubah {{ $ticketStatus->name }}">
											<i class="ki-duotone ki-notepad-edit fs-4"><span class="path1"></span><span class="path2"></span></i>
										</button>
										<button type="button" class="btn btn-icon btn-sm btn-light-danger" data-bs-toggle="modal" data-bs-target="#deleteTicketStatusModal-{{ $ticketStatus->id }}" aria-label="Hapus {{ $ticketStatus->name }}">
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

	<div class="modal fade" id="createTicketStatusModal" tabindex="-1" aria-labelledby="createTicketStatusModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form method="POST" action="{{ route('ticket-statuses.store') }}">
					@csrf
					<input type="hidden" name="modal" value="createTicketStatusModal">
					<div class="modal-header">
						<h5 class="modal-title" id="createTicketStatusModalLabel">Tambah Status Tiket</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="mb-5">
							<label for="new-ticket-status-code" class="form-label required">Kode</label>
							<input id="new-ticket-status-code" name="code" type="text" value="{{ old('modal') === 'createTicketStatusModal' ? old('code') : '' }}" class="form-control form-control-solid @if (old('modal') === 'createTicketStatusModal' && $errors->has('code')) is-invalid @endif" maxlength="20" pattern="[A-Za-z0-9_-]+" required>
							<div class="form-text">Gunakan huruf, angka, tanda hubung, atau garis bawah. Kode tidak dapat diubah setelah disimpan.</div>
							@if (old('modal') === 'createTicketStatusModal')
								@error('code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							@endif
						</div>
						<div class="mb-5">
							<label for="new-ticket-status-name" class="form-label required">Nama Status</label>
							<input id="new-ticket-status-name" name="name" type="text" value="{{ old('modal') === 'createTicketStatusModal' ? old('name') : '' }}" class="form-control form-control-solid @if (old('modal') === 'createTicketStatusModal' && $errors->has('name')) is-invalid @endif" maxlength="100" required>
							@if (old('modal') === 'createTicketStatusModal')
								@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
							@endif
						</div>
						<div>
							<label for="new-ticket-status-order" class="form-label required">Urutan</label>
							<input id="new-ticket-status-order" name="sort_order" type="number" min="0" max="65535" value="{{ old('modal') === 'createTicketStatusModal' ? old('sort_order', 0) : 0 }}" class="form-control form-control-solid @if (old('modal') === 'createTicketStatusModal' && $errors->has('sort_order')) is-invalid @endif" required>
							@if (old('modal') === 'createTicketStatusModal')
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

	@foreach ($ticketStatuses as $ticketStatus)
		<div class="modal fade" id="editTicketStatusModal-{{ $ticketStatus->id }}" tabindex="-1" aria-labelledby="editTicketStatusModalLabel-{{ $ticketStatus->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('ticket-statuses.update', $ticketStatus) }}">
						@csrf
						@method('PUT')
						<input type="hidden" name="modal" value="editTicketStatusModal-{{ $ticketStatus->id }}">
						<div class="modal-header">
							<h5 class="modal-title" id="editTicketStatusModalLabel-{{ $ticketStatus->id }}">Ubah Status Tiket</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<div class="mb-5">
								<label for="ticket-status-code-{{ $ticketStatus->id }}" class="form-label">Kode</label>
								<input id="ticket-status-code-{{ $ticketStatus->id }}" type="text" value="{{ $ticketStatus->code }}" class="form-control form-control-solid" disabled>
							</div>
							<div class="mb-5">
								<label for="ticket-status-name-{{ $ticketStatus->id }}" class="form-label required">Nama Status</label>
								<input id="ticket-status-name-{{ $ticketStatus->id }}" name="name" type="text" value="{{ old('modal') === 'editTicketStatusModal-'.$ticketStatus->id ? old('name', $ticketStatus->name) : $ticketStatus->name }}" class="form-control form-control-solid @if (old('modal') === 'editTicketStatusModal-'.$ticketStatus->id && $errors->has('name')) is-invalid @endif" maxlength="100" required>
								@if (old('modal') === 'editTicketStatusModal-'.$ticketStatus->id)
									@error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
								@endif
							</div>
							<div>
								<label for="ticket-status-order-{{ $ticketStatus->id }}" class="form-label required">Urutan</label>
								<input id="ticket-status-order-{{ $ticketStatus->id }}" name="sort_order" type="number" min="0" max="65535" value="{{ old('modal') === 'editTicketStatusModal-'.$ticketStatus->id ? old('sort_order', $ticketStatus->sort_order) : $ticketStatus->sort_order }}" class="form-control form-control-solid @if (old('modal') === 'editTicketStatusModal-'.$ticketStatus->id && $errors->has('sort_order')) is-invalid @endif" required>
								@if (old('modal') === 'editTicketStatusModal-'.$ticketStatus->id)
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

		<div class="modal fade" id="deleteTicketStatusModal-{{ $ticketStatus->id }}" tabindex="-1" aria-labelledby="deleteTicketStatusModalLabel-{{ $ticketStatus->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('ticket-statuses.destroy', $ticketStatus) }}">
						@csrf
						@method('DELETE')
						<div class="modal-header">
							<h5 class="modal-title" id="deleteTicketStatusModalLabel-{{ $ticketStatus->id }}">Hapus Status Tiket</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<p class="mb-0">Hapus status <strong>{{ $ticketStatus->name }}</strong>? Data bawaan sistem dan status yang digunakan tiket tidak dapat dihapus.</p>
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
				jQuery('#ticketStatusTable').DataTable({
					order: [[0, 'asc']],
					columnDefs: [{targets: -1, orderable: false, searchable: false}],
					language: {
						search: 'Cari:',
						lengthMenu: 'Tampilkan _MENU_ data',
						info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ status',
						zeroRecords: 'Status tidak ditemukan',
						emptyTable: 'Belum ada data status tiket',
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
