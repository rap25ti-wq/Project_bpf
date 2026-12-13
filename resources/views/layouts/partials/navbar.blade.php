
<nav class="panel-navbar">

    <div class="d-flex align-items-center gap-3">

        <button
            type="button"
            id="sidebarToggle"
            class="btn btn-light border"
            aria-label="Buka menu"
        >
            <i class="bi bi-list fs-5"></i>
        </button>

        <span class="fw-semibold">
            @yield('title', 'Dashboard')
        </span>

    </div>

    <div class="d-flex align-items-center gap-3">

        <div class="text-end d-none d-sm-block">

            <div class="fw-semibold small">
                {{ auth()->user()->name }}
            </div>

            <div class="text-secondary small">
                {{ auth()->user()->isAdmin() ? 'Administrator' : 'Pelaksana' }}
            </div>

        </div>

        <div class="dropdown">

            <button
                class="btn btn-light border rounded-circle"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <i class="bi bi-person"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <span class="dropdown-item-text small">
                        {{ auth()->user()->name }}
                    </span>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Keluar
                        </button>

                    </form>
                </li>

            </ul>

        </div>

    </div>

</nav>
