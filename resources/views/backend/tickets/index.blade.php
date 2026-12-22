@extends('backend.layouts.main_admin')

@section('title', 'Tiket Saya - Helpdesk')

@section('content')
	@if (session('status'))
		<div class="alert alert-success">{{ session('status') }}</div>
	@endif

	<div class="card border border-gray-200 shadow-sm">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<div>
					<h3 class="fw-bolder fs-3 text-gray-900 m-0">Daftar Tiket</h3>
					<div class="text-gray-600 fw-semibold fs-7 mt-1">{{ $tickets->total() }} tiket ditemukan</div>
				</div>
			</div>
			<div class="card-toolbar">
				@can('create', \App\Models\Ticket::class)
					<button type="button" class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#createTicketModal">
						<i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Buat Tiket
					</button>
				@endcan
				@can('deleteAny', \App\Models\Ticket::class)
					<button type="button" id="bulkDeleteTicketButton" class="btn btn-sm btn-danger shadow-sm d-none ms-2" data-bs-toggle="modal" data-bs-target="#bulkDeleteTicketModal">
						<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Terpilih
					</button>
				@endcan
			</div>
		</div>
		<div class="card-body py-4">
			<form method="GET" action="{{ route('tickets.index') }}" class="border border-gray-200 rounded bg-white p-5 row g-3 align-items-end mb-8">
				<div class="col-md-3">
					<label for="search" class="form-label fw-bold text-gray-800">Cari Tiket</label>
					<input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" class="form-control form-control-solid border-gray-300" placeholder="Nomor atau subjek">
				</div>
				<div class="col-md-3">
					<label for="status" class="form-label fw-bold text-gray-800">Status</label>
					<select id="status" name="status" class="form-select form-select-solid border-gray-300">
						<option value="">Semua status</option>
						@foreach ($ticketStatuses as $ticketStatus)
							<option value="{{ $ticketStatus->code }}" @selected(($filters['status'] ?? '') === $ticketStatus->code)>{{ $ticketStatus->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-3">
					<label for="category" class="form-label fw-bold text-gray-800">Kategori</label>
					<select id="category" name="category" class="form-select form-select-solid border-gray-300">
						<option value="">Semua kategori</option>
						@foreach ($categories as $category)
							<option value="{{ $category->name }}" @selected(($filters['category'] ?? '') === $category->name)>{{ $category->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-3 d-flex gap-3">
					<button type="submit" class="btn btn-primary">
						<i class="ki-duotone ki-filter fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Terapkan
					</button>
					<a href="{{ route('tickets.index') }}" class="btn btn-light">
						<i class="ki-duotone ki-arrow-circle-left fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Reset
					</a>
				</div>
			</form>

			<div class="table-responsive border rounded">
				<table id="ticketTable" class="table align-middle table-row-bordered fs-6 gy-5 mb-0">
					<thead>
						<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase bg-light">
							@can('deleteAny', \App\Models\Ticket::class)
								<th class="w-30px text-center" data-dt-order="disable">
									<div class="form-check form-check-sm form-check-custom form-check-solid d-inline-block">
										<input class="form-check-input" type="checkbox" id="selectAllTickets" aria-label="Pilih semua tiket">
									</div>
								</th>
							@endcan
							<th>Kode</th>
							<th>Subjek</th>
							<th>Kategori</th>
							<th>Prioritas</th>
							<th>Status</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@foreach ($tickets as $ticket)
							<tr class="bg-hover-light-primary">
								@can('deleteAny', \App\Models\Ticket::class)
									<td class="text-center">
										<div class="form-check form-check-sm form-check-custom form-check-solid d-inline-block">
											<input class="form-check-input ticket-row-checkbox" type="checkbox" value="{{ $ticket->id }}" aria-label="Pilih tiket {{ $ticket->displayNumber() }}">
										</div>
									</td>
								@endcan
								<td><span class="fw-bold text-gray-900">{{ $ticket->displayNumber() }}</span></td>
								<td>
									<a href="{{ route('tickets.show', $ticket) }}" class="fw-bold text-gray-900 text-hover-primary fs-6">{{ $ticket->subject }}</a>
									<div class="text-gray-600 fs-8 mt-1">Dibuat {{ $ticket->created_at->format('d M Y') }}</div>
								</td>
								<td><span class="fw-semibold text-gray-800">{{ $ticket->category }}</span></td>
								<td>
									<span class="badge fw-bold px-3 py-2 {{ $ticket->priority === 'high' ? 'badge-danger' : ($ticket->priority === 'medium' ? 'badge-warning' : 'badge-primary') }}">
										{{ $ticket->priorityMaster->name }}
									</span>
								</td>
								<td>
									<span class="badge fw-bold px-3 py-2 {{ $ticket->status === 'resolved' ? 'badge-success' : ($ticket->status === 'in_progress' ? 'badge-warning' : 'badge-danger') }}">
										{{ $ticket->statusMaster->name }}
									</span>
								</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<a href="{{ route('tickets.show', $ticket) }}" class="btn btn-icon btn-sm btn-primary" data-bs-toggle="tooltip" title="Detail Tiket" aria-label="Detail Tiket">
											<i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
										</a>
										@can('update', $ticket)
											<button type="button" class="btn btn-icon btn-sm btn-success js-edit-ticket"
												data-bs-toggle="modal"
												data-bs-target="#editTicketModal"
												title="Ubah Tiket"
												aria-label="Ubah Tiket"
												data-update-url="{{ route('tickets.update', $ticket) }}"
												data-subject="{{ $ticket->subject }}"
												data-description="{{ $ticket->description }}"
												data-category="{{ $ticket->category }}"
												data-priority="{{ $ticket->priority }}"
												data-status="{{ $ticket->status }}">
											<i class="ki-duotone ki-notepad-edit fs-4"><span class="path1"></span><span class="path2"></span></i>
										</button>
										@endcan
										@can('delete', $ticket)
											<button type="button" class="btn btn-icon btn-sm btn-danger js-delete-ticket"
												data-bs-toggle="modal"
												data-bs-target="#deleteTicketModal"
												title="Hapus Tiket"
												aria-label="Hapus Tiket"
												data-delete-url="{{ route('tickets.destroy', $ticket) }}"
												data-subject="{{ $ticket->subject }}">
											<i class="ki-duotone ki-trash fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
										</button>
										@endcan
									</div>
								</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</div>
			{{ $tickets->links() }}
		</div>
	</div>

	<div class="modal fade" id="createTicketModal" tabindex="-1" aria-labelledby="createTicketModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<form id="createTicketForm" method="POST" action="{{ route('tickets.store') }}">
					@csrf
					<div class="modal-header">
						<h5 class="modal-title" id="createTicketModalLabel">Buat Tiket Baru</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="mb-6">
							<label for="create-subject" class="form-label required">Subjek</label>
							<input id="create-subject" name="subject" type="text" class="form-control form-control-solid" maxlength="255" required>
							<div class="invalid-feedback" data-error-for="subject"></div>
						</div>
						<div class="mb-6">
							<label for="create-description" class="form-label required">Deskripsi Kendala</label>
							<textarea id="create-description" name="description" rows="5" class="form-control form-control-solid" maxlength="10000" required></textarea>
							<div class="invalid-feedback" data-error-for="description"></div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-6">
								<label for="create-category" class="form-label required">Kategori</label>
								<select id="create-category" name="category" class="form-select form-select-solid" required>
									<option value="">Pilih kategori</option>
									@foreach ($categories as $category)
										<option value="{{ $category->name }}">{{ $category->name }}</option>
									@endforeach
								</select>
								<div class="invalid-feedback" data-error-for="category"></div>
							</div>
							<div class="col-md-4 mb-6">
								<label for="create-priority" class="form-label required">Prioritas</label>
								<select id="create-priority" name="priority" class="form-select form-select-solid" required>
									@foreach ($priorities as $priority)
										<option value="{{ $priority->code }}" @selected($priority->code === 'medium')>{{ $priority->name }}</option>
									@endforeach
								</select>
								<div class="invalid-feedback" data-error-for="priority"></div>
							</div>
							<div class="col-md-4 mb-6">
								<input type="hidden" name="status" value="open">
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary" data-submit-label="Kirim Tiket">
							<i class="ki-duotone ki-send fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Kirim Tiket
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="editTicketModal" tabindex="-1" aria-labelledby="editTicketModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<form id="editTicketForm" method="POST">
					@csrf
					@method('PUT')
					<div class="modal-header">
						<h5 class="modal-title" id="editTicketModalLabel">Ubah Tiket</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<div class="mb-6">
							<label for="edit-subject" class="form-label required">Subjek</label>
							<input id="edit-subject" name="subject" type="text" class="form-control form-control-solid" maxlength="255" required>
							<div class="invalid-feedback" data-error-for="subject"></div>
						</div>
						<div class="mb-6">
							<label for="edit-description" class="form-label required">Deskripsi Kendala</label>
							<textarea id="edit-description" name="description" rows="5" class="form-control form-control-solid" maxlength="10000" required></textarea>
							<div class="invalid-feedback" data-error-for="description"></div>
						</div>
						<div class="row">
							<div class="col-md-4 mb-6">
								<label for="edit-category" class="form-label required">Kategori</label>
								<select id="edit-category" name="category" class="form-select form-select-solid" required>
									@foreach ($categories as $category)
										<option value="{{ $category->name }}">{{ $category->name }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-4 mb-6">
								<label for="edit-priority" class="form-label required">Prioritas</label>
								<select id="edit-priority" name="priority" class="form-select form-select-solid" required>
									@foreach ($priorities as $priority)
										<option value="{{ $priority->code }}">{{ $priority->name }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-4 mb-6">
								<label for="edit-status" class="form-label required">Status</label>
								<select id="edit-status" name="status" class="form-select form-select-solid" required>
									@foreach ($ticketStatuses as $ticketStatus)
										<option value="{{ $ticketStatus->code }}">{{ $ticketStatus->name }}</option>
									@endforeach
								</select>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary" data-submit-label="Simpan Perubahan">
							<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan Perubahan
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<div class="modal fade" id="deleteTicketModal" tabindex="-1" aria-labelledby="deleteTicketModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form id="deleteTicketForm" method="POST">
					@csrf
					@method('DELETE')
					<div class="modal-header">
						<h5 class="modal-title" id="deleteTicketModalLabel">Hapus Tiket</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<p class="mb-0">Yakin ingin menghapus tiket <strong id="deleteTicketSubject"></strong>?</p>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-danger" data-submit-label="Hapus Tiket">
							<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Tiket
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	@can('deleteAny', \App\Models\Ticket::class)
		<div class="modal fade" id="bulkDeleteTicketModal" tabindex="-1" aria-labelledby="bulkDeleteTicketModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form id="bulkDeleteTicketForm" method="POST" action="{{ route('tickets.bulk-destroy') }}">
						@csrf
						@method('DELETE')
						<div class="modal-header">
							<h5 class="modal-title" id="bulkDeleteTicketModalLabel">Hapus Tiket Terpilih</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<p class="mb-0"><strong id="bulkDeleteTicketCount">0</strong> tiket akan dihapus secara permanen.</p>
							<div id="bulkDeleteTicketIds"></div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">
								<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
							</button>
							<button type="submit" class="btn btn-danger">
								<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>Hapus Terpilih
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	@endcan
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
				|| document.querySelector('input[name="_token"]')?.value;
			const selectAll = document.getElementById('selectAllTickets');

			if (window.jQuery && window.jQuery.fn.DataTable) {
				const columnDefs = [
					{targets: -1, orderable: false, searchable: false},
				];

				if (selectAll) {
					columnDefs.unshift({targets: 0, orderable: false, searchable: false});
				}

				jQuery('#ticketTable').DataTable({
					paging: false,
					info: false,
					searching: false,
					lengthChange: false,
					ordering: true,
					order: [[selectAll ? 1 : 0, 'desc']],
					columnDefs,
					language: {
						zeroRecords: 'Tidak ada tiket yang cocok',
						emptyTable: 'Tidak ada tiket yang cocok dengan pilihan ini.',
					},
				});
			}

			const rowCheckboxes = () => Array.from(document.querySelectorAll('.ticket-row-checkbox'));
			const bulkButton = document.getElementById('bulkDeleteTicketButton');

			const updateBulkSelection = () => {
				const selected = rowCheckboxes().filter((checkbox) => checkbox.checked);
				bulkButton.classList.toggle('d-none', selected.length === 0);
				document.getElementById('bulkDeleteTicketCount').textContent = selected.length;

				if (selectAll) {
					selectAll.checked = rowCheckboxes().length > 0 && selected.length === rowCheckboxes().length;
					selectAll.indeterminate = selected.length > 0 && selected.length < rowCheckboxes().length;
				}

				const idsContainer = document.getElementById('bulkDeleteTicketIds');
				if (idsContainer) {
					idsContainer.innerHTML = selected.map((checkbox) =>
						'<input type="hidden" name="ids[]" value="' + checkbox.value + '">'
					).join('');
				}
			};

			selectAll?.addEventListener('change', function () {
				rowCheckboxes().forEach((checkbox) => {
					checkbox.checked = selectAll.checked;
				});
				updateBulkSelection();
			});

			rowCheckboxes().forEach((checkbox) => {
				checkbox.addEventListener('change', updateBulkSelection);
			});

			const setSubmitting = (form, submitting) => {
				const button = form.querySelector('[type="submit"]');
				if (!button) return;
				button.disabled = submitting;
				button.innerHTML = submitting
					? '<span class="spinner-border spinner-border-sm"></span>'
					: (form.id === 'bulkDeleteTicketForm'
						? '<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Terpilih'
						: form.id === 'deleteTicketForm'
							? '<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Tiket'
							: form.id === 'editTicketForm'
								? '<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan Perubahan'
								: '<i class="ki-duotone ki-send fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Kirim Tiket');
			};

			const clearErrors = (form) => {
				form.querySelectorAll('.is-invalid').forEach((element) => element.classList.remove('is-invalid'));
				form.querySelectorAll('[data-error-for]').forEach((element) => {
					element.textContent = '';
				});
			};

			const showErrors = (form, errors) => {
				Object.entries(errors || {}).forEach(([field, messages]) => {
					const input = form.elements[field];
					if (input) input.classList.add('is-invalid');
					const error = form.querySelector('[data-error-for="' + field + '"]');
					if (error) {
						error.textContent = messages[0];
						error.classList.add('d-block');
					}
				});
			};

			const submitAjax = async (form) => {
				clearErrors(form);
				setSubmitting(form, true);

				try {
					const response = await fetch(form.action, {
						method: form.method,
						headers: {
							'Accept': 'application/json',
							'X-Requested-With': 'XMLHttpRequest',
							'X-CSRF-TOKEN': csrfToken,
						},
						body: new FormData(form),
					});

					const payload = await response.json();
					if (!response.ok) {
						showErrors(form, payload.errors);
						setSubmitting(form, false);
						Swal.fire({
							icon: 'error',
							title: 'Gagal',
							text: payload.message || 'Permintaan tidak dapat diproses.',
							confirmButtonText: 'OK'
						});
						return;
					}

					const modal = bootstrap.Modal.getInstance(form.closest('.modal'));
					if (modal) modal.hide();
					Swal.fire({
						icon: 'success',
						title: 'Berhasil',
						text: payload.message,
						confirmButtonText: 'OK',
						timer: 1800,
						timerProgressBar: true
					}).then(() => {
						window.location.href = payload.redirect_url;
					});
				} catch (error) {
					setSubmitting(form, false);
					Swal.fire({
						icon: 'error',
						title: 'Gagal',
						text: 'Permintaan gagal diproses. Silakan coba kembali.',
						confirmButtonText: 'OK'
					});
				}
			};

			document.querySelectorAll('.js-edit-ticket').forEach((button) => {
				button.addEventListener('click', function () {
					const form = document.getElementById('editTicketForm');
					form.action = this.dataset.updateUrl;
					form.elements.subject.value = this.dataset.subject;
					form.elements.description.value = this.dataset.description;
					form.elements.category.value = this.dataset.category;
					form.elements.priority.value = this.dataset.priority;
					if (form.elements.status) form.elements.status.value = this.dataset.status;
				});
			});

			document.querySelectorAll('.js-delete-ticket').forEach((button) => {
				button.addEventListener('click', function () {
					const form = document.getElementById('deleteTicketForm');
					form.action = this.dataset.deleteUrl;
					document.getElementById('deleteTicketSubject').textContent = this.dataset.subject;
				});
			});

			document.getElementById('createTicketForm')?.addEventListener('submit', function (event) {
				event.preventEvent?.();
				event.preventDefault();
				submitAjax(this);
			});

			document.getElementById('editTicketForm')?.addEventListener('submit', function (event) {
				event.preventDefault();
				submitAjax(this);
			});

			document.getElementById('deleteTicketForm')?.addEventListener('submit', function (event) {
				event.preventDefault();
				submitAjax(this);
			});

			document.getElementById('bulkDeleteTicketForm')?.addEventListener('submit', function (event) {
				event.preventDefault();
				submitAjax(this);
			});

			const showModalId = @json(request()->query('show_modal'));
			if (showModalId) {
				const modal = document.getElementById(showModalId);
				if (modal) bootstrap.Modal.getOrCreateInstance(modal).show();
			}
		});
	</script>
@endpush
