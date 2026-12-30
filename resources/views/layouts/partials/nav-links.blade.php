<nav class="nav flex-column">

    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
       href="/dashboard">
        <i class="bi bi-grid-fill me-2"></i> Dashboard
    </a>

    <a class="nav-link {{ request()->is('dashboard/ads*') ? 'active' : '' }}"
       href="/dashboard/ads">
        <i class="bi bi-wallet2 me-2"></i> Manage Ads
    </a>

    <a class="nav-link {{ request()->is('/dashboard/competitor*') ? 'active' : '' }}"
        href="/dashboard/competitor">
        <i class="bi bi-person-badge me-2"></i> Competitor
    </a>

    <a class="nav-link {{ request()->is('/dashboard/competitorpro*') ? 'active' : '' }}"
        href="/dashboard/competitorpro">
        <i class="bi bi-person-badge me-2"></i> Competitor Pro
    </a>

    <a class="nav-link {{ request()->is('/dashboard/switchmerchant*') ? 'active' : '' }}"
        href="/dashboard/switchmerchant">
        <i class="bi bi-person-badge me-2"></i> Switch Ads
    </a>

    <a class="nav-link {{ request()->is('dashboard/adslist*') ? 'active' : '' }}"
       href="/dashboard/adslist">
        <i class="bi bi-wallet2 me-2"></i> Ads Lists
    </a>

    <a class="nav-link {{ request()->is('/dashboard/toppercopier*') ? 'active' : '' }}"
        href="/dashboard/toppercopier">
        <i class="bi bi-person-badge me-2"></i> Topper Copier 1
    </a>

    <a class="nav-link {{ request()->is('/dashboard/toppercopier2*') ? 'active' : '' }}"
        href="/dashboard/toppercopier2">
        <i class="bi bi-person-badge me-2"></i> Topper Copier 2
    </a>

    @auth
    <hr>
        @if(auth()->user()->role === 'admin')
            <a class="nav-link {{ request()->is('dashboard/users*') ? 'active' : '' }}"
            href="/dashboard/users">
                <i class="bi bi-people me-2"></i> Manage Users
            </a>
        @endif
        @if(auth()->user()->role === 'admin')
            <a class="nav-link {{ request()->is('dashboard/droplets*') ? 'active' : '' }}"
            href="/dashboard/droplets">
                <i class="bi bi-server me-2"></i> Manage Droplets
            </a>
        @endif
    @endauth

    {{-- ✅ ADD PENDING ORDERS  --}} 
    <a class="nav-link {{ request()->is('/dashboard/orders*') ? 'active' : '' }}"
        href="/dashboard/orders">
        <i class="bi bi-hourglass-split me-2"></i> Pending Orders
    </a>
    
    <a class="nav-link {{ request()->is('dashboard/mark-paid*') ? 'active' : '' }}"
       href="/dashboard/mark-paid">
        <i class="bi bi-credit-card-2-front me-2"></i> Mark as Paid
    </a>
</nav>

<div class="mt-auto pt-4">
    <form action="/logout" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </button>
    </form>
</div>