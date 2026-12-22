<!--begin::Footer Section-->
			<div class="mb-0">
				<!--begin::Curve top-->
				<div class="landing-curve landing-dark-color">
					<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
					</svg>
				</div>
				<!--end::Curve top-->
				<!--begin::Wrapper-->
				<div class="landing-dark-bg pt-20">
					<!--begin::Container-->
					<div class="container">
						<!--begin::Row-->
						<div class="row py-10 py-lg-20">
							<!--begin::Col-->
							<div class="col-lg-6 pe-lg-16 mb-10 mb-lg-0">
								<!--begin::Block-->
								<div class="rounded landing-dark-border bg-white bg-opacity-10 shadow-sm p-9 mb-10">
									<!--begin::Title-->
									<h2 class="text-white">Butuh Bantuan Teknis?</h2>
									<!--end::Title-->
									<!--begin::Text-->
									<span class="fw-normal fs-4 text-gray-400">Sampaikan kendala Anda melalui
									<a href="{{ route('tickets.create') }}" class="text-white opacity-75 text-hover-primary">Helpdesk</a></span>
									<!--end::Text-->
								</div>
								<!--end::Block-->
								<!--begin::Block-->
								<div class="rounded landing-dark-border bg-white bg-opacity-10 shadow-sm p-9">
									<!--begin::Title-->
									<h2 class="text-white">Perlu Mengajukan Layanan?</h2>
									<!--end::Title-->
									<!--begin::Text-->
									<span class="fw-normal fs-4 text-gray-400">Masuk untuk membuat laporan atau permintaan.
									<a href="{{ route('login') }}" class="text-white opacity-75 text-hover-primary">Masuk ke Helpdesk</a></span>
									<!--end::Text-->
								</div>
								<!--end::Block-->
							</div>
							<!--end::Col-->
							<!--begin::Col-->
							<div class="col-lg-6 ps-lg-16">
								<!--begin::Navs-->
								<div class="d-flex justify-content-center">
									<!--begin::Links-->
									<div class="d-flex fw-semibold flex-column me-20">
										<!--begin::Subtitle-->
										<h4 class="fw-bold text-gray-500 mb-6">Pusat Bantuan</h4>
										<!--end::Subtitle-->
										<!--begin::Link-->
										<a href="#how-it-works" class="text-white opacity-75 text-hover-primary fs-5 mb-6">Cara Kerja</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#portfolio" class="text-white opacity-75 text-hover-primary fs-5 mb-6">Ruang Lingkup</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#pricing" class="text-white opacity-75 text-hover-primary fs-5 mb-6">Jenis Bantuan</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#achievements" class="text-white opacity-75 text-hover-primary fs-5 mb-6">Alur Layanan</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#team" class="text-white opacity-75 text-hover-primary fs-5 mb-6">Tim Bantuan</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="{{ route('login') }}" class="text-white opacity-75 text-hover-primary fs-5">Masuk Helpdesk</a>
										<!--end::Link-->
									</div>
									<!--end::Links-->
									<!--begin::Links-->
									<div class="d-flex fw-semibold flex-column ms-lg-20">
										<!--begin::Subtitle-->
										<h4 class="fw-bold text-gray-500 mb-6">Akses Layanan</h4>
										<!--end::Subtitle-->
										<!--begin::Link-->
										<a href="{{ route('tickets.create') }}" class="d-flex align-items-center mb-6 text-decoration-none">
											<i class="bi bi-ticket-perforated fs-4 me-2 text-primary" aria-hidden="true"></i>
											<span class="text-white opacity-75 text-hover-primary fs-5">Buat Laporan</span>
										</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="{{ route('tickets.index') }}" class="d-flex align-items-center mb-6 text-decoration-none">
											<i class="bi bi-clipboard-check fs-4 me-2 text-info" aria-hidden="true"></i>
											<span class="text-white opacity-75 text-hover-primary fs-5">Akses Helpdesk</span>
										</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#service-incident" class="d-flex align-items-center mb-6 text-decoration-none">
											<i class="bi bi-wrench-adjustable-circle fs-4 me-2 text-warning" aria-hidden="true"></i>
											<span class="text-white opacity-75 text-hover-primary fs-5">Gangguan Teknis</span>
										</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="#service-request" class="d-flex align-items-center mb-6 text-decoration-none">
											<i class="bi bi-clipboard-plus fs-4 me-2 text-success" aria-hidden="true"></i>
											<span class="text-white opacity-75 text-hover-primary fs-5">Permintaan Layanan</span>
										</a>
										<!--end::Link-->
										<!--begin::Link-->
										<a href="{{ route('tickets.create') }}" class="d-flex align-items-center mb-6 text-decoration-none">
											<i class="bi bi-person-lock fs-4 me-2 text-primary" aria-hidden="true"></i>
											<span class="text-white opacity-75 text-hover-primary fs-5">Bantuan Akun</span>
										</a>
										<!--end::Link-->
									</div>
									<!--end::Links-->
								</div>
								<!--end::Navs-->
							</div>
							<!--end::Col-->
						</div>
						<!--end::Row-->
					</div>
					<!--end::Container-->
					<!--begin::Separator-->
					<div class="landing-dark-separator"></div>
					<!--end::Separator-->
					<!--begin::Container-->
					<div class="container">
						<!--begin::Wrapper-->
						<div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-10">
							<!--begin::Copyright-->
							<div class="d-flex align-items-center order-2 order-md-1">
								<!--begin::Logo-->
								<a href="<?= url('/') ?>">
									<img alt="Logo" src="<?= asset('gambar/Helpdeskk Logoo.png') ?>" class="h-50px h-md-60px" />
								</a>
								<!--end::Logo image-->
								<!--begin::Logo image-->
								<span class="mx-5 fs-6 fw-semibold text-gray-600 pt-1">&copy; {{ date('Y') }} Helpdesk</span>
								<!--end::Logo image-->
							</div>
							<!--end::Copyright-->
							<!--begin::Menu-->
							<ul class="menu menu-gray-600 menu-hover-primary fw-semibold fs-6 fs-md-5 order-1 mb-5 mb-md-0">
								<li class="menu-item">
									<a href="#home" class="menu-link px-2">Beranda</a>
								</li>
								<li class="menu-item mx-5">
									<a href="#how-it-works" class="menu-link px-2">Bantuan</a>
								</li>
								<li class="menu-item">
									<a href="{{ route('login') }}" class="menu-link px-2">Masuk</a>
								</li>
							</ul>
							<!--end::Menu-->
						</div>
						<!--end::Wrapper-->
					</div>
					<!--end::Container-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Footer Section-->
			<!--begin::Scrolltop-->
			<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
				<i class="ki-duotone ki-arrow-up">
					<span class="path1"></span>
					<span class="path2"></span>
				</i>
			</div>
			<!--end::Scrolltop-->
		</div>
		<!--end::Root-->
		<!--end::Main-->
		<!--begin::Scrolltop-->
		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-duotone ki-arrow-up">
				<span class="path1"></span>
				<span class="path2"></span>
			</i>
		</div>
		<!--end::Scrolltop-->
		<!--begin::Javascript-->
		<script>var hostUrl = "<?= asset('assets').'/' ?>";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="<?= asset('assets/plugins/global/plugins.bundle.js') ?>"></script>
		<script src="<?= asset('assets/js/scripts.bundle.js') ?>"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="<?= asset('assets/plugins/custom/fslightbox/fslightbox.bundle.js') ?>"></script>
		<script src="<?= asset('assets/plugins/custom/typedjs/typedjs.bundle.js') ?>"></script>
		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="<?= asset('assets/js/custom/landing.js') ?>"></script>
		<!--end::Custom Javascript-->
		<!--end::Javascript-->
	</body>
	<!--end::Body-->
</html>