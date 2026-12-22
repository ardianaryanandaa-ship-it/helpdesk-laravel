<!--begin::Footer-->
					<div class="footer py-4 d-flex flex-lg-column" id="kt_footer">
						<!--begin::Container-->
						<div class="container-xxl d-flex flex-column flex-md-row align-items-center justify-content-between">
							<!--begin::Copyright-->
							<div class="text-gray-900 order-2 order-md-1">
								<span class="text-muted fw-semibold me-1">{{ date('Y') }}&copy;</span>
								<a href="{{ url('/') }}" class="text-gray-800 text-hover-primary">Helpdesk System</a>
							</div>
							<!--end::Copyright-->
							<!--begin::Menu-->
							<ul class="menu menu-gray-600 menu-hover-primary fw-semibold order-1">
								<li class="menu-item">
									<a href="{{ url('/') }}" class="menu-link px-2">
										<i class="ki-duotone ki-home fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>Beranda
									</a>
								</li>
								<li class="menu-item">
									<a href="{{ route('tickets.index') }}" class="menu-link px-2">
										<i class="ki-duotone ki-element-11 fs-4 me-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>Tiket Saya
									</a>
								</li>
							</ul>
							<!--end::Menu-->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Footer-->
				</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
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
		<script>var hostUrl = "{{ asset('assets') }}/";</script>
		<!--begin::Global Javascript Bundle-->
		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript-->
		<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
		<!--end::Vendors Javascript-->
		@stack('scripts')
		@auth
			<script>
				document.addEventListener('DOMContentLoaded', function () {
					const idleTimeoutMs = 120000;
					const heartbeatIntervalMs = 15000;
					const activityUrl = @json(route('session.activity'));
					const logoutUrl = @json(route('logout'));
					const loginUrl = @json(route('login'));
					const csrfToken = @json(csrf_token());
					let lastInteractionAt = Date.now();
					let lastHeartbeatAt = Date.now();
					let idleTimer;
					let heartbeatTimer = null;
					let heartbeatInFlight = false;
					let activityPending = false;
					let logoutSubmitted = false;

					function submitLogout() {
						if (logoutSubmitted) {
							return;
						}

						logoutSubmitted = true;

						const form = document.createElement('form');
						form.method = 'POST';
						form.action = logoutUrl;

						const token = document.createElement('input');
						token.type = 'hidden';
						token.name = '_token';
						token.value = csrfToken;

						form.appendChild(token);
						document.body.appendChild(form);
						form.submit();
					}

					async function sendHeartbeat() {
						heartbeatTimer = null;

						if (!activityPending || heartbeatInFlight) {
							return;
						}

						activityPending = false;
						heartbeatInFlight = true;

						try {
							const response = await fetch(activityUrl, {
								method: 'POST',
								credentials: 'same-origin',
								headers: {
									'Accept': 'application/json',
									'X-CSRF-TOKEN': csrfToken
								}
							});

							if (response.status === 401) {
								logoutSubmitted = true;
								window.location.assign(loginUrl);

								return;
							}

							if (!response.ok) {
								throw new Error('Gagal memperbarui aktivitas sesi.');
							}

							lastHeartbeatAt = Date.now();
						} catch (error) {
							console.error(error);
						} finally {
							heartbeatInFlight = false;

							if (activityPending) {
								scheduleHeartbeat();
							}
						}
					}

					function scheduleHeartbeat() {
						if (heartbeatTimer !== null) {
							window.clearTimeout(heartbeatTimer);
						}

						const delay = Math.max(0, heartbeatIntervalMs - (Date.now() - lastHeartbeatAt));
						heartbeatTimer = window.setTimeout(sendHeartbeat, delay);
					}

					function recordActivity() {
						const now = Date.now();

						if (now - lastInteractionAt < 1000) {
							return;
						}

						lastInteractionAt = now;
						activityPending = true;
						window.clearTimeout(idleTimer);
						idleTimer = window.setTimeout(submitLogout, idleTimeoutMs);

						if (!heartbeatInFlight) {
							scheduleHeartbeat();
						}
					}

					idleTimer = window.setTimeout(submitLogout, idleTimeoutMs);

					['keydown', 'mousedown', 'mousemove', 'scroll', 'touchstart', 'input'].forEach(function (eventName) {
						document.addEventListener(eventName, recordActivity, { passive: true });
					});
				});
			</script>
		@endauth
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				@if (session('status'))
					Swal.fire({
						icon: 'success',
						title: 'Berhasil',
						text: @json(session('status')),
						confirmButtonText: 'OK',
						timer: 3200,
						timerProgressBar: true
					});
				@endif

				@if ($errors->any())
					Swal.fire({
						icon: 'error',
						title: 'Gagal',
						text: @json($errors->first()),
						confirmButtonText: 'OK'
					});
				@endif
			});
		</script>
		<!--end::Javascript-->
	</body>
	<!--end::Body-->
</html>