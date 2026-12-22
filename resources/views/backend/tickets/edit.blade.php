@extends('backend.layouts.main_admin')

@section('title', 'Ubah Tiket - Helpdesk')

@section('content')
	<div class="card">
		<div class="card-header">
			<h3 class="card-title fw-bold">Ubah Tiket</h3>
		</div>
		<div class="card-body">
			<form method="POST" action="{{ route('tickets.update', $ticket) }}">
				@csrf
				@method('PUT')
				<div class="mb-6">
					<label for="ticket-edit-subject" class="form-label required">Subjek</label>
					<input id="ticket-edit-subject" name="subject" type="text" value="{{ old('subject', $ticket->subject) }}" class="form-control form-control-solid @error('subject') is-invalid @enderror" maxlength="255" required>
					@error('subject')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>
				<div class="mb-6">
					<label for="ticket-edit-description" class="form-label required">Deskripsi Kendala</label>
					<textarea id="ticket-edit-description" name="description" rows="5" class="form-control form-control-solid @error('description') is-invalid @enderror" maxlength="10000" required>{{ old('description', $ticket->description) }}</textarea>
					@error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
				</div>
				<div class="row">
					<div class="col-md-4 mb-6">
						<label for="ticket-edit-category" class="form-label required">Kategori</label>
						<select id="ticket-edit-category" name="category" class="form-select form-select-solid @error('category') is-invalid @enderror" required>
							@foreach ($categories as $category)
								<option value="{{ $category->name }}" @selected(old('category', $ticket->category) === $category->name)>{{ $category->name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-4 mb-6">
						<label for="ticket-edit-priority" class="form-label required">Prioritas</label>
						<select id="ticket-edit-priority" name="priority" class="form-select form-select-solid @error('priority') is-invalid @enderror" required>
							@foreach ($priorities as $priority)
								<option value="{{ $priority->code }}" @selected(old('priority', $ticket->priority) === $priority->code)>{{ $priority->name }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-4 mb-6">
						<label for="ticket-edit-status" class="form-label required">Status</label>
						<select id="ticket-edit-status" name="status" class="form-select form-select-solid @error('status') is-invalid @enderror" required>
							@foreach ($ticketStatuses as $ticketStatus)
								<option value="{{ $ticketStatus->code }}" @selected(old('status', $ticket->status) === $ticketStatus->code)>{{ $ticketStatus->name }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="d-flex gap-3 mt-8">
					<button type="submit" class="btn btn-primary">
						<i class="ki-duotone ki-check-circle fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Simpan Perubahan
					</button>
					<a href="{{ route('tickets.show', $ticket) }}" class="btn btn-light">
						<i class="ki-duotone ki-cross fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Batal
					</a>
				</div>
			</form>
		</div>
	</div>
@endsection
