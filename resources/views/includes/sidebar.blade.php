<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo">
        <!-- Logo SVG here -->
      </span>
      <span class="app-brand-text demo menu-text fw-bold">Leave System</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
      <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ set_active('dashboard') }}">
      <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons ti ti-home"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>

    <!-- User Management -->
    @if(Auth::user()->role === 'admin')
    <li class="menu-item {{ set_active(['users.index']) }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-users"></i>
        <div data-i18n="User Management">User Management</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ set_active('users.index') }}">
          <a href="{{ route('users.index') }}" class="menu-link">
            <div data-i18n="User List">User List</div>
          </a>
        </li>
        <li class="menu-item {{ set_active('users.create') }}">
          <a href="{{ route('users.create') }}" class="menu-link">
            <div data-i18n="New User">New User</div>
          </a>
        </li>
      </ul>
    </li>
    @endif

    <!-- Leave Management -->
    <li class="menu-item {{ set_active(['leave-requests.index','leave-requests.create']) }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-calendar"></i>
        <div data-i18n="Leave Management">Leave Management</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ set_active('leave-requests.index') }}">
          <a href="{{ route('leave-requests.index') }}" class="menu-link">
            <div data-i18n="All Leaves List">All Leaves List</div>
          </a>
        </li>
        
        @if(Auth::user()->role !== 'admin')
        <li class="menu-item {{ set_active('leave-requests.create') }}">
          <a href="{{ route('leave-requests.create') }}" class="menu-link">
            <div data-i18n="Request Leave">New Request Leave</div>
          </a>
        </li>
        @endif
      </ul>
    </li>

  </ul>
</aside>
