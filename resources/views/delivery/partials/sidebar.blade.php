<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('delivery.dashboard') ? 'active' : '' }}" href="{{ route('delivery.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('delivery.orders.*') ? 'active' : '' }}" href="{{ route('delivery.orders.index') }}"><i class="bi bi-cart me-2"></i>My Deliveries</a></li>
</ul>
