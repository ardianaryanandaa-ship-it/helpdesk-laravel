@extends('backend.layouts.main_admin')

@section('title', 'Detail Tiket - Helpdesk')

@section('content')
	@if (session('status'))
		<div class="alert alert-success">{{ session('status') }}</div>
	@endif
	@if ($errors->any())
		<div class="alert alert-danger">
			<div class="fw-bold mb-2">Periksa kembali data yang dimasukkan.</div>
			<ul class="mb-0 ps-5">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<div class="row g-5 align-items-start">
		<aside class="col-lg-3">
			<div class="card shadow-sm mb-5">
				<div class="card-body p-5">
					<div class="text-center pb-5 mb-5 border-bottom border-dashed">
						<h4 class="fw-bold text-gray-900 mb-3">Tiket {{ $ticket->displayNumber() }}</h4>
						<span class="badge {{ $ticket->status === 'resolved' ? 'badge-light-success' : ($ticket->status === 'in_progress' ? 'badge-light-warning' : 'badge-light-primary') }}">
							{{ $ticket->statusMaster->name }}
						</span>
					</div>

					<dl class="mb-0">
						<div class="mb-4">
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Pelapor</dt>
							<dd class="text-muted fs-7 mb-0">{{ $ticket->user->name }}</dd>
						</div>
						<div class="mb-4">
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Kategori Layanan</dt>
							<dd class="text-muted fs-7 mb-0">{{ $ticket->category }}</dd>
						</div>
						<div class="mb-4">
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Prioritas</dt>
							<dd class="mb-0">
								<span class="badge {{ $ticket->priority === 'high' ? 'badge-light-danger' : ($ticket->priority === 'medium' ? 'badge-light-warning' : 'badge-light-primary') }}">
									{{ $ticket->priorityMaster->name }}
								</span>
							</dd>
						</div>
						<div class="mb-4">
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Teknisi (Assignee)</dt>
							<dd class="text-success fw-semibold fs-7 mb-0">{{ $ticket->assignee?->name ?? 'Belum Ditugaskan' }}</dd>
						</div>
						<div class="mb-4">
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Dibuat Pada</dt>
							<dd class="text-muted fs-7 mb-0">{{ $ticket->created_at->format('d M Y, H:i') }}</dd>
						</div>
						<div>
							<dt class="text-gray-800 fw-bold fs-7 mb-1">Target SLA</dt>
							<dd class="text-muted fs-7 mb-0">
								@if ($ticket->priorityMaster->sla)
									Respons {{ $ticket->priorityMaster->sla->response_time_minutes }} menit
									<br>
									Penyelesaian {{ $ticket->priorityMaster->sla->resolution_time_minutes }} menit
								@else
									Belum diatur
								@endif
							</dd>
						</div>
					</dl>

					@can('update', $ticket)
						<form method="POST" action="{{ route('tickets.update', $ticket) }}" class="mt-6 pt-5 border-top">
							@csrf
							@method('PUT')
							<input type="hidden" name="subject" value="{{ $ticket->subject }}">
							<input type="hidden" name="description" value="{{ $ticket->description }}">
							<input type="hidden" name="category" value="{{ $ticket->category }}">
							<input type="hidden" name="priority" value="{{ $ticket->priority }}">
							<label for="ticket-status" class="form-label fw-bold fs-7">Ubah Status Tiket</label>
							<select id="ticket-status" name="status" class="form-select form-select-solid mb-3">
								@foreach ($ticketStatuses as $ticketStatus)
									<option value="{{ $ticketStatus->code }}" @selected(old('status', $ticket->status) === $ticketStatus->code)>{{ $ticketStatus->name }}</option>
								@endforeach
							</select>
							@error('status')<div class="text-danger fs-8 mb-2">{{ $message }}</div>@enderror
							<button type="submit" class="btn btn-dark btn-sm w-100">Simpan Status</button>
						</form>
					@endcan
				</div>
			</div>

			<div class="card shadow-sm">
				<div class="card-header min-h-60px">
					<h5 class="card-title fw-bold">Lampiran Bukti</h5>
					<span class="badge badge-light">{{ $ticket->attachments->count() }}</span>
				</div>
				<div class="card-body p-5">
					@forelse ($ticket->attachments as $attachment)
						<a href="{{ route('tickets.attachments.download', [$ticket, $attachment]) }}" class="d-flex align-items-center border rounded p-3 mb-3 text-decoration-none">
							<i class="bi bi-paperclip fs-3 text-primary me-3"></i>
							<div class="flex-grow-1 min-w-0">
								<div class="text-gray-900 fw-bold fs-7 text-truncate">{{ $attachment->original_name }}</div>
								<div class="text-muted fs-8">{{ number_format($attachment->size / 1024, 1) }} KB</div>
							</div>
						</a>
					@empty
						<div class="text-muted fs-7 py-3">Tidak ada lampiran file.</div>
					@endforelse

					@can('uploadAttachment', $ticket)
						<form method="POST" action="{{ route('tickets.attachments.store', $ticket) }}" enctype="multipart/form-data" class="mt-4 pt-4 border-top">
							@csrf
							<label for="ticket-attachment" class="form-label fw-bold fs-7">Tambah Lampiran</label>
							<input id="ticket-attachment" name="attachment" type="file" class="form-control form-control-solid" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.zip" required>
							@error('attachment')<div class="text-danger fs-8 mt-2">{{ $message }}</div>@enderror
							<div class="text-muted fs-8 mt-2">Maksimal 10 MB.</div>
							<button type="submit" class="btn btn-light-primary btn-sm mt-3">Unggah File</button>
						</form>
					@endcan
				</div>
			</div>
		</aside>

		<div class="col-lg-9">
			@can('update', $ticket)
				@if (! $ticket->assigned_agent_id)
					<div class="alert alert-warning d-flex align-items-center justify-content-between gap-4 mb-5">
						<div class="d-flex align-items-center gap-4">
							<i class="ki-duotone ki-information-5 fs-2x text-warning"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
							<div>
								<div class="fw-bold text-gray-900">Tiket Membutuhkan Triage</div>
								<div class="text-gray-700 fs-7">Klasifikasikan kategori dan prioritas, lalu tentukan teknisi penanggung jawab.</div>
							</div>
						</div>
						<a href="#ticket-triage" class="btn btn-warning btn-sm flex-shrink-0">Lakukan Triage</a>
					</div>
				@endif
			@endcan

			<div class="card shadow-sm mb-5">
				<div class="card-header">
					<div class="card-title d-block">
						<h3 class="fw-bold text-gray-900 mb-1">{{ $ticket->subject }}</h3>
						<div class="text-muted fs-7">Dibuat oleh {{ $ticket->user->name }} · {{ $ticket->created_at->format('d M Y, H:i') }}</div>
					</div>
					<div class="card-toolbar d-flex gap-2">
						@can('update', $ticket)
							<a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-light-primary">Ubah Tiket</a>
						@endcan
						@can('delete', $ticket)
							<button type="button" class="btn btn-sm btn-light-danger js-delete-detail-ticket" data-delete-url="{{ route('tickets.destroy', $ticket) }}">Hapus</button>
						@endcan
					</div>
				</div>
				<div class="card-body">
					<div class="alert alert-success d-flex align-items-start gap-4 mb-0">
						<i class="ki-duotone ki-information-2 fs-2x text-success"><span class="path1"></span><span class="path2"></span></i>
						<div>
							<div class="fw-bold text-gray-900 mb-1">Deskripsi Masalah</div>
							<div class="text-gray-800 text-break" style="white-space: pre-line;">{{ $ticket->description }}</div>
						</div>
					</div>

					@can('update', $ticket)
						<div id="ticket-triage" class="border rounded p-5 mt-6">
							<div class="mb-4">
								<h4 class="fw-bold text-gray-900 mb-1">Klasifikasi & Penugasan</h4>
								<div class="text-muted fs-7">Pastikan kategori, prioritas, dan teknisi sudah sesuai.</div>
							</div>
							<form method="POST" action="{{ route('tickets.update', $ticket) }}" class="row g-4 align-items-end">
								@csrf
								@method('PUT')
								<input type="hidden" name="subject" value="{{ $ticket->subject }}">
								<input type="hidden" name="description" value="{{ $ticket->description }}">
								<input type="hidden" name="status" value="{{ $ticket->status }}">
								<div class="col-md-6">
									<label for="ticket-category" class="form-label">Kategori Layanan</label>
									<select id="ticket-category" name="category" class="form-select form-select-solid" required>
										@foreach ($categories as $category)
											<option value="{{ $category->name }}" @selected(old('category', $ticket->category) === $category->name)>{{ $category->name }}</option>
										@endforeach
									</select>
									@error('category')<div class="text-danger fs-8 mt-2">{{ $message }}</div>@enderror
								</div>
								<div class="col-md-6">
									<label for="ticket-priority" class="form-label">Prioritas</label>
									<select id="ticket-priority" name="priority" class="form-select form-select-solid" required>
										@foreach ($priorities as $priority)
											<option value="{{ $priority->code }}" @selected(old('priority', $ticket->priority) === $priority->code)>{{ $priority->name }}</option>
										@endforeach
									</select>
									@error('priority')<div class="text-danger fs-8 mt-2">{{ $message }}</div>@enderror
								</div>
								@can('tickets.assign')
									<div class="col-md-6">
										<label for="ticket-agent" class="form-label">Teknisi Penanggung Jawab</label>
										<select id="ticket-agent" name="assigned_agent_id" class="form-select form-select-solid">
											<option value="">Belum ditugaskan</option>
											@foreach ($agents as $agent)
												<option value="{{ $agent->id }}" @selected((string) old('assigned_agent_id', $ticket->assigned_agent_id) === (string) $agent->id)>{{ $agent->name }}</option>
											@endforeach
										</select>
										@error('assigned_agent_id')<div class="text-danger fs-8 mt-2">{{ $message }}</div>@enderror
									</div>
								@endcan
								<div class="col-12">
									<button type="submit" class="btn btn-warning">Simpan Triage</button>
								</div>
							</form>
						</div>
					@endcan
				</div>

				<div class="card-header border-top min-h-60px">
					<div class="card-title">
						<h4 class="fw-bold mb-0">Diskusi Tiket</h4>
					</div>
					<span class="badge badge-light">{{ $ticket->comments->count() }} balasan</span>
				</div>
				<div class="card-body">
					@forelse ($ticket->comments as $comment)
						<div class="border rounded p-4 mb-4 {{ $comment->is_internal ? 'bg-light-warning border-warning' : 'bg-light' }}">
							<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
								<div class="d-flex align-items-center gap-2">
									<span class="fw-bold text-gray-900">{{ $comment->user->name }}</span>
									@if ($comment->is_internal)
										<span class="badge badge-light-warning">Catatan Internal</span>
									@endif
								</div>
								<time class="text-muted fs-8" datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->format('d M Y, H:i') }}</time>
							</div>
							<div class="text-gray-700 text-break" style="white-space: pre-line;">{{ $comment->body }}</div>
						</div>
					@empty
						<div class="text-center text-muted fs-7 py-5">Belum ada balasan. Mulai percakapan dengan mengirim balasan di bawah.</div>
					@endforelse
				</div>
				@can('comment', $ticket)
					<div class="card-footer">
						<form method="POST" action="{{ route('tickets.comments.store', $ticket) }}">
							@csrf
							<label for="comment-body" class="visually-hidden">Tulis balasan</label>
							<textarea id="comment-body" name="body" rows="3" class="form-control form-control-solid mb-3" maxlength="5000" placeholder="Tulis balasan..." required>{{ old('body') }}</textarea>
							@error('body')<div class="text-danger fs-7 mb-3">{{ $message }}</div>@enderror
							<div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
								@can('tickets.comment-internal')
									<label class="form-check form-check-custom form-check-solid">
										<input type="checkbox" name="is_internal" value="1" class="form-check-input" @checked(old('is_internal'))>
										<span class="form-check-label">Catatan internal</span>
									</label>
								@endcan
								<button type="submit" class="btn btn-success">Kirim Balasan</button>
							</div>
						</form>
					</div>
				@endcan
			</div>
		</div>
	</div>
