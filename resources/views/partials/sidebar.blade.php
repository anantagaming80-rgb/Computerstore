<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('/homeadmin') }}" class="brand-link">
      <img src="{{ asset('template/dist/img/AdminLTELogo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8; box-shadow: 0 0 10px #8b5cf6;">
      <span class="brand-text font-weight-light" style="font-family: 'Chakra Petch', sans-serif; font-weight: 700 !important; color: #fff; text-shadow: 0 0 5px #8b5cf6;">
          COMPUTER<span style="color: #d946ef;">STORE</span>
      </span>
    </a>
  
    <div class="sidebar">
      
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('template/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image" style="border: 2px solid #d946ef;">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="color: #fff; letter-spacing: 1px;">{{ Auth::user()->name ?? 'Admin' }}</a>
        </div>
      </div>
  
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          
          <li class="nav-header text-muted text-uppercase small" style="letter-spacing: 2px; color: #8b5cf6 !important;">Main Menu</li>
          
          <li class="nav-item">
            {{-- URL di web.php Anda adalah '/homeadmin' --}}
            <a href="{{ url('/homeadmin') }}" class="nav-link {{ request()->is('homeadmin') ? 'active' : '' }}">
              <i class="nav-icon fas fa-gauge-high" style="{{ request()->is('homeadmin') ? 'color: #fff;' : 'color: #d946ef;' }}"></i>
              <p>Dashboard</p>
            </a>
          </li>
  
          <li class="nav-item">
             {{-- URL di web.php Anda adalah '/adminproduct' --}}
            <a href="{{ url('/adminproduct') }}" class="nav-link {{ request()->is('adminproduct*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-box-open" style="{{ request()->is('adminproduct*') ? 'color: #fff;' : 'color: #d946ef;' }}"></i>
              <p>Data Product</p>
            </a>
          </li>
  
          <li class="nav-item">
             {{-- URL di web.php Anda adalah '/adminorder' --}}
            <a href="{{ url('/adminorder') }}" class="nav-link {{ request()->is('adminorder*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-cart-shopping" style="{{ request()->is('adminorder*') ? 'color: #fff;' : 'color: #d946ef;' }}"></i>
              <p>Transactions / Orders</p>
            </a>
          </li>

          <li class="nav-item">
             {{-- URL di web.php Anda adalah '/admincashflow' --}}
            <a href="{{ url('/admincashflow') }}" class="nav-link {{ request()->is('admincashflow*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-money-bill-trend-up" style="{{ request()->is('admincashflow*') ? 'color: #fff;' : 'color: #d946ef;' }}"></i>
              <p>Cashflow Report</p>
            </a>
          </li>

          <li class="nav-header text-muted text-uppercase small mt-3" style="letter-spacing: 2px; color: #8b5cf6 !important;">User Management</li>

          <li class="nav-item">
             {{-- URL di web.php Anda adalah '/adminuser' --}}
            <a href="{{ url('/adminuser') }}" class="nav-link {{ request()->is('adminuser*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-users-gear" style="{{ request()->is('adminuser*') ? 'color: #fff;' : 'color: #d946ef;' }}"></i>
              <p>Customers List</p>
            </a>
          </li>
  
          <li class="nav-item mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
            <a class="nav-link" href="{{ url('/logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               style="color: #ef4444 !important;">
                <i class="nav-icon fas fa-power-off"></i>
                <p>Logout System</p>
            </a>
            <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
                @csrf
            </form>
          </li>
  
        </ul>
      </nav>
      </div>
    </aside>