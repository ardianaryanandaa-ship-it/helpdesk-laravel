@extends('backend.layouts.main_admin')

@section('title', 'Kategori Masalah - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<div>
					<h3 class="fw-bold m-0">Kategori Masalah</h3>
					<div class="text-muted fs-7 mt-1">{{ $categories->count() }} kategori tersedia</div>
				</div>
			</div>
			<div class="card-toolbar">
				<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
					<i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Tambah Kategori
				</button>
			</div>
		</div>
		<div class="card-body">
			@if (session('status'))
				<div class="alert alert-success">{{ session('status') }}</div>
			@endif
			@if ($errors->has('category'))
				<div class="alert alert-danger">{{ $errors->first('category') }}</div>
			@endif
			<div class="table-responsive">
				<table id="categoryTable" class="table align-middle table-row-bordered fs-6 gy-5">
					<thead>
						<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase">
							<th>No.</th>
							<th>Nama Kategori</th>
							<th>Jumlah Tiket</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@foreach ($categories as $category)
							<tr>
								<td>{{ $loop->iteration }}</td>
								<td>{{ $category->name }}</td>
								<td>{{ $ticketCounts[$category->name] ?? 0 }}</td>
								<td class="text-end">
									<div class="d-inline-flex gap-2">
										<a href="{{ route('tickets.index', ['category' => $category->name]) }}" class="btn btn-icon btn-sm btn-light-primary" aria-label="Lihat tiket kategori {{ $category->name }}">
											<i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
										</a>
										<button type="button" class="btn btn-icon btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal-{{ $category->id }}" aria-label="Ubah kategori {{ $category->name }}">
											<i class="ki-duotone ki-notepad-edit fs-4"><span class="path1"></span><span class="path2"></span></i>
										</button>
										<button type="button" class="btn btn-icon btn-sm btn-light-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal-{{ $category->id }}" aria-label="Hapus kategori {{ $category->name }}">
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

	<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<form method="POST" action="{{ route('categories.store') }}">
					@csrf
					<input type="hidden" name="modal" value="createCategoryModal">
					<div class="modal-header">
						<h5 class="modal-title" id="createCategoryModalLabel">Tambah Kategori</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
					</div>
					<div class="modal-body">
						<label for="new-category-name" class="form-label required">Nama Kategori</label>
						<input id="new-category-name" name="name" type="text" value="{{ old('modal') === 'createCategoryModal' ? old('name') : '' }}" class="form-control form-control-solid @if (old('modal') === 'createCategoryModal' && $errors->has('name')) is-invalid @endif" maxlength="100" required>
						@if (old('modal') === 'createCategoryModal')
							@error('name')
								<div class="invalid-feedback d-block">{{ $message }}</div>
							@enderror
						@endif
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">
							<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
						</button>
						<button type="submit" class="btn btn-primary">
							<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	@foreach ($categories as $category)
		<div class="modal fade" id="editCategoryModal-{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel-{{ $category->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('categories.update', $category) }}">
						@csrf
						@method('PUT')
						<input type="hidden" name="modal" value="editCategoryModal-{{ $category->id }}">
						<div class="modal-header">
							<h5 class="modal-title" id="editCategoryModalLabel-{{ $category->id }}">Ubah Kategori</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<label for="category-name-{{ $category->id }}" class="form-label required">Nama Kategori</label>
							<input id="category-name-{{ $category->id }}" name="name" type="text" value="{{ old('modal') === 'editCategoryModal-'.$category->id ? old('name', $category->name) : $category->name }}" class="form-control form-control-solid @if (old('modal') === 'editCategoryModal-'.$category->id && $errors->has('name')) is-invalid @endif" maxlength="100" required>
							@if (old('modal') === 'editCategoryModal-'.$category->id)
								@error('name')
									<div class="invalid-feedback d-block">{{ $message }}</div>
								@enderror
							@endif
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

		<div class="modal fade" id="deleteCategoryModal-{{ $category->id }}" tabindex="-1" aria-labelledby="deleteCategoryModalLabel-{{ $category->id }}" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<form method="POST" action="{{ route('categories.destroy', $category) }}">
						@csrf
						@method('DELETE')
						<div class="modal-header">
							<h5 class="modal-title" id="deleteCategoryModalLabel-{{ $category->id }}">Hapus Kategori</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
						</div>
						<div class="modal-body">
							<p class="mb-0">Yakin ingin menghapus kategori <strong>{{ $category->name }}</strong>? Kategori yang masih digunakan oleh tiket tidak dapat dihapus.</p>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-light" data-bs-dismiss="modal">
								<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
							</button>
							<button type="submit" class="btn btn-danger">
								<i class="ki-duotone ki-trash fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Hapus Kategori
							</button>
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
				jQuery('#categoryTable').DataTable({
					order: [[1, 'asc']],
					columnDefs: [
						{targets: 0, orderable: false, searchable: false},
						{targets: -1, orderable: false, searchable: false},
					],
					drawCallback: function () {
						const api = this.api();
						const start = api.page.info().start;

						api.column(0, {page: 'current'}).nodes().each(function (cell, index) {
							cell.innerHTML = start + index + 1;
						});
					},
					language: {
						search: 'Cari:',
						lengthMenu: 'Tampilkan _MENU_ data',
						info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori',
						zeroRecords: 'Kategori tidak ditemukan',
						emptyTable: 'Belum ada kategori masalah',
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
