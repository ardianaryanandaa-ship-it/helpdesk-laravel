@extends('backend.layouts.main_admin')

@section('title', 'SLA - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<div>
					<h3 class="fw-bold m-0">SLA per Prioritas</h3>
					<div class="text-muted fs-7 mt-1">Atur target waktu respons dan penyelesaian dalam menit.</div>
				</div>
			</div>
			<div class="card-toolbar">
				<a href="{{ route('priorities.index') }}" class="btn btn-sm btn-light-primary">Kelola Prioritas</a>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif
			<div class="table-responsive">
				<table id="slaTable" class="table align-middle table-row-bordered fs-6 gy-5">
					<thead>
						<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase">
							<th>Kode Prioritas</th>
							<th>Nama Prioritas</th>
							<th>Target Respons</th>
							<th>Target Penyelesaian</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@forelse ($priorities as $priority)
							<tr>
								<td><code>{{ $priority->code }}</code></td>
								<td>{{ $priority->name }}</td>
								<td>{{ $priority->sla?->response_time_minutes !== null ? $priority->sla->response_time_minutes.' menit' : 'Belum diatur' }}</td>
								<td>{{ $priority->sla?->resolution_time_minutes !== null ? $priority->sla->resolution_time_minutes.' menit' : 'Belum diatur' }}</td>
								<td class="text-end">
									<button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#editSlaModal-{{ $priority->id }}">
										Atur SLA
									</button>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="5" class="text-center text-muted">Belum ada prioritas untuk diatur SLA-nya.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>

	@foreach ($priorities as $priority)
		<div class="modal fade" id="editSlaModal-{{ $priority->id }}" tabindex="-1" aria-labelledby="editSlaModalLabel-{{ $priority->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('slas.update', $priority) }}">
						@csrf
						@method('PUT')
						<input type="hidden" name="modal" value="editSlaModal-{{ $priority->id }}">
						<div class="modal-header">
							<h5 class="modal-title" id="editSlaModalLabel-{{ $priority->id }}">Atur SLA - {{ $priority->name }}</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<div class="mb-5">
								<label for="sla-response-time-{{ $priority->id }}" class="form-label required">Target Waktu Respons (menit)</label>
								<input id="sla-response-time-{{ $priority->id }}" name="response_time_minutes" type="text" value="{{ old('modal') === 'editSlaModal-'.$priority->id ? old('response_time_minutes', $priority->sla?->response_time_minutes) : $priority->sla?->response_time_minutes }}" class="form-control form-control-solid @if (old('modal') === 'editSlaModal-'.$priority->id && $errors->has('response_time_minutes')) is-invalid @endif" maxlength="32" placeholder="Contoh: 15 menit atau 2 jam" required>
								@if (old('modal') === 'editSlaModal-'.$priority->id)
									@error('response_time_minutes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
								@endif
								<div class="form-text">Satuan yang diterima: menit, jam, atau hari. Angka saja dihitung sebagai menit.</div>
							</div>
							<div>
								<label for="sla-resolution-time-{{ $priority->id }}" class="form-label required">Target Waktu Penyelesaian (menit)</label>
								<input id="sla-resolution-time-{{ $priority->id }}" name="resolution_time_minutes" type="text" value="{{ old('modal') === 'editSlaModal-'.$priority->id ? old('resolution_time_minutes', $priority->sla?->resolution_time_minutes) : $priority->sla?->resolution_time_minutes }}" class="form-control form-control-solid @if (old('modal') === 'editSlaModal-'.$priority->id && $errors->has('resolution_time_minutes')) is-invalid @endif" maxlength="32" placeholder="Contoh: 4 jam atau 1 hari" required>
								@if (old('modal') === 'editSlaModal-'.$priority->id)
									@error('resolution_time_minutes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
								@endif
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
							<button type="submit" class="btn btn-primary">Simpan SLA</button>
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
				jQuery('#slaTable').DataTable({
					columnDefs: [{targets: -1, orderable: false, searchable: false}],
					language: {
						search: 'Cari:',
						lengthMenu: 'Tampilkan _MENU_ data',
						info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ SLA',
						zeroRecords: 'SLA tidak ditemukan',
						emptyTable: 'Belum ada data SLA',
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
