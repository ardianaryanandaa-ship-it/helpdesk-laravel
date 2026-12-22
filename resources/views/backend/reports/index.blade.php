@extends('backend.layouts.main_admin')

@section('title', 'Laporan Tiket - Helpdesk')

@section('content')
	<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-6 no-print">
		<div>
			<h3 class="fw-bolder text-gray-900 mb-1">Laporan Tiket</h3>
			<div class="text-muted fs-7">Distribusi status dan kategori tiket.</div>
		</div>
		<button type="button" class="btn btn-primary mt-4 mt-md-0" id="printReportButton">
			<i class="ki-duotone ki-printer fs-4 me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
			Cetak Laporan
		</button>
	</div>

	<form method="GET" action="{{ route('reports.index') }}" class="card border border-gray-200 mb-6 no-print">
		<div class="card-body py-5">
			<div class="row g-3 align-items-end">
				<div class="col-md-3">
					<label for="report-period" class="form-label fw-bold text-gray-800">Periode</label>
					<select id="report-period" name="period" class="form-select form-select-solid">
						<option value="week" @selected($period === 'week')>Minggu Ini</option>
						<option value="month" @selected($period === 'month')>Bulan Ini</option>
						<option value="year" @selected($period === 'year')>Tahun Ini</option>
						<option value="custom" @selected($period === 'custom')>Rentang Tanggal</option>
					</select>
				</div>
				<div class="col-md-2">
					<label for="report-date-from" class="form-label fw-bold text-gray-800">Dari</label>
					<input id="report-date-from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="form-control form-control-solid">
				</div>
				<div class="col-md-2">
					<label for="report-date-to" class="form-label fw-bold text-gray-800">Sampai</label>
					<input id="report-date-to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="form-control form-control-solid">
				</div>
				<div class="col-md-2">
					<label for="report-category" class="form-label fw-bold text-gray-800">Kategori</label>
					<select id="report-category" name="category" class="form-select form-select-solid">
						<option value="">Semua Kategori</option>
						@foreach ($categories as $category)
							<option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-2">
					<label for="report-priority" class="form-label fw-bold text-gray-800">Prioritas</label>
					<select id="report-priority" name="priority" class="form-select form-select-solid">
						<option value="">Semua Prioritas</option>
						@foreach ($priorities as $priority)
							<option value="{{ $priority->code }}" @selected(($filters['priority'] ?? '') === $priority->code)>{{ $priority->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-1 d-flex gap-2">
					<button type="submit" class="btn btn-primary w-100" title="Terapkan Filter" aria-label="Terapkan Filter">
						<i class="ki-duotone ki-filter fs-4"></i>
					</button>
					<a href="{{ route('reports.index') }}" class="btn btn-light w-100" title="Reset Filter" aria-label="Reset Filter">
						<i class="ki-duotone ki-arrow-circle-left fs-4"></i>
					</a>
				</div>
			</div>
		</div>
	</form>

	<div id="printReportArea">
		<div class="print-header d-none text-center mb-8">
			<h2 class="fw-bolder text-gray-900 mb-2">Laporan Tiket Helpdesk</h2>
			<div class="text-muted">Dicetak pada {{ now()->format('d M Y H:i') }}</div>
		</div>

		<div class="row g-4 mb-6">
			<div class="col-sm-6 col-xl-3">
				<div class="border border-gray-200 rounded-3 p-5 h-100">
					<div class="text-muted fs-7 mb-2">Total Tiket</div>
					<div class="fs-2x fw-bolder text-gray-900">{{ $totalTickets }}</div>
				</div>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="border border-gray-200 rounded-3 p-5 h-100">
					<div class="text-muted fs-7 mb-2">Tiket Selesai</div>
					<div class="fs-2x fw-bolder text-success">{{ $statusCounts['resolved'] }}</div>
					<div class="text-muted fs-8">{{ $statusPercentages['resolved'] }}% dari total</div>
				</div>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="border border-gray-200 rounded-3 p-5 h-100">
					<div class="text-muted fs-7 mb-2">Dalam Proses</div>
					<div class="fs-2x fw-bolder text-warning">{{ $statusCounts['in_progress'] }}</div>
					<div class="text-muted fs-8">{{ $statusPercentages['in_progress'] }}% dari total</div>
				</div>
			</div>
			<div class="col-sm-6 col-xl-3">
				<div class="border border-gray-200 rounded-3 p-5 h-100">
					<div class="text-muted fs-7 mb-2">Rata-rata Penyelesaian</div>
					@php
						$resolutionText = $averageResolutionMinutes >= 1440
							? floor($averageResolutionMinutes / 1440).' hari'
							: ($averageResolutionMinutes >= 60
								? floor($averageResolutionMinutes / 60).' jam'
								: $averageResolutionMinutes.' menit');
					@endphp
					<div class="fs-2x fw-bolder text-primary">{{ $averageResolutionMinutes > 0 ? $resolutionText : '-' }}</div>
				</div>
			</div>
		</div>

		<div class="card mb-8">
			<div class="card-header">
				<div>
					<h3 class="card-title fw-bold m-0">Ringkasan Tiket</h3>
					<div class="text-muted fs-7 mt-1">Distribusi status dan kategori tiket.</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row g-6">
					<div class="col-lg-5">
						<div class="border border-gray-200 rounded-3 p-5 h-100">
							<div class="d-flex align-items-center justify-content-between mb-4">
								<div>
									<div class="text-muted fs-7">Distribusi</div>
									<h4 class="fw-bolder text-gray-900 mb-0">Status Tiket</h4>
								</div>
								<span class="badge badge-light-primary fw-bold">{{ $totalTickets }} Total</span>
							</div>
							<div id="reportStatusChart" class="min-h-240px"></div>
						</div>
					</div>
					<div class="col-lg-7">
						<div class="border border-gray-200 rounded-3 p-5 h-100">
							<div class="d-flex align-items-center justify-content-between mb-4">
								<div>
									<div class="text-muted fs-7">Perbandingan</div>
									<h4 class="fw-bolder text-gray-900 mb-0">Tiket per Kategori</h4>
								</div>
								<span class="badge badge-light-primary fw-bold">{{ $categoryReport->count() }} Kategori</span>
							</div>
							<div id="reportCategoryChart" class="min-h-240px"></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="card mb-8">
			<div class="card-header">
				<div>
					<h3 class="card-title fw-bold m-0">Kinerja Teknisi</h3>
					<div class="text-muted fs-7 mt-1">Jumlah tiket ditangani dan tiket selesai berdasarkan penugasan.</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table align-middle table-row-bordered fs-6 gy-5 mb-0">
						<thead>
							<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase bg-light">
								<th>Teknisi</th>
								<th>Ditangani</th>
								<th>Selesai</th>
								<th>Persentase Penyelesaian</th>
							</tr>
						</thead>
						<tbody class="text-gray-600 fw-semibold">
							@forelse ($agentReport as $agent)
								@php
									$completionPercentage = $agent['total'] > 0
										? round(($agent['resolved'] / $agent['total']) * 100, 1)
										: 0;
								@endphp
								<tr>
									<td><span class="fw-bold text-gray-900">{{ $agent['name'] }}</span></td>
									<td>{{ $agent['total'] }}</td>
									<td><span class="fw-bold text-success">{{ $agent['resolved'] }}</span></td>
									<td>
										<div class="d-flex align-items-center gap-3">
											<div class="progress h-8px flex-grow-1 min-w-150px">
												<div class="progress-bar bg-success" style="width: {{ $completionPercentage }}%"></div>
											</div>
											<span class="fw-bold text-gray-700 min-w-50px text-end">{{ $completionPercentage }}%</span>
										</div>
									</td>
								</tr>
							@empty
								<tr><td colspan="4" class="text-center text-muted py-8">Belum ada tiket yang ditugaskan kepada teknisi.</td></tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>

	</div>
@endsection

@push('styles')
	<style>
		@media print {
			.no-print,
			#kt_header,
			#kt_footer,
			#kt_scrolltop,
			#kt_toolbar {
				display: none !important;
			}

			.print-header {
				display: block !important;
			}

			body,
			#kt_body,
			.wrapper,
			#kt_content_container,
			#kt_content {
				background: #fff !important;
				width: 100% !important;
				max-width: none !important;
				padding: 0 !important;
				margin: 0 !important;
			}

			.card {
				box-shadow: none !important;
				break-inside: avoid;
			}

			table {
				width: 100% !important;
			}

			.progress {
				border: 1px solid #ced4da !important;
			}

			.progress-bar {
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}

			#reportStatusChart,
			#reportCategoryChart {
				max-height: 260px;
				-webkit-print-color-adjust: exact;
				print-color-adjust: exact;
			}

			.no-print th,
			.no-print td {
				display: none;
			}
		}
	</style>
