
@php
    $user = auth()->user();
@endphp

<aside class="panel-sidebar">

    <div class="panel-logo">

        <a href="{{ route('home') }}">
            <img
                src="{{ asset('materially/images/logo.svg') }}"
                alt="KebunCare"
            >
        </a>

    </div>

    <div class="panel-menu">

        @if($user->isAdmin())

            <div class="panel-menu-title">
                Dashboard
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i>
                Dashboard
            </a>

            <div class="panel-menu-title">
                Manajemen Kebun
            </div>

            <a href="{{ route('admin.blocks.index') }}"
               class="{{ request()->routeIs('admin.blocks.*') ? 'active' : '' }}">
                <i class="bi bi-tree me-2"></i>
                Blok Kebun
            </a>

            <a href="{{ route('admin.schedules.index') }}"
               class="{{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i>
                Jadwal Perawatan
            </a>

            <a href="{{ route('admin.pelaksana.index') }}"
               class="{{ request()->routeIs('admin.pelaksana.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>
                Data Pelaksana
            </a>

            <div class="panel-menu-title">
                Laporan
            </div>

            <a href="{{ route('admin.history') }}"
               class="{{ request()->routeIs('admin.history') ? 'active' : '' }}">
                <i class="bi bi-clock-history me-2"></i>
                Riwayat
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Laporan
            </a>

        @else

            <div class="panel-menu-title">
                Menu Pelaksana
            </div>

            <a href="{{ route('pelaksana.dashboard') }}"
               class="{{ request()->routeIs('pelaksana.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i>
                Dashboard
            </a>

            <a href="{{ route('pelaksana.tasks.index') }}"
               class="{{ request()->routeIs('pelaksana.tasks.*') ? 'active' : '' }}">
                <i class="bi bi-list-task me-2"></i>
                Tugas Saya
            </a>

        @endif

    </div>

</aside>
