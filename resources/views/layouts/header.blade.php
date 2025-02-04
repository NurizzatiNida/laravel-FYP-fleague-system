<!--begin::Header-->
<div id="kt_header" style="" class="header align-items-stretch">
    <!--begin::Container-->
    <div class="container-fluid d-flex align-items-stretch justify-content-between">
        <!--begin::Wrapper-->
        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
            <!--begin::Navbar-->
            <div class="d-flex align-items-stretch" id="kt_header_nav">
                <!--begin::Menu wrapper-->
                <div class="header-menu align-items-stretch" data-kt-drawer="true" data-kt-drawer-name="header-menu"
                    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="end"
                    data-kt-drawer-toggle="#kt_header_menu_mobile_toggle" data-kt-swapper="true"
                    data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav'}">
                    <!--begin::Menu-->
                    <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch"
                        id="#kt_header_menu" data-kt-menu="true">
                        <div class="menu-item me-lg-1">
                            @if (auth()->user()->role == 'player')
                                <a class="menu-link py-3" href="{{ route('player.home') }}">
                                @elseif(auth()->user()->role == 'admin')
                                    <a class="menu-link py-3" href="{{ route('admin.index') }}">
                                    @else
                                        <a class="menu-link py-3" href="{{ route('userindex') }}">
                            @endif

                            <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                    </div>
                    <div class="menu menu-lg-rounded menu-column menu-lg-row menu-state-bg menu-title-gray-700 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-400 fw-bold my-5 my-lg-0 align-items-stretch"
                        id="#kt_header_menu" data-kt-menu="true">
                        <div class="menu-item me-lg-1">
                            @if (auth()->user()->role == 'player')
                                <a class="menu-link py-3" href="{{ route('playerprofile') }}">
                                @elseif(auth()->user()->role == 'admin')
                                    <a class="menu-link py-3" href="{{ route('adminprofile') }}">
                                    @else
                                        <a class="menu-link py-3" href="{{ route('profile') }}">
                            @endif

                            <span class="menu-title">Profile</span>
                            </a>
                        </div>
                    </div>
                    <!--end::Menu-->
                </div>
                <!--end::Menu wrapper-->
            </div>
            <!--end::Navbar-->

            <!--begin::Topbar-->
            <div class="d-flex align-items-stretch flex-shrink-0">
                <!--begin::Notification Icon-->
                <div class="d-flex align-items-center me-3 position-relative">
                <div class="dropdown">
                    <a href="#" class="btn btn-light btn-icon rounded-circle shadow-sm position-relative" id="notification-icon" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell fs-4"></i>
                        <span id="notification-badge" class="badge badge-circle badge-danger position-absolute top-0 start-100 translate-middle" style="display: none;">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg rounded-3 p-3" style="width: 450px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-dark m-0">Notifications</h6>
                            <button class="btn btn-sm btn-link text-muted" onclick="deleteAllNotifications()">Mark all as read</button>
                        </div>
                        <hr class="dropdown-divider">
                        <ul id="notifications-container" class="list-group list-group-flush overflow-auto" style="max-height: 300px;">
                            <li class="text-muted text-center small">No new notifications.</li>
                        </ul>
                    </div>
                </div>



                </div>
                <!--end::Notification Icon-->

                <!--begin::User-->
                <div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
                    <div class="cursor-pointer symbol symbol-30px symbol-md-40px" data-kt-menu-trigger="click"
                        data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                        @if (auth()->user()->role == 'player' && auth()->user()->player->gender == 'm')
                            <img src="{{ asset('metronic/assets/media/avatars/player.svg') }}" alt="user" />
                        @elseif(auth()->user()->role == 'player' && auth()->user()->player->gender == 'f')
                            <img src="{{ asset('metronic/assets/media/avatars/fplayer.svg') }}" alt="user" />
                        @elseif(auth()->user()->role == 'player' && auth()->user()->player->gender == '')
                            <img src="{{ asset('metronic/assets/media/avatars/blank.png') }}" alt="user" />
                        @elseif(auth()->user()->role == 'admin')
                            <img src="{{ asset('metronic/assets/media/avatars/admin.png') }}" alt="user" />
                        @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == 'm')
                            <img src="{{ asset('metronic/assets/media/avatars/boy.svg') }}" alt="user" />
                        @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == 'f')
                            <img src="{{ asset('metronic/assets/media/avatars/girl.svg') }}" alt="user" />
                        @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == '')
                            <img src="{{ asset('metronic/assets/media/avatars/blank.png') }}" alt="user" />
                        @endif
                    </div>
                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <div class="menu-content d-flex align-items-center px-3">
                                <div class="symbol symbol-50px me-5">
                                    @if (auth()->user()->role == 'player' && auth()->user()->player->gender == 'm')
                                        <img src="{{ asset('metronic/assets/media/avatars/player.svg') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'player' && auth()->user()->player->gender == 'f')
                                        <img src="{{ asset('metronic/assets/media/avatars/fplayer.svg') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'player' && auth()->user()->player->gender == '')
                                        <img src="{{ asset('metronic/assets/media/avatars/blank.png') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'admin')
                                        <img src="{{ asset('metronic/assets/media/avatars/admin.png') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == 'm')
                                        <img src="{{ asset('metronic/assets/media/avatars/boy.svg') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == 'f')
                                        <img src="{{ asset('metronic/assets/media/avatars/girl.svg') }}" alt="user" />
                                    @elseif(auth()->user()->role == 'user' && auth()->user()->coach->gender == '')
                                        <img src="{{ asset('metronic/assets/media/avatars/blank.png') }}" alt="user" />
                                    @endif
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="fw-bolder d-flex align-items-center fs-5">{{ Auth::user()->name }}
                                        <span class="badge badge-light-success fw-bolder fs-8 px-2 py-1 ms-2">{{ Auth::user()->role }}</span>
                                    </div>
                                    <a class="fw-bold text-muted text-hover-primary fs-7">{{ Auth::user()->email }}</a>
                                </div>
                            </div>
                        </div>
                        <div class="separator my-2"></div>
                        <div class="menu-item px-5">
                            @if (auth()->user()->role == 'player')
                                <a href="{{ route('playerprofile') }}" class="menu-link px-5">My Profile</a>
                            @elseif(auth()->user()->role == 'admin')
                                <a href="{{ route('adminprofile') }}" class="menu-link px-5">My Profile</a>
                            @else
                                <a href="{{ route('profile') }}" class="menu-link px-5">My Profile</a>
                            @endif
                        </div>
                        <div class="menu-item px-5">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a href="{{ route('logout') }}" class="menu-link px-5"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Sign Out
                            </a>
                        </div>
                    </div>
                </div>
                <!--end::User -->
            </div>
            <!--end::Topbar-->
        </div>
        <!--end::Wrapper-->
    </div>
    <!--end::Container-->