@endpush

@push('scripts')
	<script>
		document.getElementById('printReportButton')?.addEventListener('click', function () {
			window.print();
		});

		if (typeof ApexCharts !== 'undefined') {
			const statusLabels = @json($ticketStatuses->pluck('name')->values());
			const statusValues = @json(array_values($statusCounts));
			const statusColors = ['#F8285A', '#FFC700', '#17C653'];

			new ApexCharts(document.getElementById('reportStatusChart'), {
				series: statusValues,
				chart: {
					type: 'donut',
					height: 240,
					fontFamily: 'inherit',
				},
				labels: statusLabels,
				colors: statusColors,
				stroke: {
					width: 4,
					colors: ['#ffffff'],
				},
				legend: {
					position: 'bottom',
					fontSize: '13px',
				},
				dataLabels: {
					enabled: true,
					style: {
						fontSize: '12px',
						fontWeight: '700',
					},
				},
				plotOptions: {
					pie: {
						donut: {
							size: '68%',
							labels: {
								show: true,
								total: {
									show: true,
									label: 'Total',
									formatter: function () {
										return @json($totalTickets);
									},
								},
							},
						},
					},
				},
			}).render();

			const categoryLabels = @json($categoryReport->keys()->values());
			const categoryValues = @json($categoryReport->map(fn ($data) => $data['count'])->values());

			new ApexCharts(document.getElementById('reportCategoryChart'), {
				series: [{
					name: 'Jumlah Tiket',
					data: categoryValues,
				}],
				chart: {
					type: 'bar',
					height: 240,
					fontFamily: 'inherit',
					toolbar: {
						show: false,
					},
				},
				colors: ['#1B84FF'],
				plotOptions: {
					bar: {
						horizontal: true,
						borderRadius: 5,
						barHeight: '55%',
					},
				},
				dataLabels: {
					enabled: true,
					formatter: function (value) {
						return value;
					},
				},
				grid: {
					borderColor: '#EFF2F5',
				},
				xaxis: {
					categories: categoryLabels,
					labels: {
						style: {
							fontSize: '12px',
						},
					},
				},
				yaxis: {
					labels: {
						style: {
							fontSize: '12px',
						},
					},
				},
			}).render();
		}
	</script>
@endpush
