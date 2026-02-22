<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}"><i class="bi bi-cart me-2"></i>Orders</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.wallet.*') ? 'active' : '' }}" href="{{ route('customer.wallet.index') }}"><i class="bi bi-wallet2 me-2"></i>Wallet</a></li>
    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.loans.*') ? 'active' : '' }}" href="{{ route('customer.loans.index') }}"><i class="bi bi-cash-stack me-2"></i>Loans</a></li>
</ul>
