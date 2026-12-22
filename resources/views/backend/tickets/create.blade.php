@extends('backend.layouts.main_admin')

@section('title', 'Buat Tiket - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div>
				<h3 class="card-title fw-bold m-0">Buat Tiket Baru</h3>
				<div class="text-muted fs-7 mt-1">Isi detail kendala agar tim dapat menangani dengan tepat.</div>
			</div>
		</div>
		<div class="card-body">
			<form method="POST" action="{{ route('tickets.store') }}">
				@csrf
				<div class="mb-6">
					<label for="ticket-create-subject" class="form-label required">Subjek</label>
					<input id="ticket-create-subject" name="subject" type="text" value="{{ old('subject') }}" class="form-control form-control-solid @error('subject') is-invalid @enderror" maxlength="255" required>
					@error('subject')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>
				<div class="mb-6">
					<label for="ticket-create-description" class="form-label required">Deskripsi Kendala</label>
					<textarea id="ticket-create-description" name="description" rows="5" class="form-control form-control-solid @error('description') is-invalid @enderror" maxlength="10000" required>{{ old('description') }}</textarea>
					@error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>
				<div class="row">
					<div class="col-md-4 mb-6">
						<label for="ticket-create-category" class="form-label required">Kategori</label>
						<select id="ticket-create-category" name="category" class="form-select form-select-solid @error('category') is-invalid @enderror" required>
							<option value="">Pilih kategori</option>
							@foreach ($categories as $category)
								<option value="{{ $category->name }}" @selected(old('category') === $category->name)>{{ $category->name }}</option>
							@endforeach
						</select>
						@error('category')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
					</div>
					<div class="col-md-4 mb-6">
						<label for="ticket-create-priority" class="form-label required">Prioritas</label>
						<select id="ticket-create-priority" name="priority" class="form-select form-select-solid @error('priority') is-invalid @enderror" required>
							@foreach ($priorities as $priority)
								<option value="{{ $priority->code }}" @selected(old('priority', 'medium') === $priority->code)>{{ $priority->name }}</option>
							@endforeach
						</select>
						@error('priority')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
					</div>
					<input type="hidden" name="status" value="open">
				</div>
				<div class="d-flex gap-3 mt-8">
					<button type="submit" class="btn btn-primary">
						<i class="ki-duotone ki-send fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Kirim Tiket
					</button>
					<a href="{{ route('tickets.index') }}" class="btn btn-light">
						<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
					</a>
				</div>
			</form>
		</div>
	</div>
@endsection
