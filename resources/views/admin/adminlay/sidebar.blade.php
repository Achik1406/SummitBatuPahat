<!-- SIDEBAR -->
<section id="sidebar">
    <a href="#" class="brand">
        <i class='bx bxs-smile bx-lg'></i>
        <span class="text">AdminHub</span>
    </a>

    <ul class="side-menu top">
        <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <i class='bx bxs-dashboard bx-sm'></i>
                <span class="text">Dashboard</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/attractions*') ? 'active' : '' }}">
            <a href="{{ url('admin/attractions') }}">
                <i class='bx bxs-shopping-bag-alt bx-sm'></i>
                <span class="text">Attraction Management</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/facilities*') ? 'active' : '' }}">
            <a href="{{ url('admin/facilities') }}">
                <i class='bx bxs-doughnut-chart bx-sm'></i>
                <span class="text">Facility Management</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/gallery*') ? 'active' : '' }}">
            <a href="{{ url('admin/gallery') }}">
                <i class='bx bxs-message-dots bx-sm'></i>
                <span class="text">Gallery Management</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/meetings*') ? 'active' : '' }}">
            <a href="{{ url('admin/meetings') }}">
                <i class='bx bxs-group bx-sm'></i>
                <span class="text">Meeting/Event Management</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/promotions*') ? 'active' : '' }}">
            <a href="{{ url('admin/promotions') }}">
                <i class='bx bxs-group bx-sm'></i>
                <span class="text">Promotion Management</span>
            </a>
        </li>
        <li class="{{ request()->is('admin/rooms*') ? 'active' : '' }}">
            <a href="{{ url('admin/rooms') }}">
                <i class='bx bxs-group bx-sm'></i>
                <span class="text">Room Management</span>
            </a>
        </li>
    </ul>

    <ul class="side-menu bottom">
        <li>
            <a href="#">
                <i class='bx bxs-cog bx-sm bx-spin-hover'></i>
                <span class="text">Settings</span>
            </a>
        </li>
        <li>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; display: flex; align-items: center;">
                    <i class='bx bx-power-off bx-sm bx-burst-hover'></i>
                    <span class="text">Logout</span>
                </button>
            </form>
        </li>
    </ul>
</section>
<!-- SIDEBAR -->
