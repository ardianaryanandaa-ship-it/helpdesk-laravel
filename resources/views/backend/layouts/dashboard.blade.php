@extends('backend.layouts.main_admin')

@section('title', 'Dashboard - Helpdesk')

@section('toolbar')
	<!--begin::Toolbar-->
	<div class="toolbar py-5 py-lg-5" id="kt_toolbar">
		<div id="kt_toolbar_container" class="container-xxl py-5">
			<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-8">
				<div>
					<div class="text-muted fw-semibold fs-7 text-uppercase mb-2">Ringkasan Helpdesk</div>
					<h1 class="fw-bold text-gray-900 mb-1">Selamat datang, {{ auth()->user()->name }}</h1>
					<div class="text-muted">Pantau dan kelola permintaan dukungan dari satu dashboard.</div>
				</div>
				<a href="{{ route('tickets.index', ['show_modal' => 'createTicketModal']) }}" class="btn btn-primary mt-5 mt-md-0">
					<i class="ki-duotone ki-plus fs-3 me-2"><span class="path1"></span><span class="path2"></span></i>
					Buat Tiket Baru
				</a>
			</div>
			<div class="row gy-5 g-xl-10">
				<div class="col-xl-3 col-sm-6">
					<div class="card card-flush h-100 shadow-sm">
						<div class="card-body d-flex align-items-center">
							<span class="symbol symbol-50px me-4"><span class="symbol-label bg-light-primary"><i class="ki-duotone ki-element-11 fs-2 text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span></span>
							<div>
								<span class="fs-6 fw-semibold text-muted d-block">Total Tiket</span>
								<span class="fs-2hx fw-bold text-gray-900">{{ $counts['total'] }}</span>
							</div>
						</div>
					</div>
				</div>
				@foreach ($ticketStatuses as $ticketStatus)
					<div class="col-xl-3 col-sm-6">
						<div class="card card-flush h-100 shadow-sm">
							<div class="card-body d-flex align-items-center">
								<span class="symbol symbol-50px me-4">
									<span class="symbol-label {{ $ticketStatus['code'] === 'resolved' ? 'bg-light-success' : ($ticketStatus['code'] === 'in_progress' ? 'bg-light-warning' : 'bg-light-danger') }}">
										<i class="ki-duotone {{ $ticketStatus['code'] === 'resolved' ? 'ki-check-circle text-success' : ($ticketStatus['code'] === 'in_progress' ? 'ki-time text-warning' : 'ki-message-notif text-danger') }} fs-2">
											<span class="path1"></span><span class="path2"></span>
										</i>
									</span>
								</span>
								<div>
									<span class="fs-6 fw-semibold text-muted d-block">{{ $ticketStatus['name'] }}</span>
									<span class="fs-2hx fw-bold {{ $ticketStatus['code'] === 'resolved' ? 'text-success' : ($ticketStatus['code'] === 'in_progress' ? 'text-warning' : 'text-danger') }}">{{ $ticketStatus['count'] }}</span>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</div>
	<!--end::Toolbar-->
@endsection

@section('content')
	<div class="card">
		<div class="card-header border-0 pt-6">
			<div class="card-title">
				<h3 class="fw-bold m-0">Tiket Terbaru</h3>
			</div>
			<div class="card-toolbar">
				<a href="{{ route('tickets.index') }}" class="btn btn-sm btn-light-primary">
					<i class="ki-duotone ki-element-11 fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Lihat Semua Tiket
				</a>
			</div>
		</div>
		<div class="card-body py-4">
			<div class="table-responsive">
				<table class="table align-middle table-row-dashed fs-6 gy-5">
					<thead>
						<tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
							<th>Kode</th>
							<th>Subjek</th>
							<th>Pelapor</th>
							<th>Prioritas</th>
							<th>Status</th>
							<th class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody class="text-gray-600 fw-semibold">
						@forelse ($tickets as $ticket)
							<tr>
								<td><span class="fw-bold text-gray-800">{{ $ticket->displayNumber() }}</span></td>
								<td>
									<a href="{{ route('tickets.show', $ticket) }}" class="fw-bold text-gray-900 text-hover-primary">{{ $ticket->subject }}</a>
									<div class="text-muted fs-8 mt-1">{{ $ticket->category }}</div>
								</td>
								<td>{{ $ticket->user->name }}</td>
								<td>
									<span class="badge {{ $ticket->priority === 'high' ? 'badge-light-danger' : ($ticket->priority === 'medium' ? 'badge-light-warning' : 'badge-light-primary') }}">
										{{ $ticket->priorityMaster->name }}
									</span>
								</td>
								<td>
									<span class="badge {{ $ticket->status === 'resolved' ? 'badge-light-success' : ($ticket->status === 'in_progress' ? 'badge-light-warning' : 'badge-light-danger') }}">
										{{ $ticket->statusMaster->name }}
									</span>
								</td>
								<td class="text-end">
									<a href="{{ route('tickets.show', $ticket) }}" class="btn btn-icon btn-sm btn-light btn-active-light-primary" data-bs-toggle="tooltip" title="Detail Tiket" aria-label="Detail Tiket">
										<i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
									</a>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="6" class="text-center text-muted py-10">Belum ada tiket. Buat tiket untuk memulai.</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endsection