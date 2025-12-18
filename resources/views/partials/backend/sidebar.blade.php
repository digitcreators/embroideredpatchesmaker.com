
  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    @if ( auth()->user()->hasRoleId(1) )
        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.home')  ? "active" : "" }}" href="{{route('admin.home')}}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.order.query*')  ? "active" : "" }}" href="{{route('admin.order.query')}}">
                    <i class="bi bi-question-square"></i>
                    <span>Order Queries</span>
                </a>
            </li> --}}
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.orders.*')  ? "active" : "" }}" href="{{route('admin.orders.index')}}">
                    <i class="bi bi-menu-button-wide"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.invoices.*') ? "active" : "" }}" href="{{ route('admin.invoices.index')}}">
                    <i class="bi bi-receipt"></i>
                    <span>Invoices</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.contacts.*')  ? "active" : "" }}" href="{{route('admin.contacts.index')}}">
                    <i class="bi bi-journal-text"></i>
                    <span>Contact</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/services/*') ? '' : 'collapsed' }}" data-bs-target="#service-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-file-earmark-text-fill"></i><span>Services Management</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="service-nav" class="nav-content collapse {{ request()->routeIs('admin.services.*') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
                    <li class="nav-item">
                        <a class="{{request()->routeIs('admin.services.*')  ? "active" : "" }}" href="{{route('admin.services.index')}}">
                        <i class="bi bi-circle"></i>
                        <span>Services</span>
                        </a>
                    </li>

                </ul>
            </li><!-- End Components Nav -->

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'actives' : '' }}" href="{{ route('admin.customers.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Customers List</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('admin.setting.index')  ? "active" : "" }}" href="{{route('admin.setting.index')}}">
                    <i class="bi bi-gear"></i>
                    <span>Website Setting</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{request()->routeIs('admin.change.password')  ? "active" : "" }}" href="{{route('admin.change.password')}}">
                    <i class="bi bi-lock"></i>
                    <span>Change Password</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
        @else
        <ul class="sidebar-nav" id="sidebar-nav">

            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('customer.home')  ? "active" : "" }}" href="{{route('customer.home')}}">
                    <i class="bi bi-grid"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('customer.orders.*')  ? "active" : "" }}" href="{{route('customer.orders.index')}}">
                    <i class="bi bi-menu-button-wide"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('customer.invoices.*') ? "active" : "" }}" href="{{ route('customer.invoices.index')}}">
                    <i class="bi bi-receipt"></i>
                    <span>Invoices</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{request()->routeIs('customer.profile.*')  ? "active" : "" }}" href="{{route('customer.profile.index')}}">
                    <i class="bi bi-journal-text"></i>
                    <span>Profile</span>
                </a>
            </li>
            
            <li>
              <a class="nav-link {{request()->routeIs('customer.profile.change-password')  ? "active" : "" }}" href="{{route('customer.profile.change-password')}}">
                <i class="bi bi-lock"></i>
                <span>Change Password</span>
              </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    @endif
  </aside><!-- End Sidebar-->
