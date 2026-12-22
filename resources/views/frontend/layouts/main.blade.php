@include('frontend.partials.header')

@include('frontend.partials.navbar')

					<!--begin::Landing hero-->
					<div class="container py-10 py-lg-15">
						<div class="row align-items-center justify-content-center gy-8">
							<div class="col-lg-10 text-center">
								<div class="d-flex align-items-center justify-content-center gap-3 mb-5">
									<span class="symbol symbol-40px">
										<span class="symbol-label" style="background: #17c653;">
											<i class="bi bi-headset fs-3 text-white" aria-hidden="true"></i>
										</span>
									</span>
									<span class="text-white fw-bold fs-6 text-uppercase">Pusat bantuan terpadu</span>
								</div>
								<h1 class="text-white lh-sm fs-2x fs-lg-4x mb-5" style="font-weight: 800; letter-spacing: -0.035em;">Bantuan IT yang cepat,
								<br /><span style="color: #86efac;">tepat, dan mudah dilacak.</span></h1>
								<p class="text-white opacity-75 fs-5 fw-semibold mw-600px mx-auto mb-8">Laporkan gangguan atau ajukan permintaan layanan. Setiap tiket terhubung langsung dengan tim yang tepat hingga selesai ditangani.</p>
								<div class="d-flex flex-wrap justify-content-center gap-3 mb-8">
									<a href="{{ route('tickets.create') }}" class="btn btn-lg px-6 shadow-sm" style="background: #17c653; border-color: #17c653; color: #ffffff;">
										<i class="ki-duotone ki-plus fs-3 me-2"><span class="path1"></span><span class="path2"></span></i>
										Buat Tiket Baru
									</a>
									<a href="#how-it-works" class="btn btn-lg px-6" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.28); color: #ffffff;">Pelajari Cara Kerja</a>
								</div>
							</div>
						</div>
					</div>
					<!--end::Landing hero-->
				</div>
				<!--end::Wrapper-->
				<!--begin::Curve bottom-->
				<div class="landing-curve landing-dark-color mb-10 mb-lg-20">
					<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve bottom-->
			</div>
			<!--end::Header Section-->
			<!--begin::How It Works Section-->
			<div class="mb-n10 mb-lg-n20 z-index-2">
				<!--begin::Container-->
				<div class="container">
					<!--begin::Heading-->
					<div class="text-center mb-17">
						<!--begin::Title-->
						<span class="badge badge-light-primary text-primary fw-bold px-4 py-2 mb-4">3 LANGKAH MUDAH</span>
						<h3 class="fs-2hx text-gray-900 mb-5" id="how-it-works" data-kt-scroll-offset="{default: 100, lg: 150}">Cara Kerja Helpdesk</h3>
						<!--end::Title-->
						<!--begin::Text-->
						<div class="fs-5 text-muted fw-bold">Sampaikan kendala Anda, dapatkan bantuan dari tim yang tepat,
						<br />dan pantau penanganannya melalui satu pintu layanan.</div>
						<!--end::Text-->
					</div>
					<!--end::Heading-->
					<!--begin::Row-->
					<div class="row w-100 gy-10 mb-md-20">
						<!--begin::Col-->
						<div class="col-md-4 px-5">
							<!--begin::Story-->
							<div class="text-center mb-10 mb-md-0 bg-light-primary border border-primary border-opacity-10 rounded-4 shadow-sm p-8 h-100">
								<!--begin::Illustration-->
								<img src="{{ asset('assets/media/illustrations/sketchy-1/2.png') }}" class="mh-125px mb-9 bg-white rounded-4 p-4 shadow-sm" alt="" />
								<!--end::Illustration-->
								<!--begin::Heading-->
								<div class="d-flex flex-center mb-5">
									<!--begin::Badge-->
									<span class="badge badge-circle badge-light-primary fw-bold p-5 me-3 fs-3">1</span>
									<!--end::Badge-->
									<!--begin::Title-->
									<div class="fs-5 fs-lg-3 fw-bold text-gray-900">Laporkan Kendala</div>
									<!--end::Title-->
								</div>
								<!--end::Heading-->
								<!--begin::Description-->
								<div class="fw-semibold fs-6 fs-lg-4 text-muted">Masuk ke helpdesk dan sampaikan
								<br />detail masalah atau kebutuhan
								<br />layanan Anda.</div>
								<!--end::Description-->
							</div>
							<!--end::Story-->
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-md-4 px-5">
							<!--begin::Story-->
							<div class="text-center mb-10 mb-md-0 bg-light-info border border-info border-opacity-10 rounded-4 shadow-sm p-8 h-100">
								<!--begin::Illustration-->
								<img src="{{ asset('assets/media/illustrations/sketchy-1/8.png') }}" class="mh-125px mb-9 bg-white rounded-4 p-4 shadow-sm" alt="" />
								<!--end::Illustration-->
								<!--begin::Heading-->
								<div class="d-flex flex-center mb-5">
									<!--begin::Badge-->
									<span class="badge badge-circle badge-light-info fw-bold p-5 me-3 fs-3">2</span>
									<!--end::Badge-->
									<!--begin::Title-->
									<div class="fs-5 fs-lg-3 fw-bold text-gray-900">Ditangani Tim Terkait</div>
									<!--end::Title-->
								</div>
								<!--end::Heading-->
								<!--begin::Description-->
								<div class="fw-semibold fs-6 fs-lg-4 text-muted">Laporan diteruskan kepada tim
								<br />yang sesuai agar penanganan
								<br />lebih terarah.</div>
								<!--end::Description-->
							</div>
							<!--end::Story-->
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-md-4 px-5">
							<!--begin::Story-->
							<div class="text-center mb-10 mb-md-0 bg-light-success border border-success border-opacity-10 rounded-4 shadow-sm p-8 h-100">
								<!--begin::Illustration-->
								<img src="{{ asset('assets/media/illustrations/sketchy-1/12.png') }}" class="mh-125px mb-9 bg-white rounded-4 p-4 shadow-sm" alt="" />
								<!--end::Illustration-->
								<!--begin::Heading-->
								<div class="d-flex flex-center mb-5">
									<!--begin::Badge-->
									<span class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">3</span>
									<!--end::Badge-->
									<!--begin::Title-->
									<div class="fs-5 fs-lg-3 fw-bold text-gray-900">Pantau Penyelesaian</div>
									<!--end::Title-->
								</div>
								<!--end::Heading-->
								<!--begin::Description-->
								<div class="fw-semibold fs-6 fs-lg-4 text-muted">Periksa perkembangan laporan
								<br />dan tindak lanjut hingga
								<br />kendala terselesaikan.</div>
								<!--end::Description-->
							</div>
							<!--end::Story-->
						</div>
						<!--end::Col-->
					</div>
					<!--end::Row-->
					<!--begin::Helpdesk slider-->
					<div class="tns tns-default">
						<!--begin::Slider-->
						<div data-tns="true" data-tns-loop="true" data-tns-swipe-angle="false" data-tns-speed="0" data-tns-controls="true" data-tns-nav="false" data-tns-items="1" data-tns-center="false" data-tns-dots="false" data-tns-prev-button="#kt_helpdesk_slider_prev" data-tns-next-button="#kt_helpdesk_slider_next">
							<!--begin::Item-->
							<div class="card card-flush border border-gray-200 shadow-sm rounded-4 overflow-hidden mx-2">
								<div class="h-5px bg-primary"></div>
								<div class="card-body p-0">
									<div class="row g-0 align-items-stretch">
										<div class="col-lg-5 d-flex align-items-center justify-content-center bg-light-primary p-8">
											<img src="{{ asset('assets/media/illustrations/sketchy-1/2.png') }}" class="mh-250px mh-lg-300px mw-100" alt="Ilustrasi membuat laporan bantuan" />
										</div>
										<div class="col-lg-7 p-8 p-lg-10 d-flex flex-column justify-content-center">
											<div class="d-flex align-items-center justify-content-between mb-5">
												<span class="text-primary fw-bold fs-7 text-uppercase">Langkah 01</span>
												<span class="text-muted fw-bold fs-8">01 / 04</span>
											</div>
											<h4 class="text-gray-900 fw-bolder fs-2x mb-4">Laporkan Kendala dengan Mudah</h4>
											<p class="text-muted fw-semibold fs-5 mb-6">Buat tiket dan jelaskan kebutuhan Anda agar tim dapat memahami kendala sejak awal.</p>
											<div class="d-flex align-items-center border border-gray-200 bg-light-primary rounded-3 p-4 mb-6">
												<span class="symbol symbol-45px me-4">
													<span class="symbol-label bg-light-primary"><i class="bi bi-ticket-perforated fs-3 text-primary"></i></span>
												</span>
												<div>
													<span class="d-block text-gray-900 fw-bold">Nomor tiket otomatis</span>
													<span class="d-block text-muted fs-7">Setiap laporan tercatat dan dapat dilacak.</span>
												</div>
											</div>
											<a href="{{ route('tickets.create') }}" class="btn btn-primary align-self-start px-6">Buat Tiket Baru</a>
										</div>
									</div>
								</div>
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="card card-flush border border-gray-200 shadow-sm rounded-4 overflow-hidden mx-2">
								<div class="h-5px bg-info"></div>
								<div class="card-body p-0">
									<div class="row g-0 align-items-stretch">
										<div class="col-lg-5 d-flex align-items-center justify-content-center bg-light-info p-8">
											<img src="{{ asset('assets/media/illustrations/sketchy-1/4.png') }}" class="mh-250px mh-lg-300px mw-100" alt="Ilustrasi penanganan oleh tim teknis" />
										</div>
										<div class="col-lg-7 p-8 p-lg-10 d-flex flex-column justify-content-center">
											<div class="d-flex align-items-center justify-content-between mb-5">
												<span class="text-info fw-bold fs-7 text-uppercase">Langkah 02</span>
												<span class="text-muted fw-bold fs-8">02 / 04</span>
											</div>
											<h4 class="text-gray-900 fw-bolder fs-2x mb-4">Ditangani Tim yang Tepat</h4>
											<p class="text-muted fw-semibold fs-5 mb-6">Laporan diteruskan kepada petugas sesuai bidangnya, mulai dari perangkat hingga aplikasi.</p>
											<div class="d-flex align-items-center border border-gray-200 bg-light-info rounded-3 p-4 mb-6">
												<span class="symbol symbol-45px me-4">
													<span class="symbol-label bg-light-info"><i class="bi bi-headset fs-3 text-info"></i></span>
												</span>
												<div>
													<span class="d-block text-gray-900 fw-bold">Penanganan terarah</span>
													<span class="d-block text-muted fs-7">Sesuaikan dengan jenis dan tingkat kendala.</span>
												</div>
											</div>
											<a href="{{ route('agents.index') }}" class="btn btn-primary align-self-start px-6">Lihat Tim Bantuan</a>
										</div>
									</div>
								</div>
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="card card-flush border border-gray-200 shadow-sm rounded-4 overflow-hidden mx-2">
								<div class="h-5px bg-success"></div>
								<div class="card-body p-0">
									<div class="row g-0 align-items-stretch">
										<div class="col-lg-5 d-flex align-items-center justify-content-center bg-light-success p-8">
											<img src="{{ asset('assets/media/illustrations/sketchy-1/6.png') }}" class="mh-250px mh-lg-300px mw-100" alt="Ilustrasi pemantauan progres tiket" />
										</div>
										<div class="col-lg-7 p-8 p-lg-10 d-flex flex-column justify-content-center">
											<div class="d-flex align-items-center justify-content-between mb-5">
												<span class="text-success fw-bold fs-7 text-uppercase">Langkah 03</span>
												<span class="text-muted fw-bold fs-8">03 / 04</span>
											</div>
											<h4 class="text-gray-900 fw-bolder fs-2x mb-4">Pantau Progres Tiket</h4>
											<p class="text-muted fw-semibold fs-5 mb-6">Lihat perkembangan laporan dan tindak lanjut dari proses hingga kendala terselesaikan.</p>
											<div class="d-flex align-items-center border border-gray-200 bg-light-success rounded-3 p-4 mb-6">
												<span class="symbol symbol-45px me-4">
													<span class="symbol-label bg-light-success"><i class="bi bi-clipboard-check fs-3 text-success"></i></span>
												</span>
												<div>
													<span class="d-block text-gray-900 fw-bold">Status selalu terlihat</span>
													<span class="d-block text-muted fs-7">Ikuti perubahan penanganan secara transparan.</span>
												</div>
											</div>
											<a href="{{ route('tickets.index') }}" class="btn btn-primary align-self-start px-6">Pantau Tiket</a>
										</div>
									</div>
								</div>
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="card card-flush border border-gray-200 shadow-sm rounded-4 overflow-hidden mx-2">
								<div class="h-5px bg-warning"></div>
								<div class="card-body p-0">
									<div class="row g-0 align-items-stretch">
										<div class="col-lg-5 d-flex align-items-center justify-content-center bg-light-warning p-8">
											<img src="{{ asset('assets/media/illustrations/sketchy-1/8.png') }}" class="mh-250px mh-lg-300px mw-100" alt="Ilustrasi bantuan untuk seluruh pengguna" />
										</div>
										<div class="col-lg-7 p-8 p-lg-10 d-flex flex-column justify-content-center">
											<div class="d-flex align-items-center justify-content-between mb-5">
												<span class="text-warning fw-bold fs-7 text-uppercase">Layanan Terpadu</span>
												<span class="text-muted fw-bold fs-8">04 / 04</span>
											</div>
											<h4 class="text-gray-900 fw-bolder fs-2x mb-4">Bantuan untuk Setiap Pengguna</h4>
											<p class="text-muted fw-semibold fs-5 mb-6">Sampaikan gangguan maupun permintaan layanan melalui satu kanal bantuan yang terpusat.</p>
											<div class="d-flex align-items-center border border-gray-200 bg-light-warning rounded-3 p-4 mb-6">
												<span class="symbol symbol-45px me-4">
													<span class="symbol-label bg-light-warning"><i class="bi bi-app-indicator fs-3 text-warning"></i></span>
												</span>
												<div>
													<span class="d-block text-gray-900 fw-bold">Satu pintu layanan</span>
													<span class="d-block text-muted fs-7">Perangkat, akun, aplikasi, dan jaringan.</span>
												</div>
											</div>
											<a href="{{ route('tickets.create') }}" class="btn btn-primary align-self-start px-6">Mulai Minta Bantuan</a>
										</div>
									</div>
								</div>
							</div>
							<!--end::Item-->
						</div>
						<!--end::Slider-->
						<!--begin::Slider button-->
						<button class="btn btn-icon btn-active-color-primary" id="kt_helpdesk_slider_prev">
							<i class="ki-duotone ki-left fs-2x"></i>
						</button>
						<!--end::Slider button-->
						<!--begin::Slider button-->
						<button class="btn btn-icon btn-active-color-primary" id="kt_helpdesk_slider_next">
							<i class="ki-duotone ki-right fs-2x"></i>
						</button>
						<!--end::Slider button-->
					</div>
					<!--end::Helpdesk slider-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::How It Works Section-->
			<!--begin::Statistics Section-->
			<div class="mt-sm-n10">
				<!--begin::Curve top-->
				<div class="landing-curve landing-dark-color">
					<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve top-->
				<!--begin::Wrapper-->
				<div class="pb-15 pt-18 landing-dark-bg">
					<!--begin::Container-->
					<div class="container">
						<!--begin::Heading-->
						<div class="text-center mt-15 mb-18" id="achievements" data-kt-scroll-offset="{default: 100, lg: 150}">
							<!--begin::Title-->
							<h3 class="fs-2hx text-white fw-bold mb-5">Dukungan yang Terarah</h3>
							<!--end::Title-->
							<!--begin::Description-->
							<div class="fs-5 text-white opacity-75 fw-semibold">Setiap laporan menjadi lebih mudah ditindaklanjuti
							<br />dengan alur layanan yang jelas dan terpusat.</div>
							<!--end::Description-->
						</div>
						<!--end::Heading-->
						<!--begin::Statistics-->
						<div class="d-flex flex-center">
							<!--begin::Items-->
							<div class="d-flex flex-wrap flex-center justify-content-lg-between mb-15 mx-auto w-xl-900px">
								<!--begin::Item-->
								<div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255, 255, 255, 0.06);">
									<!--begin::Symbol-->
									<i class="ki-duotone ki-element-11 fs-2tx text-info mb-3">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
										<span class="path4"></span>
									</i>
									<!--end::Symbol-->
									<!--begin::Info-->
									<div class="mb-0">
										<!--begin::Value-->
										<div class="fs-lg-2hx fs-2x fw-bold text-white d-flex flex-center">
											<div class="min-w-70px" data-kt-countup="true" data-kt-countup-value="1">0</div>
										</div>
										<!--end::Value-->
										<!--begin::Label-->
										<span class="text-white opacity-75 fw-semibold fs-5 lh-0">Pusat Layanan</span>
										<!--end::Label-->
									</div>
									<!--end::Info-->
								</div>
								<!--end::Item-->
								<!--begin::Item-->
								<div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255, 255, 255, 0.06);">
									<!--begin::Symbol-->
									<i class="ki-duotone ki-chart-pie-4 fs-2tx text-success mb-3">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
									</i>
									<!--end::Symbol-->
									<!--begin::Info-->
									<div class="mb-0">
										<!--begin::Value-->
										<div class="fs-lg-2hx fs-2x fw-bold text-white d-flex flex-center">
											<div class="min-w-70px" data-kt-countup="true" data-kt-countup-value="3">0</div>
										</div>
										<!--end::Value-->
										<!--begin::Label-->
										<span class="text-white opacity-75 fw-semibold fs-5 lh-0">Tahap Penanganan</span>
										<!--end::Label-->
									</div>
									<!--end::Info-->
								</div>
								<!--end::Item-->
								<!--begin::Item-->
								<div class="d-flex flex-column flex-center h-200px w-200px h-lg-250px w-lg-250px m-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255, 255, 255, 0.06);">
									<!--begin::Symbol-->
									<i class="ki-duotone ki-basket fs-2tx text-warning mb-3">
										<span class="path1"></span>
										<span class="path2"></span>
										<span class="path3"></span>
										<span class="path4"></span>
									</i>
									<!--end::Symbol-->
									<!--begin::Info-->
									<div class="mb-0">
										<!--begin::Value-->
										<div class="fs-lg-2hx fs-2x fw-bold text-white d-flex flex-center">
											<div class="min-w-70px" data-kt-countup="true" data-kt-countup-value="1">0</div>
										</div>
										<!--end::Value-->
										<!--begin::Label-->
										<span class="text-white opacity-75 fw-semibold fs-5 lh-0">Nomor untuk Setiap Tiket</span>
										<!--end::Label-->
									</div>
									<!--end::Info-->
								</div>
								<!--end::Item-->
							</div>
							<!--end::Items-->
						</div>
						<!--end::Statistics-->
						<!--begin::Testimonial-->
						<div class="fs-2 fw-semibold text-muted text-center mb-3">
						<span class="fs-1 lh-1 text-white opacity-50">“</span>Setiap kendala layak mendapat perhatian dan tindak lanjut yang jelas.
						<br />
						<span class="text-white me-1">Kami siap membantu</span> melalui layanan helpdesk yang terarah.
						<span class="fs-1 lh-1 text-white opacity-50">“</span></div>
						<!--end::Testimonial-->
						<!--begin::Author-->
						<div class="fs-2 fw-semibold text-muted text-center">
							<a href="{{ route('agents.index') }}" class="link-primary fs-4 fw-bold">Tim Helpdesk</a>
							<span class="fs-4 fw-bold text-gray-600">Layanan Dukungan</span>
						</div>
						<!--end::Author-->
					</div>
					<!--end::Container-->
				</div>
				<!--end::Wrapper-->
				<!--begin::Curve bottom-->
				<div class="landing-curve landing-dark-color">
					<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve bottom-->
			</div>
			<!--end::Statistics Section-->
			<!--begin::Team Section-->
			<div class="py-10 py-lg-20">
				<!--begin::Container-->
				<div class="container">
					<!--begin::Heading-->
					<div class="text-center mb-12">
						<!--begin::Title-->
						<h3 class="fs-2hx text-gray-900 mb-5" id="team" data-kt-scroll-offset="{default: 100, lg: 150}">Tim Siap Membantu</h3>
						<!--end::Title-->
						<!--begin::Sub-title-->
						<div class="fs-5 text-muted fw-bold">Laporan Anda akan diarahkan kepada tim yang menangani
						<br />akun, perangkat, aplikasi, maupun jaringan.</div>
						<!--end::Sub-title=-->
					</div>
					<!--end::Heading-->
					<!--begin::Slider-->
					<div class="tns tns-default" style="direction: ltr">
						<!--begin::Wrapper-->
						<div data-tns="true" data-tns-loop="true" data-tns-swipe-angle="false" data-tns-speed="0" data-tns-controls="true" data-tns-nav="false" data-tns-items="1" data-tns-center="false" data-tns-dots="false" data-tns-prev-button="#kt_team_slider_prev" data-tns-next-button="#kt_team_slider_next" data-tns-responsive="{1200: {items: 3}, 992: {items: 2}}">
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-1.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Layanan Pengguna</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Helpdesk & Permintaan Umum</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-2.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Dukungan Aplikasi</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Aplikasi & Sistem</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-5.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Dukungan Teknis</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Perangkat & Komputer</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-20.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Layanan Akun</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Akun & Hak Akses</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-23.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Dukungan Jaringan</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Internet & Koneksi</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-12.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Layanan Email</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Email & Komunikasi</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
							<!--begin::Item-->
							<div class="text-center">
								<!--begin::Photo-->
								<div class="octagon mx-auto mb-5 d-flex w-200px h-200px bgi-no-repeat bgi-size-contain bgi-position-center" style="background-image:url('{{ asset('assets/media/avatars/300-9.jpg') }}')"></div>
								<!--end::Photo-->
								<!--begin::Person-->
								<div class="mb-0">
									<!--begin::Name-->
									<a href="{{ route('agents.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-3">Penanganan Insiden</a>
									<!--end::Name-->
									<!--begin::Position-->
									<div class="text-muted fs-6 fw-semibold mt-1">Gangguan & Kendala Teknis</div>
									<!--begin::Position-->
								</div>
								<!--end::Person-->
							</div>
							<!--end::Item-->
						</div>
						<!--end::Wrapper-->
						<!--begin::Button-->
						<button class="btn btn-icon btn-active-color-primary" id="kt_team_slider_prev">
							<i class="ki-duotone ki-left fs-2x"></i>
						</button>
						<!--end::Button-->
						<!--begin::Button-->
						<button class="btn btn-icon btn-active-color-primary" id="kt_team_slider_next">
							<i class="ki-duotone ki-right fs-2x"></i>
						</button>
						<!--end::Button-->
					</div>
					<!--end::Slider-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::Team Section-->
			<!--begin::Projects Section-->
			<div class="mb-lg-n15 position-relative z-index-2">
				<!--begin::Container-->
				<div class="container">
					<!--begin::Card-->
					<div class="card" style="filter: drop-shadow(0px 0px 40px rgba(68, 81, 96, 0.08))">
						<!--begin::Card body-->
						<div class="card-body p-lg-20">
							<!--begin::Heading-->
							<div class="text-center mb-5 mb-lg-10">
								<!--begin::Title-->
								<h3 class="fs-2hx text-gray-900 mb-5" id="portfolio" data-kt-scroll-offset="{default: 100, lg: 250}">Ruang Lingkup Layanan</h3>
								<p class="text-gray-600 fw-semibold fs-5 mb-0 mx-auto" style="max-width: 720px;">
									Dukungan teknologi informasi untuk akun, perangkat kerja, aplikasi, dan jaringan. Pilih kategori untuk melihat cakupan bantuan yang tersedia.
								</p>
								<!--end::Title-->
							</div>
							<!--end::Heading-->
							<!--begin::Tabs wrapper-->
							<div class="d-flex flex-center mb-5 mb-lg-15">
								<!--begin::Tabs-->
								<ul class="nav border-transparent flex-center fs-5 fw-bold" role="tablist" aria-label="Kategori ruang lingkup layanan">
									<li class="nav-item">
										<a class="nav-link text-gray-500 text-active-primary px-3 px-lg-6 active" href="#" role="tab" aria-selected="true" data-bs-toggle="tab" data-bs-target="#kt_landing_projects_latest">Umum</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-gray-500 text-active-primary px-3 px-lg-6" href="#" role="tab" aria-selected="false" data-bs-toggle="tab" data-bs-target="#kt_landing_projects_web_design">Akun &amp; Akses</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-gray-500 text-active-primary px-3 px-lg-6" href="#" role="tab" aria-selected="false" data-bs-toggle="tab" data-bs-target="#kt_landing_projects_mobile_apps">Perangkat</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-gray-500 text-active-primary px-3 px-lg-6" href="#" role="tab" aria-selected="false" data-bs-toggle="tab" data-bs-target="#kt_landing_projects_development">Aplikasi &amp; Jaringan</a>
									</li>
								</ul>
								<!--end::Tabs-->
							</div>
							<!--end::Tabs wrapper-->
							<!--begin::Tabs content-->
							<div class="tab-content">
								<!--begin::Tab pane-->
								<div class="tab-pane fade show active" id="kt_landing_projects_latest">
									<p class="text-center text-gray-600 fw-semibold fs-6 mb-8">
										Layanan helpdesk satu pintu untuk kendala dan permintaan teknologi informasi sehari-hari.
									</p>
									<div class="row g-6 mb-8">
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-primary rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-message-text-2 fs-2x text-primary bg-light-primary p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
													<h4 class="text-gray-900 mb-3">Laporkan Kendala</h4>
													<p class="text-gray-600 mb-0">Sampaikan masalah IT agar dapat ditangani oleh tim bantuan.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-info rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-screen fs-2x text-info bg-light-info p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
													<h4 class="text-gray-900 mb-3">Permintaan Layanan</h4>
													<p class="text-gray-600 mb-0">Ajukan kebutuhan bantuan atau layanan teknologi informasi.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-success rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-time fs-2x text-success bg-light-success p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Pantau Penanganan</h4>
													<p class="text-gray-600 mb-0">Lihat pembaruan dan status tiket bantuan Anda.</p>
												</div>
											</div>
										</div>
									</div>
									<!--begin::Row-->
									<div class="row g-10 d-none">
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Item-->
											<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-23.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-23.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Row-->
											<div class="row g-10 mb-10">
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-22.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-22.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-21.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-21.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
											</div>
											<!--end::Row-->
											<!--begin::Item-->
											<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x400/img-20.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-20.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab pane-->
								<!--begin::Tab pane-->
								<div class="tab-pane fade" id="kt_landing_projects_web_design">
									<p class="text-center text-gray-600 fw-semibold fs-6 mb-8">
										Bantuan terkait login, reset kata sandi, dan akses akun atau sistem.
									</p>
									<div class="row g-6 mb-8">
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-primary rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-user fs-2x text-primary bg-light-primary p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Akun Pengguna</h4>
													<p class="text-gray-600 mb-0">Bantuan untuk kendala akun dan proses masuk.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-warning rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-lock-2 fs-2x text-warning bg-light-warning p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Kata Sandi</h4>
													<p class="text-gray-600 mb-0">Ajukan bantuan reset atau perubahan kata sandi.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-success rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-user-tick fs-2x text-success bg-light-success p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Hak Akses</h4>
													<p class="text-gray-600 mb-0">Minta penyesuaian akses ke aplikasi atau sistem kerja.</p>
												</div>
											</div>
										</div>
									</div>
									<!--begin::Row-->
									<div class="row g-10 d-none">
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Item-->
											<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-11.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-11.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Row-->
											<div class="row g-10 mb-10">
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-12.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-12.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-21.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-21.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
											</div>
											<!--end::Row-->
											<!--begin::Item-->
											<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x400/img-20.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-20.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab pane-->
								<!--begin::Tab pane-->
								<div class="tab-pane fade" id="kt_landing_projects_mobile_apps">
									<p class="text-center text-gray-600 fw-semibold fs-6 mb-8">
										Dukungan untuk laptop, komputer, printer, dan perlengkapan kerja.
									</p>
									<div class="row g-6 mb-8">
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-primary rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-screen fs-2x text-primary bg-light-primary p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
													<h4 class="text-gray-900 mb-3">Komputer &amp; Laptop</h4>
													<p class="text-gray-600 mb-0">Bantuan untuk perangkat kerja yang lambat, bermasalah, atau tidak menyala.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-warning rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-printer fs-2x text-warning bg-light-warning p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
													<h4 class="text-gray-900 mb-3">Printer &amp; Scanner</h4>
													<p class="text-gray-600 mb-0">Laporkan kendala pencetakan, pemindaian, atau koneksi perangkat.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-info rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-setting-2 fs-2x text-info bg-light-info p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Perlengkapan Kerja</h4>
													<p class="text-gray-600 mb-0">Minta dukungan untuk perangkat dan aksesori penunjang kerja.</p>
												</div>
											</div>
										</div>
									</div>
									<!--begin::Row-->
									<div class="row g-10 d-none">
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Row-->
											<div class="row g-10 mb-10">
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-16.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-16.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-12.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-12.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
											</div>
											<!--end::Row-->
											<!--begin::Item-->
											<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x400/img-15.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-15.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Item-->
											<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-23.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-23.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab pane-->
								<!--begin::Tab pane-->
								<div class="tab-pane fade" id="kt_landing_projects_development">
									<p class="text-center text-gray-600 fw-semibold fs-6 mb-8">
										Penanganan kendala aplikasi, koneksi internet, jaringan kantor, dan sistem internal.
									</p>
									<div class="row g-6 mb-8">
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-primary rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-screen fs-2x text-primary bg-light-primary p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
													<h4 class="text-gray-900 mb-3">Aplikasi &amp; Sistem</h4>
													<p class="text-gray-600 mb-0">Bantuan saat aplikasi atau sistem internal mengalami gangguan.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-info rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-abstract-14 fs-2x text-info bg-light-info p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span></i>
													<h4 class="text-gray-900 mb-3">Internet &amp; Wi-Fi</h4>
													<p class="text-gray-600 mb-0">Laporkan koneksi lambat, terputus, atau tidak dapat diakses.</p>
												</div>
											</div>
										</div>
										<div class="col-md-4">
											<div class="card card-flush border border-gray-200 shadow-sm h-100">
												<div class="h-5px bg-success rounded-top"></div>
												<div class="card-body p-8">
													<i class="ki-duotone ki-screen fs-2x text-success bg-light-success p-3 rounded-3 mb-5"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
													<h4 class="text-gray-900 mb-3">Jaringan Kantor</h4>
													<p class="text-gray-600 mb-0">Dapatkan bantuan untuk akses jaringan dan sumber daya kantor.</p>
												</div>
											</div>
										</div>
									</div>
									<!--begin::Row-->
									<div class="row g-10 d-none">
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Item-->
											<a class="d-block card-rounded overlay h-lg-100" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-15.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-lg-100 min-h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-15.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
										<!--begin::Col-->
										<div class="col-lg-6">
											<!--begin::Row-->
											<div class="row g-10 mb-10">
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-22.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-22.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
												<!--begin::Col-->
												<div class="col-lg-6">
													<!--begin::Item-->
													<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x600/img-21.jpg') }}">
														<!--begin::Image-->
														<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-21.jpg') }}')"></div>
														<!--end::Image-->
														<!--begin::Action-->
														<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
															<i class="ki-duotone ki-eye fs-3x text-white">
																<span class="path1"></span>
																<span class="path2"></span>
																<span class="path3"></span>
															</i>
														</div>
														<!--end::Action-->
													</a>
													<!--end::Item-->
												</div>
												<!--end::Col-->
											</div>
											<!--end::Row-->
											<!--begin::Item-->
											<a class="d-block card-rounded overlay" data-fslightbox="lightbox-projects" href="{{ asset('assets/media/stock/600x400/img-14.jpg') }}">
												<!--begin::Image-->
												<div class="overlay-wrapper bgi-no-repeat bgi-position-center bgi-size-cover card-rounded h-250px" style="background-image:url('{{ asset('assets/media/stock/600x600/img-14.jpg') }}')"></div>
												<!--end::Image-->
												<!--begin::Action-->
												<div class="overlay-layer card-rounded bg-dark bg-opacity-25">
													<i class="ki-duotone ki-eye fs-3x text-white">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
													</i>
												</div>
												<!--end::Action-->
											</a>
											<!--end::Item-->
										</div>
										<!--end::Col-->
									</div>
									<!--end::Row-->
								</div>
								<!--end::Tab pane-->
							</div>
							<!--end::Tabs content-->
							<div class="text-center mt-8">
								<a href="{{ route('tickets.create') }}" class="btn btn-primary">
									<i class="ki-duotone ki-message-text-2 fs-4 me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
									Ajukan Bantuan IT
								</a>
							</div>
						</div>
						<!--end::Card body-->
					</div>
					<!--end::Card-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::Projects Section-->
			<!--begin::Pricing Section-->
			<div class="mt-sm-n20">
				<!--begin::Curve top-->
				<div class="landing-curve landing-dark-color">
					<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve top-->
				<!--begin::Wrapper-->
				<div class="py-20 landing-dark-bg">
					<!--begin::Container-->
					<div class="container">
						<!--begin::Plans-->
						<div class="d-flex flex-column container pt-lg-20">
							<!--begin::Heading-->
							<div class="mb-13 text-center">
								<h1 class="fs-2hx fw-bold text-white mb-5" id="pricing" data-kt-scroll-offset="{default: 100, lg: 150}">Pilih Jenis Bantuan</h1>
								<div class="text-gray-600 fw-semibold fs-5">Temukan jalur bantuan yang sesuai dengan kebutuhan Anda.
								<br />Semua laporan dapat disampaikan melalui helpdesk.</div>
							</div>
							<!--end::Heading-->
							<!--begin::Pricing-->
							<div class="text-center" id="kt_pricing">
								<!--begin::Nav group-->
								<div class="nav-group landing-dark-bg d-inline-flex mb-15" data-kt-buttons="true" style="border: 1px dashed #2B4666;">
									<a href="#service-incident" class="btn btn-color-gray-600 btn-active btn-active-success px-6 py-3 me-2 active">Gangguan</a>
									<a href="#service-request" class="btn btn-color-gray-600 btn-active btn-active-success px-6 py-3">Permintaan</a>
								</div>
								<!--end::Nav group-->
								<!--begin::Row-->
								<div class="row g-10">
									<!--begin::Col-->
									<div class="col-xl-4">
										<div class="d-flex h-100 align-items-center">
											<!--begin::Option-->
											<div id="service-incident" class="w-100 d-flex flex-column flex-center rounded-3 bg-body shadow-lg py-15 px-10">
												<!--begin::Heading-->
												<div class="mb-7 text-center">
													<!--begin::Title-->
													<h1 class="text-gray-900 mb-5 fw-boldest">Gangguan Teknis</h1>
													<!--end::Title-->
													<!--begin::Description-->
													<div class="text-gray-500 fw-semibold mb-5">Laporkan kendala yang menghambat pekerjaan</div>
													<!--end::Description-->
													<!--begin::Price-->
													<div class="text-center">
														<span class="mb-2 text-primary">01</span>
														<span class="fs-3x fw-bold text-primary">Insiden</span>
														<span class="fs-7 fw-semibold opacity-50">Layanan</span>
													</div>
													<!--end::Price-->
												</div>
												<!--end::Heading-->
												<!--begin::Features-->
												<div class="w-100 mb-10">
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Aplikasi tidak dapat digunakan</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Gangguan perangkat kerja</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800">Masalah jaringan atau koneksi</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800">Kendala sistem dan layanan</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack">
														<span class="fw-semibold fs-6 text-gray-800">Tindak lanjut oleh tim terkait</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
												</div>
												<!--end::Features-->
												<!--begin::Select-->
												<a href="{{ route('tickets.create') }}" class="btn btn-primary">Laporkan Kendala</a>
												<!--end::Select-->
											</div>
											<!--end::Option-->
										</div>
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-xl-4">
										<div class="d-flex h-100 align-items-center">
											<!--begin::Option-->
											<div id="service-request" class="w-100 d-flex flex-column flex-center rounded-3 bg-primary shadow-lg py-20 px-10">
												<!--begin::Heading-->
												<div class="mb-7 text-center">
													<!--begin::Title-->
													<h1 class="text-white mb-5 fw-boldest">Permintaan Layanan</h1>
													<!--end::Title-->
													<!--begin::Description-->
													<div class="text-white opacity-75 fw-semibold mb-5">Ajukan kebutuhan layanan dan akses</div>
													<!--end::Description-->
													<!--begin::Price-->
													<div class="text-center">
														<span class="mb-2 text-white">02</span>
														<span class="fs-3x fw-bold text-white">Layanan</span>
														<span class="fs-7 fw-semibold text-white opacity-75">Helpdesk</span>
													</div>
													<!--end::Price-->
												</div>
												<!--end::Heading-->
												<!--begin::Features-->
												<div class="w-100 mb-10">
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-white opacity-75 text-start pe-3">Permintaan akun dan hak akses</span>
														<i class="ki-duotone ki-check-circle fs-1 text-white">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-white opacity-75 text-start pe-3">Permintaan perangkat kerja</span>
														<i class="ki-duotone ki-check-circle fs-1 text-white">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-white opacity-75 text-start pe-3">Instalasi aplikasi yang dibutuhkan</span>
														<i class="ki-duotone ki-check-circle fs-1 text-white">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-white opacity-75 text-start pe-3">Bantuan email dan komunikasi</span>
														<i class="ki-duotone ki-check-circle fs-1 text-white">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack">
														<span class="fw-semibold fs-6 text-white opacity-75">Informasi progres permintaan</span>
														<i class="ki-duotone ki-check-circle fs-1 text-white">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
												</div>
												<!--end::Features-->
												<!--begin::Select-->
												<a href="{{ route('tickets.create') }}" class="btn btn-color-primary btn-active-light-primary btn-light">Ajukan Permintaan</a>
												<!--end::Select-->
											</div>
											<!--end::Option-->
										</div>
									</div>
									<!--end::Col-->
									<!--begin::Col-->
									<div class="col-xl-4">
										<div class="d-flex h-100 align-items-center">
											<!--begin::Option-->
											<div class="w-100 d-flex flex-column flex-center rounded-3 bg-body shadow-lg py-15 px-10">
												<!--begin::Heading-->
												<div class="mb-7 text-center">
													<!--begin::Title-->
													<h1 class="text-gray-900 mb-5 fw-boldest">Akun & Akses</h1>
													<!--end::Title-->
													<!--begin::Description-->
													<div class="text-gray-500 fw-semibold mb-5">Bantuan terkait akun dan akses sistem</div>
													<!--end::Description-->
													<!--begin::Price-->
													<div class="text-center">
														<span class="mb-2 text-primary">03</span>
														<span class="fs-3x fw-bold text-primary">Akun</span>
														<span class="fs-7 fw-semibold opacity-50">Dukungan</span>
													</div>
													<!--end::Price-->
												</div>
												<!--end::Heading-->
												<!--begin::Features-->
												<div class="w-100 mb-10">
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Tidak dapat masuk ke akun</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Permintaan perubahan hak akses</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Pemulihan atau pengaturan akun</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack mb-5">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Kendala autentikasi</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
													<!--begin::Item-->
													<div class="d-flex flex-stack">
														<span class="fw-semibold fs-6 text-gray-800 text-start pe-3">Bantuan penggunaan sistem</span>
														<i class="ki-duotone ki-check-circle fs-1 text-success">
															<span class="path1"></span>
															<span class="path2"></span>
														</i>
													</div>
													<!--end::Item-->
												</div>
												<!--end::Features-->
												<!--begin::Select-->
												<a href="{{ route('tickets.create') }}" class="btn btn-primary">Minta Bantuan</a>
												<!--end::Select-->
											</div>
											<!--end::Option-->
										</div>
									</div>
									<!--end::Col-->
								</div>
								<!--end::Row-->
							</div>
							<!--end::Pricing-->
						</div>
						<!--end::Plans-->
					</div>
					<!--end::Container-->
				</div>
				<!--end::Wrapper-->
				<!--begin::Curve bottom-->
				<div class="landing-curve landing-dark-color">
					<svg viewBox="15 12 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve bottom-->
			</div>
			<!--end::Pricing Section-->
			<!--begin::Testimonials Section-->
			<div class="mt-20 mb-n20 position-relative z-index-2">
				<!--begin::Container-->
				<div class="container">
					<!--begin::Heading-->
					<div class="text-center mb-17">
						<!--begin::Title-->
						<h3 class="fs-2hx text-gray-900 mb-5" id="clients" data-kt-scroll-offset="{default: 125, lg: 150}">Komitmen Layanan</h3>
						<!--end::Title-->
						<!--begin::Description-->
						<div class="fs-5 text-muted fw-bold">Kami membantu memastikan setiap laporan memiliki alur yang jelas
						<br />mulai dari pencatatan hingga tindak lanjut.</div>
						<!--end::Description-->
					</div>
					<!--end::Heading-->
					<!--begin::Row-->
					<div class="row g-lg-10 mb-10 mb-lg-20">
						<!--begin::Col-->
						<div class="col-lg-4">
							<!--begin::Testimonial-->
							<div class="card card-flush d-flex flex-column justify-content-between border border-gray-200 shadow-sm rounded-4 p-8 h-100 mb-15 mb-lg-0">
								<!--begin::Wrapper-->
								<div class="mb-7">
									<!--begin::Rating-->
									<div class="rating mb-6">
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
									</div>
									<!--end::Rating-->
									<!--begin::Title-->
									<div class="fs-2 fw-bold text-gray-900 mb-3">Setiap laporan tercatat
									<br />dengan alur yang jelas</div>
									<!--end::Title-->
									<!--begin::Feedback-->
									<div class="text-gray-500 fw-semibold fs-4">Sampaikan kendala melalui satu tempat, lalu ikuti informasi penanganannya melalui helpdesk.</div>
									<!--end::Feedback-->
								</div>
								<!--end::Wrapper-->
								<!--begin::Author-->
								<div class="d-flex align-items-center">
									<!--begin::Avatar-->
									<div class="symbol symbol-circle symbol-50px me-5">
										<span class="symbol-label bg-light-primary rounded-circle"><i class="bi bi-ticket-perforated fs-3 text-primary" aria-hidden="true"></i></span>
									</div>
									<!--end::Avatar-->
									<!--begin::Name-->
									<div class="flex-grow-1">
										<a href="{{ route('tickets.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-6">Pencatatan Tiket</a>
										<span class="text-muted d-block fw-bold">Alur Layanan</span>
									</div>
									<!--end::Name-->
								</div>
								<!--end::Author-->
							</div>
							<!--end::Testimonial-->
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-lg-4">
							<!--begin::Testimonial-->
							<div class="card card-flush d-flex flex-column justify-content-between border border-gray-200 shadow-sm rounded-4 p-8 h-100 mb-15 mb-lg-0">
								<!--begin::Wrapper-->
								<div class="mb-7">
									<!--begin::Rating-->
									<div class="rating mb-6">
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
									</div>
									<!--end::Rating-->
									<!--begin::Title-->
									<div class="fs-2 fw-bold text-gray-900 mb-3">Laporan diarahkan
									<br />ke tim yang tepat</div>
									<!--end::Title-->
									<!--begin::Feedback-->
									<div class="text-gray-500 fw-semibold fs-4">Kategori laporan membantu tim memahami kebutuhan dan memberikan tindak lanjut yang sesuai.</div>
									<!--end::Feedback-->
								</div>
								<!--end::Wrapper-->
								<!--begin::Author-->
								<div class="d-flex align-items-center">
									<!--begin::Avatar-->
									<div class="symbol symbol-circle symbol-50px me-5">
										<span class="symbol-label bg-light-info rounded-circle"><i class="bi bi-diagram-3 fs-3 text-info" aria-hidden="true"></i></span>
									</div>
									<!--end::Avatar-->
									<!--begin::Name-->
									<div class="flex-grow-1">
										<a href="{{ route('categories.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-6">Penanganan Terarah</a>
										<span class="text-muted d-block fw-bold">Tim Helpdesk</span>
									</div>
									<!--end::Name-->
								</div>
								<!--end::Author-->
							</div>
							<!--end::Testimonial-->
						</div>
						<!--end::Col-->
						<!--begin::Col-->
						<div class="col-lg-4">
							<!--begin::Testimonial-->
							<div class="card card-flush d-flex flex-column justify-content-between border border-gray-200 shadow-sm rounded-4 p-8 h-100 mb-15 mb-lg-0">
								<!--begin::Wrapper-->
								<div class="mb-7">
									<!--begin::Rating-->
									<div class="rating mb-6">
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
										<div class="rating-label me-2 checked">
											<i class="ki-duotone ki-check-circle fs-5"></i>
										</div>
									</div>
									<!--end::Rating-->
									<!--begin::Title-->
									<div class="fs-2 fw-bold text-gray-900 mb-3">Pantau perkembangan
									<br />hingga tiket terselesaikan</div>
									<!--end::Title-->
									<!--begin::Feedback-->
									<div class="text-gray-500 fw-semibold fs-4">Dapatkan informasi tindak lanjut dan perkembangan kendala yang telah Anda sampaikan.</div>
									<!--end::Feedback-->
								</div>
								<!--end::Wrapper-->
								<!--begin::Author-->
								<div class="d-flex align-items-center">
									<!--begin::Avatar-->
									<div class="symbol symbol-circle symbol-50px me-5">
										<span class="symbol-label bg-light-success rounded-circle"><i class="bi bi-clipboard-check fs-3 text-success" aria-hidden="true"></i></span>
									</div>
									<!--end::Avatar-->
									<!--begin::Name-->
									<div class="flex-grow-1">
										<a href="{{ route('reports.index') }}" class="text-gray-900 fw-bold text-hover-primary fs-6">Informasi Progres</a>
										<span class="text-muted d-block fw-bold">Status Laporan</span>
									</div>
									<!--end::Name-->
								</div>
								<!--end::Author-->
							</div>
							<!--end::Testimonial-->
						</div>
						<!--end::Col-->
					</div>
					<!--end::Row-->
					<!--begin::Highlight-->
					<div class="d-flex flex-stack flex-wrap flex-md-nowrap card-rounded shadow p-8 p-lg-12 mb-n5 mb-lg-n13" style="background: linear-gradient(90deg, #20AA3E 0%, #03A588 100%);">
						<!--begin::Content-->
						<div class="my-2 me-5">
							<!--begin::Title-->
							<div class="fs-1 fs-lg-2qx fw-bold text-white mb-2">Butuh Bantuan?
							<span class="fw-normal">Mulai dari Helpdesk.</span></div>
							<!--end::Title-->
							<!--begin::Description-->
							<div class="fs-6 fs-lg-5 text-white fw-semibold opacity-75">Masuk untuk menyampaikan kendala dan melihat tindak lanjut layanan.</div>
							<!--end::Description-->
						</div>
						<!--end::Content-->
						<!--begin::Link-->
						<a href="{{ route('tickets.create') }}" class="btn btn-lg btn-outline border-2 btn-outline-white flex-shrink-0 my-2">Buat Tiket Bantuan</a>
						<!--end::Link-->
					</div>
					<!--end::Highlight-->
				</div>
				<!--end::Container-->
			</div>
			<!--end::Testimonials Section-->

@include('frontend.partials.footer')