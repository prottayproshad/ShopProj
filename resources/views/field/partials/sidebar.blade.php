<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('field.dashboard') ? 'active' : '' }}" href="{{ route('field.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('field.orders.*') ? 'active' : '' }}" href="{{ route('field.orders.index') }}"><i class="bi bi-cart me-2"></i>Orders</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('field.orders.create') }}"><i class="bi bi-plus-circle me-2"></i>New Order</a></li>
</ul>