@endsection

@push('scripts')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const deleteButton = document.querySelector('.js-delete-detail-ticket');
			deleteButton?.addEventListener('click', async function () {
				const confirmation = await Swal.fire({
					icon: 'warning',
					title: 'Hapus Tiket?',
					text: 'Tiket ini akan dihapus secara permanen.',
					showCancelButton: true,
					confirmButtonText: 'Hapus',
					cancelButtonText: 'Batal',
					confirmButtonColor: '#f8285a'
				});

				if (!confirmation.isConfirmed) return;

				const formData = new FormData();
				formData.append('_method', 'DELETE');
				formData.append('_token', document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}');

				const response = await fetch(this.dataset.deleteUrl, {
					method: 'POST',
					headers: {
						'Accept': 'application/json',
						'X-Requested-With': 'XMLHttpRequest',
					},
					body: formData,
				});

				if (response.ok) {
					const payload = await response.json();
					Swal.fire({
						icon: 'success',
						title: 'Berhasil',
						text: payload.message,
						timer: 1800,
						timerProgressBar: true
					}).then(() => {
						window.location.href = payload.redirect_url;
					});
				} else {
					const payload = await response.json().catch(() => ({}));
					Swal.fire({
						icon: 'error',
						title: 'Gagal',
						text: payload.message || 'Tiket gagal dihapus.',
						confirmButtonText: 'OK'
					});
				}
			});
		});
	</script>
@endpush
