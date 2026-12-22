<!--begin::Header-->
					<div id="kt_header" class="header" data-kt-sticky="true" data-kt-sticky-name="header" data-kt-sticky-offset="{default: '200px', lg: '300px'}">
						<!--begin::Container-->
						<div class="container-xxl d-flex flex-grow-1 flex-stack">
							<!--begin::Header Logo-->
							<div class="d-flex align-items-center me-5">
								<!--begin::Header menu toggle-->
								<div class="d-lg-none btn btn-icon btn-active-color-primary w-30px h-30px ms-n2 me-3" id="kt_header_menu_toggle">
									<i class="ki-duotone ki-abstract-14 fs-2">
										<span class="path1"></span>
										<span class="path2"></span>
									</i>
								</div>
								<!--end::Header menu toggle-->
								<a href="{{ auth()->user()->can('dashboard.view') ? route('dashboard') : url('/') }}" class="d-flex align-items-center text-decoration-none">
									<img alt="Helpdesk" src="{{ asset('gambar/Helpdeskk Logoo.png') }}" class="h-30px h-lg-40px" />
								</a>
							</div>
							<!--end::Header Logo-->
							<!--begin::Topbar-->
							<div class="d-flex align-items-center flex-shrink-0">
								<!--begin::Theme mode-->
								<div class="d-flex align-items-center ms-3 ms-lg-4">
									<a href="#" class="btn btn-icon btn-color-gray-700 btn-active-color-primary btn-outline btn-active-bg-light w-30px h-30px w-lg-40px h-lg-40px" data-kt-menu-trigger="{default:'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
										<i class="ki-duotone ki-night-day theme-light-show fs-1">
											<span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span><span class="path7"></span><span class="path8"></span><span class="path9"></span><span class="path10"></span>
										</i>
										<i class="ki-duotone ki-moon theme-dark-show fs-1">
											<span class="path1"></span><span class="path2"></span>
										</i>
									</a>
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-duotone ki-night-day fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span><span class="path7"></span><span class="path8"></span><span class="path9"></span><span class="path10"></span></i>
												</span>
												<span class="menu-title">Light</span>
											</a>
										</div>
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-duotone ki-moon fs-2"><span class="path1"></span><span class="path2"></span></i>
												</span>
												<span class="menu-title">Dark</span>
											</a>
										</div>
										<div class="menu-item px-3 my-0">
											<a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
												<span class="menu-icon" data-kt-element="icon">
													<i class="ki-duotone ki-screen fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
												</span>
												<span class="menu-title">System</span>
											</a>
										</div>
									</div>
								</div>
								<!--end::Theme mode-->
								<!--begin::User-->
								<div class="d-flex align-items-center ms-3 ms-lg-4" id="kt_header_user_menu_toggle">
									<div class="btn btn-icon btn-color-gray-700 btn-active-color-primary btn-outline btn-active-bg-light w-30px h-30px w-lg-40px h-lg-40px"
										data-kt-menu-trigger="click"
										data-kt-menu-attach="parent"
										data-kt-menu-placement="bottom-end">
										<i class="ki-duotone ki-user fs-1">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</div>
									<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
										<div class="menu-item px-3">
											<div class="menu-content d-flex align-items-center px-3">
												<div class="symbol symbol-50px me-5">
													@if (auth()->user()->avatar_path)
														<img alt="Foto Profil" src="{{ asset('storage/'.auth()->user()->avatar_path) }}" class="rounded" />
													@else
														<div class="symbol-label bg-primary">
															<span class="fs-5 fw-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
														</div>
													@endif
												</div>
												<div class="d-flex flex-column">
													<div class="fw-bold d-flex align-items-center fs-5">
														{{ auth()->user()->name }}
														<span class="badge badge-light-primary fw-bold fs-8 px-2 py-1 ms-2">
															{{ auth()->user()->role->name }}
														</span>
													</div>
													@can('profile.manage')
														<a href="{{ route('users.index') }}" class="fw-semibold text-muted text-hover-primary fs-7">
															{{ auth()->user()->email }}
														</a>
													@else
														<span class="fw-semibold text-muted fs-7">{{ auth()->user()->email }}</span>
													@endcan
												</div>
											</div>
										</div>
										<div class="separator my-2"></div>
										@can('profile.manage')
										<div class="menu-item px-5">
											<a href="{{ route('users.index') }}" class="menu-link px-5">
												<span class="menu-icon"><i class="ki-duotone ki-user fs-3"><span class="path1"></span><span class="path2"></span></i></span>
												<span class="menu-title">Profil Saya</span>
											</a>
										</div>
										@endcan
										<div class="menu-item px-5">
											<a href="{{ url('/') }}" class="menu-link px-5">
												<span class="menu-icon"><i class="ki-duotone ki-home fs-3"><span class="path1"></span><span class="path2"></span></i></span>
												<span class="menu-title">Lihat Landing Page</span>
											</a>
										</div>
										<div class="separator my-2"></div>
										<div class="menu-item px-5">
											<form method="POST" action="{{ route('logout') }}">
												@csrf
												<button type="submit" class="menu-link px-5 text-danger border-0 bg-transparent w-100 text-start">
													<span class="menu-icon"><i class="ki-duotone ki-entrance-right fs-3 text-danger"><span class="path1"></span><span class="path2"></span></i></span>
													<span class="menu-title">Keluar</span>
												</button>
											</form>
										</div>
									</div>
								</div>
								<!--end::User-->
							</div>
							<!--end::Topbar-->
						</div>
						<!--end::Container-->
						<!--begin::Separator-->
						<div class="separator"></div>
						<!--end::Separator-->
						<!--begin::Container-->
						<div class="header-menu-container container-xxl d-flex flex-stack h-lg-75px w-100" id="kt_header_nav">
							<!--begin::Menu wrapper-->
							<div class="header-menu flex-column flex-lg-row" data-kt-drawer="true" data-kt-drawer-name="header-menu" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_header_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
								<!--begin::Menu-->
								<div class="menu menu-rounded menu-column menu-lg-row menu-root-here-bg-desktop menu-active-bg menu-state-primary menu-title-gray-800 menu-arrow-gray-500 align-items-stretch flex-grow-1 my-5 my-lg-0 px-2 px-lg-0 fw-semibold fs-6" id="kt_header_menu" data-kt-menu="true">
									<!--begin:Menu item-->
									@can('dashboard.view')
									<div class="menu-item {{ request()->routeIs('dashboard') ? 'here show menu-here-bg' : '' }} me-0 me-lg-2">
										<a href="{{ route('dashboard') }}" class="menu-link py-3">
											<span class="menu-icon">
												<i class=><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
											</span>
											<span class="menu-title">Dashboard</span>
										</a>
									</div>
									@endcan
									<!--end:Menu item-->
									<!--begin:Menu item-->
									@can('viewAny', \App\Models\Ticket::class)
									<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item {{ request()->routeIs('tickets.*') ? 'here show menu-here-bg' : '' }} menu-lg-down-accordion me-0 me-lg-2">
										<span class="menu-link py-3">
											<span class="menu-title">Tiket</span>
											<span class="menu-arrow d-lg-none"></span>
										</span>
										<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-225px">
											<div class="menu-item">
												<a class="menu-link py-3" href="{{ route('tickets.index') }}">
													<span class="menu-icon">
														<i class="ki-duotone ki-element-11 fs-3">
															<span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span>
														</i>
													</span>
													<span class="menu-title">Semua Tiket</span>
												</a>
											</div>
										</div>
									</div>
									@endcan
									<!--end:Menu item-->
									<!--begin:Menu item-->
									@can('categories.manage')
										<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item {{ request()->routeIs('categories.*', 'priorities.*', 'slas.*', 'ticket-statuses.*') ? 'here show menu-here-bg' : '' }} menu-lg-down-accordion me-0 me-lg-2">
											<span class="menu-link py-3">
												<span class="menu-title">Master Data</span>
												<span class="menu-arrow d-lg-none"></span>
											</span>
											<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-225px">
												@can('categories.manage')
												<div class="menu-item">
													<a class="menu-link py-3" href="{{ route('categories.index') }}">
														<span class="menu-icon">
															<i class="ki-duotone ki-category fs-3">
																<span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span>
															</i>
														</span>
														<span class="menu-title">Kategori Masalah</span>
													</a>
												</div>
												@endcan
												@can('categories.manage')
												<div class="menu-item">
													<a class="menu-link py-3" href="{{ route('priorities.index') }}">
														<span class="menu-icon">
															<i class="ki-duotone ki-flag fs-3"><span class="path1"></span><span class="path2"></span></i>
														</span>
														<span class="menu-title">Prioritas Tiket</span>
													</a>
												</div>
												<div class="menu-item">
													<a class="menu-link py-3" href="{{ route('slas.index') }}">
														<span class="menu-icon">
															<i class="ki-duotone ki-time fs-3"><span class="path1"></span><span class="path2"></span></i>
														</span>
														<span class="menu-title">SLA</span>
													</a>
												</div>
												<div class="menu-item">
													<a class="menu-link py-3" href="{{ route('ticket-statuses.index') }}">
														<span class="menu-icon">
															<i class="ki-duotone ki-check-circle fs-3"><span class="path1"></span><span class="path2"></span></i>
														</span>
														<span class="menu-title">Status Tiket</span>
													</a>
												</div>
												@endcan
											</div>
										</div>
									@endcan
									<!--end:Menu item-->
									<!--begin:Menu item-->
									@if (auth()->user()->can('users.manage') || auth()->user()->can('permissions.manage'))
										<div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start" class="menu-item {{ request()->routeIs('agents.*', 'permissions.*') ? 'here show menu-here-bg' : '' }} menu-lg-down-accordion me-0 me-lg-2">
											<span class="menu-link py-3">
												<span class="menu-title">Administrator</span>
												<span class="menu-arrow d-lg-none"></span>
											</span>
											<div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-225px">
												@can('users.manage')
													<div class="menu-item">
														<a class="menu-link py-3" href="{{ route('agents.index') }}">
															<span class="menu-icon">
																<i class="ki-duotone ki-user-tick fs-3">
																	<span class="path1"></span><span class="path2"></span><span class="path3"></span>
																</i>
															</span>
															<span class="menu-title">Data Pengguna & Teknisi</span>
														</a>
													</div>
												@endcan
												@can('permissions.manage')
													<div class="menu-item">
														<a class="menu-link py-3" href="{{ route('permissions.index') }}">
															<span class="menu-icon">
																<i class="ki-duotone ki-lock-3 fs-3"><span class="path1"></span><span class="path2"></span></i>
															</span>
															<span class="menu-title">Hak Akses / Role Permission</span>
														</a>
													</div>
												@endcan
											</div>
										</div>
									@endif
									<!--end:Menu item-->
									<!--begin:Menu item-->
									@can('reports.view')
										<div class="menu-item {{ request()->routeIs('reports.*') ? 'here show menu-here-bg' : '' }} me-0 me-lg-2">
											<a href="{{ route('reports.index') }}" class="menu-link py-3">
												<span class="menu-title">Laporan</span>
											</a>
										</div>
									@endcan
									<!--end:Menu item-->
								</div>
								<!--end::Menu-->
								<!--begin::Actions-->
								<div class="flex-shrink-0 p-4 p-lg-0 me-lg-2">
									<!-- <a href="{{ route('tickets.index', ['show_modal' => 'createTicketModal']) }}" class="btn btn-sm btn-light-primary fw-bold w-100 w-lg-auto">+ Buat Tiket</a> -->
								</div>
								<!--end::Actions-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::Container-->
					</div>
					<!--end::Header-->