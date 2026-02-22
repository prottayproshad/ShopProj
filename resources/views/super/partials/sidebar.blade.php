<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.dashboard') ? 'active' : '' }}" href="{{ route('super.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.areas.*') ? 'active' : '' }}" href="{{ route('super.areas.index') }}"><i class="bi bi-geo me-2"></i>Areas</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.users.*') ? 'active' : '' }}" href="{{ route('super.users.index') }}"><i class="bi bi-people me-2"></i>Users</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.products.*') ? 'active' : '' }}" href="{{ route('super.products.index') }}"><i class="bi bi-box-seam me-2"></i>Products</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.categories.*') ? 'active' : '' }}" href="{{ route('super.categories.index') }}"><i class="bi bi-tags me-2"></i>Categories</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.wallets.*') ? 'active' : '' }}" href="{{ route('super.wallets.index') }}"><i class="bi bi-wallet2 me-2"></i>Wallets</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.loans.*') ? 'active' : '' }}" href="{{ route('super.loans.index') }}"><i class="bi bi-cash-stack me-2"></i>Loans</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('super.reports.*') ? 'active' : '' }}" href="{{ route('super.reports.index') }}"><i class="bi bi-graph-up me-2"></i>Reports</a></li>
</ul>
