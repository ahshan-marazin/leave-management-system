	{{-- <!--**********************************
            Nav header start
        ***********************************-->
		<div class="nav-header">
			<a href="{{ route('dashboard') }}" class="brand-logo">
	<svg class="logo-abbr" width="55" height="55" viewBox="0 0 55 55" xmlns="http://www.w3.org/2000/svg">
		<!-- Circle background -->
		<circle cx="27.5" cy="27.5" r="27.5" fill="url(#paint0_linear)" />

		<!-- Text "DS" in the center -->
		<text x="50%" y="50%" text-anchor="middle" dominant-baseline="middle" font-family="Arial, sans-serif"
			font-size="18" fill="#ffffff">DS</text>

		<defs>
			<linearGradient id="paint0_linear" x1="0" y1="0" x2="55" y2="55" gradientUnits="userSpaceOnUse">
				<stop stop-color="#4A00E0" />
				<stop offset="1" stop-color="#8E2DE2" />
			</linearGradient>
		</defs>
	</svg>

	<div class="brand-title">
		<h2 class="">Kalmunai.</h2>
		<span class="brand-sub-title">Ds Office</span>
	</div>
	</a>

	<div class="nav-control">
		<div class="hamburger">
			<span class="line"></span><span class="line"></span><span class="line"></span>
		</div>
	</div>
	</div>
	<!--**********************************
            Nav header end
        ***********************************-->

	<!--**********************************
            Header start
        ***********************************-->
	<div class="header border-bottom">
		<div class="header-content">
			<nav class="navbar navbar-expand">
				<div class="collapse navbar-collapse justify-content-between">
					<div class="header-left">
						<div class="dashboard_bar">Dashboard</div>
					</div>
					<ul class="navbar-nav header-right">
						<li class="nav-item dropdown header-profile">
							<p>Welcome, {{ auth()->user()->name }}</p>
							<a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
								<img src="{{ asset('assets/images/user.jpg') }}" width="56" alt="" />
							</a>
							<div class="dropdown-menu dropdown-menu-end">
								<a href="#" class="dropdown-item ai-icon">
									<svg id="icon-user1" xmlns="http://www.w3.org/2000/svg" class="text-primary" width="18"
										height="18" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
										stroke-linecap="round" stroke-linejoin="round">
										<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
										<circle cx="12" cy="7" r="4"></circle>
									</svg>
									<span class="ms-2">{{ auth()->user()->name }} </span>

								</a>

								<form method="POST" action="{{ route('logout') }}">
									@csrf
									<button type="submit" class="dropdown-item"
										onclick="event.preventDefault(); this.closest('form').submit();">
										<i class="bi bi-box-arrow-right"></i> Log Out
									</button>
								</form>
							</div>
						</li>

					</ul>
				</div>
			</nav>
		</div>
	</div>
	<!--**********************************
            Header end ti-comment-alt
        ***********************************-->

	--}}

	<nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
		id="layout-navbar">
		<div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
			<a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
				<i class="ti ti-menu-2 ti-md"></i>
			</a>
		</div>

		<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
			<!-- Search -->
			{{-- <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                  <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
                    <i class="ti ti-search ti-md me-2 me-lg-4 ti-lg"></i>
                    <span class="d-none d-md-inline-block text-muted fw-normal">Search (Ctrl+/)</span>
                  </a>
                </div>
              </div> --}}
			<!-- /Search -->

			<ul class="navbar-nav flex-row align-items-center ms-auto">
				<!-- Language -->
				{{-- <li class="nav-item dropdown-language dropdown">
                  <a
                    class="nav-link btn btn-text-secondary btn-icon rounded-pill dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <i class="ti ti-language rounded-circle ti-md"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-language="en" data-text-direction="ltr">
                        <span>English</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-language="fr" data-text-direction="ltr">
                        <span>French</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-language="ar" data-text-direction="rtl">
                        <span>Arabic</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-language="de" data-text-direction="ltr">
                        <span>German</span>
                      </a>
                    </li>
                  </ul>
                </li> --}}
				<!--/ Language -->

				{{-- <!-- Style Switcher -->
                <li class="nav-item dropdown-style-switcher dropdown">
                  <a
                    class="nav-link btn btn-text-secondary btn-icon rounded-pill dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <i class="ti ti-md"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                        <span class="align-middle"><i class="ti ti-sun ti-md me-3"></i>Light</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                        <span class="align-middle"><i class="ti ti-moon-stars ti-md me-3"></i>Dark</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                        <span class="align-middle"
                          ><i class="ti ti-device-desktop-analytics ti-md me-3"></i>System</span
                        >
                      </a>
                    </li>
                  </ul>
                </li> --}}
				<!-- / Style Switcher-->

				<!-- Quick links  -->
				{{-- <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown">
                  <a
                    class="nav-link btn btn-text-secondary btn-icon rounded-pill btn-icon dropdown-toggle hide-arrow"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false">
                    <i class="ti ti-layout-grid-add ti-md"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-end p-0">
                    <div class="dropdown-menu-header border-bottom">
                      <div class="dropdown-header d-flex align-items-center py-3">
                        <h6 class="mb-0 me-auto">Shortcuts</h6>
                        <a
                          href="javascript:void(0)"
                          class="btn btn-text-secondary rounded-pill btn-icon dropdown-shortcuts-add"
                          data-bs-toggle="tooltip"
                          data-bs-placement="top"
                          title="Add shortcuts"
                          ><i class="ti ti-plus text-heading"></i
                        ></a>
                      </div>
                    </div>
                    <div class="dropdown-shortcuts-list scrollable-container">
                      <div class="row row-bordered overflow-visible g-0">
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-calendar ti-26px text-heading"></i>
                          </span>
                          <a href="app-calendar.html" class="stretched-link">Calendar</a>
                          <small>Appointments</small>
                        </div>
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-file-dollar ti-26px text-heading"></i>
                          </span>
                          <a href="app-invoice-list.html" class="stretched-link">Invoice App</a>
                          <small>Manage Accounts</small>
                        </div>
                      </div>
                      <div class="row row-bordered overflow-visible g-0">
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-user ti-26px text-heading"></i>
                          </span>
                          <a href="app-user-list.html" class="stretched-link">User App</a>
                          <small>Manage Users</small>
                        </div>
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-users ti-26px text-heading"></i>
                          </span>
                          <a href="app-access-roles.html" class="stretched-link">Role Management</a>
                          <small>Permission</small>
                        </div>
                      </div>
                      <div class="row row-bordered overflow-visible g-0">
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-device-desktop-analytics ti-26px text-heading"></i>
                          </span>
                          <a href="index.html" class="stretched-link">Dashboard</a>
                          <small>User Dashboard</small>
                        </div>
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-settings ti-26px text-heading"></i>
                          </span>
                          <a href="pages-account-settings-account.html" class="stretched-link">Setting</a>
                          <small>Account Settings</small>
                        </div>
                      </div>
                      <div class="row row-bordered overflow-visible g-0">
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-help ti-26px text-heading"></i>
                          </span>
                          <a href="pages-faq.html" class="stretched-link">FAQs</a>
                          <small>FAQs & Articles</small>
                        </div>
                        <div class="dropdown-shortcuts-item col">
                          <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                            <i class="ti ti-square ti-26px text-heading"></i>
                          </span>
                          <a href="modal-examples.html" class="stretched-link">Modals</a>
                          <small>Useful Popups</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </li> --}}
				<!-- Quick links -->

				<!-- Notification -->
				<li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
					<a class="nav-link btn btn-text-secondary btn-icon rounded-pill dropdown-toggle hide-arrow"
						href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside"
						aria-expanded="false">
						<span class="position-relative">
							<i class="ti ti-bell ti-md"></i>

							@php
							use App\Models\LeaveRequest;
							use Illuminate\Support\Facades\Auth;

							$unreadCount = LeaveRequest::where('user_id', Auth::id())
							->whereIn('status', ['Approved', 'Rejected'])
							->where('is_read', false)
							->count();
							@endphp

							@if ($unreadCount > 0)
							<span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>
							@endif
						</span>
					</a>

					<ul class="dropdown-menu dropdown-menu-end p-0">
						<li class="dropdown-menu-header border-bottom">
							<div class="dropdown-header d-flex align-items-center py-3">
								<h6 class="mb-0 me-auto">Notifications</h6>
								<div class="d-flex align-items-center h6 mb-0">
									<span class="badge bg-label-primary me-2">{{ $unreadCount }} New</span>
									<form action="{{ route('notifications.markAllRead') }}" method="POST">
										@csrf
										<button type="submit"
											class="btn btn-text-secondary rounded-pill btn-icon dropdown-notifications-all"
											data-bs-toggle="tooltip" data-bs-placement="top" title="Mark all as read">
											<i class="ti ti-mail-opened text-heading"></i>
										</button>
									</form>
								</div>
							</div>
						</li>

						<li class="dropdown-notifications-list scrollable-container"
							style="max-height: 350px; overflow-y: auto;">
							<ul class="list-group list-group-flush">
								@php
								$notifications = LeaveRequest::where('user_id', Auth::id())
								->whereIn('status', ['Approved', 'Rejected'])
								->latest()
								->take(5)
								->get();
								@endphp

								@forelse ($notifications as $leave)
								<li
									class="list-group-item list-group-item-action dropdown-notifications-item {{ $leave->is_read ? 'marked-as-read' : '' }}">
									<div class="d-flex">
										<div class="flex-shrink-0 me-3">
											<div class="avatar">
												<span
													class="avatar-initial rounded-circle {{ $leave->status == 'Approved' ? 'bg-label-success' : 'bg-label-danger' }}">
													<i
														class="ti {{ $leave->status == 'Approved' ? 'ti-check' : 'ti-x' }}"></i>
												</span>
											</div>
										</div>
										<div class="flex-grow-1">
											<h6 class="mb-1 small">
												Leave {{ strtolower($leave->status) }}
											</h6>
											<small class="mb-1 d-block text-body">
												Your leave from
												<b>{{ \Carbon\Carbon::parse($leave->start_date)->format('d M Y') }}</b>
												to
												<b>{{ \Carbon\Carbon::parse($leave->end_date)->format('d M Y') }}</b>
												has been {{ strtolower($leave->status) }}.
											</small>
											<small class="text-muted">
												{{ $leave->updated_at->diffForHumans() }}
											</small>
										</div>
										<div class="flex-shrink-0 dropdown-notifications-actions">
											<a href="{{ route('leave-requests.index') }}" class="dropdown-notifications-read">
												<span class="badge badge-dot"></span>
											</a>
										</div>
									</div>
								</li>
								@empty
								<li class="list-group-item text-center text-muted py-3">
									No new notifications
								</li>
								@endforelse
							</ul>
						</li>

						<li class="border-top">
							<div class="d-grid p-3">
								<a class="btn btn-primary btn-sm d-flex justify-content-center"
									href="{{ route('leave-requests.index') }}">
									<small class="align-middle">View all leaves</small>
								</a>
							</div>
						</li>
					</ul>
				</li>
				<!--/ Notification -->

				<!-- User -->
				<li class="nav-item navbar-dropdown dropdown-user dropdown">
					<a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);"
						data-bs-toggle="dropdown">
						<div class="avatar avatar-online">
							<img src="../../assets/img/avatars/1.png" alt class="rounded-circle" />
						</div>
					</a>
					<ul class="dropdown-menu dropdown-menu-end">
						<li>
							<a class="dropdown-item mt-0" href="pages-account-settings-account.html">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0 me-2">
										<div class="avatar avatar-online">
											<img src="../../assets/img/avatars/1.png" alt class="rounded-circle" />
										</div>
									</div>
									<div class="flex-grow-1">
										<h6 class="mb-0">{{ auth()->user()->name }} </h6>
										<small class="text-muted">{{ auth()->user()->name }} </small>
									</div>
								</div>
							</a>
						</li>
						<li>
							<div class="dropdown-divider my-1 mx-n2"></div>
						</li>

						<li>
							<div class="d-grid px-2 pt-2 pb-1">
								<form method="POST" action="{{ route('logout') }}" id="logout-form">
									@csrf
									<a class="btn btn-sm btn-danger d-flex" href="#"
										onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
										<small class="align-middle">Logout</small>
										<i class="ti ti-logout ms-2 ti-14px"></i>
									</a>
								</form>
							</div>
						</li>
					</ul>
				</li>
				<!--/ User -->
			</ul>
		</div>

		<!-- Search Small Screens -->
		<div class="navbar-search-wrapper search-input-wrapper d-none">
			<input type="text" class="form-control search-input container-xxl border-0" placeholder="Search..."
				aria-label="Search..." />
			<i class="ti ti-x search-toggler cursor-pointer"></i>
		</div>
	</nav>