</div>
<!--end::Header-->


<!-- Add at the end of the <body> section -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notificationBadge = document.getElementById('notification-badge');
    const notificationsContainer = document.getElementById('notifications-container');

    // Fetch notifications and populate the dropdown
    function fetchNotifications() {
        fetch("{{ route('notifications.fetch') }}")
            .then(response => response.json())
            .then(data => {
                const unreadCount = data.notifications.length;

                // Update the notification badge
                notificationBadge.style.display = unreadCount > 0 ? 'block' : 'none';
                notificationBadge.textContent = unreadCount;

                // Populate the notifications dropdown
                notificationsContainer.innerHTML = data.notifications.map(notification => `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-dark fw-bold">${notification.message}</span>
                            <br>
                            <span class="text-muted small">${new Date(notification.created_at).toLocaleString()}</span>
                        </div>
                    </li>
                `).join('') || '<li class="text-muted text-center small">No new notifications.</li>';
            })
            .catch(error => console.error('Error fetching notifications:', error));
    }

    // Clear all notifications
    function deleteAllNotifications() {
        fetch("{{ route('notifications.deleteAll') }}", {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        })
            .then(response => response.json())
            .then(() => {
                notificationBadge.style.display = 'none';
                notificationsContainer.innerHTML = '<li class="text-muted text-center small">No new notifications.</li>';
            })
            .catch(error => console.error('Error deleting notifications:', error));
    }

    // Initial fetch of notifications
    fetchNotifications();

    // Fetch notifications every 30 seconds
    setInterval(fetchNotifications, 30000);

    // Expose deleteAllNotifications to global scope
    window.deleteAllNotifications = deleteAllNotifications;
});


</script>
