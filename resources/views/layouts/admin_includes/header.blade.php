<!-- ================== HEADER ================== -->
<div class="nk-header nk-header-fixed is-light">
    <div class="container-fluid">
        <div class="nk-header-wrap">

            <!-- Brand Logo -->
            <div class="nk-header-brand d-xl-none">
                <a href="{{ route('home') }}" class="logo-link">
                    <img class="logo-light logo-img" src="{{ asset('assets/img/LOGO_RXMCF2.png') }}" alt="logo">
                    <img class="logo-dark logo-img" src="{{ asset('assets/img/LOGO_RXMCF2.png') }}" alt="logo-dark">
                </a>
            </div>



            
            <!-- Header Tools -->
            <div class="nk-header-tools">
                <ul class="nk-quick-nav d-flex align-items-center">

<!-- ================== HEADER NOTIFICATIONS ================== -->
<!-- ================== HEADER NOTIFICATIONS ================== -->
<li class="dropdown mr-3">
    @php
        $notifications = \App\Models\Notification::where('notif_user_id', auth()->id())
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();

        $unreadCount = \App\Models\Notification::where('notif_user_id', auth()->id())
                        ->where('notif_is_read', false)
                        ->count();
    @endphp

    <a href="#" class="nk-quick-nav-icon position-relative" id="notificationDropdown" data-bs-toggle="dropdown">
        <i class="icon ni ni-bell"></i>
        @if($unreadCount > 0)
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="notification-badge">
                {{ $unreadCount }}
            </span>
        @endif
    </a>

    <div class="dropdown-menu dropdown-menu-end pt-2" aria-labelledby="notificationDropdown" style="width: 300px;">
        <h6 class="dropdown-header pb-2">Notifications</h6>
        
        <div id="notifications-list">
        @forelse($notifications as $notif)
            <a href="{{ $notif->notif_link ?? '#' }}" 
               class="dropdown-item notification-item {{ !$notif->notif_is_read ? 'fw-bold' : '' }}" 
               data-id="{{ $notif->notif_id }}">
                {{ $notif->notif_title }}
                @if(!$notif->notif_is_read)
                    <span class="badge bg-primary float-end">New</span>
                @endif
                <br>
                <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
            </a>
        @empty
            <span class="dropdown-item text-muted">No notifications</span>
        @endforelse
        </div>

        <div class="dropdown-divider"></div>
        <a href="{{ route('notifications.index') }}" class="dropdown-item text-center">View All</a>
    </div>
</li>


                    <!-- User Info -->
                    <li class="mr-3">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar sm bg-primary text-white mr-2">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <div class="user-info d-none d-md-block">
                                <div class="user-name font-weight-bold">{{ Auth::user()->name }}</div>
                                <div class="user-email text-muted small">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                    </li>

                    <!-- Logout Icon -->
                    <li>
                        <a href="#" id="openLogoutModal" class="nk-quick-nav-icon text-danger">
                            <em class="icon ni ni-signout"></em>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</div>
<!-- ================== END HEADER ================== -->


<!-- ================== LOGOUT MODAL ================== -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to log out, <strong>{{ Auth::user()->name }}</strong>?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmLogout">
            <span id="logout-text">Logout</span>
            <span id="logout-spinner" class="spinner-border spinner-border-sm d-none"></span>
        </button>
      </div>

    </div>
  </div>
</div>
<!-- ================== END LOGOUT MODAL ================== -->


<!-- ================== AJAX LOGOUT SCRIPT ================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    var logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));

    // Open modal when icon is clicked
    document.getElementById('openLogoutModal').addEventListener('click', function(e){
        e.preventDefault();
        logoutModal.show();
    });

    // Logout AJAX
    document.getElementById('confirmLogout').addEventListener('click', function(){
        var btn = this;
        btn.disabled = true;
        document.getElementById('logout-text').classList.add('d-none');
        document.getElementById('logout-spinner').classList.remove('d-none');

        fetch("{{ route('logout') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Accept": "application/json"
            },
            credentials: "same-origin"
        })
        .then(response => {
            if (response.ok) {
                logoutModal.hide();
                window.location.href = "{{ route('login') }}";
            } else {
                throw new Error("Logout failed");
            }
        })
        .catch(err => {
            alert("Logout failed. Please try again.");
            btn.disabled = false;
            document.getElementById('logout-text').classList.remove('d-none');
            document.getElementById('logout-spinner').classList.add('d-none');
            console.error(err);
        });
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const badge = document.getElementById('notification-badge');

    document.querySelectorAll('.notification-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const notifId = this.dataset.id;
            const link = this.href;

            fetch(`/notifications/read/${notifId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    // Remove "New" badge and bold
                    item.classList.remove('fw-bold');
                    const newBadge = item.querySelector('.badge');
                    if(newBadge) newBadge.remove();

                    // Update main badge
                    if(badge) {
                        let count = parseInt(badge.innerText);
                        if(count > 1) {
                            badge.innerText = count - 1;
                        } else {
                            badge.remove();
                        }
                    }

                    // Redirect to notification link
                    window.location.href = link;
                }
            })
            .catch(err => console.error(err));
        });
    });
});

</script>

<style>
    /* Sidebar for mobile */
@media (max-width: 991px) {
    .nk-sidebar {
        position: fixed;
        top: 0;
        left: -260px; /* Hidden by default */
        width: 260px;
        height: 100%;
        background: #1f2b3a;
        z-index: 1050;
        transition: left 0.3s ease-in-out;
    }

    .nk-sidebar.active {
        left: 0; /* Show sidebar */
    }

    /* Overlay */
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        z-index: 1049;
    }

    .sidebar-overlay.active {
        display: block;
    }

    /* Header adjustments */
    .nk-header {
        position: fixed;
        width: 100%;
        top: 0;
        left: 0;
        z-index: 1100;
        background: #fff;
        border-bottom: 1px solid #ddd;
    }

    .nk-header .nk-header-brand img {
        max-height: 40px;
    }

    body {
        padding-top: 70px; /* prevent header overlap */
    }
}

/* Dropdown toggle arrow */
.nk-menu-item.has-sub > .nk-menu-link:after {
    content: "\25BC";
    float: right;
    font-size: 0.75rem;
    transition: transform 0.3s;
}

.nk-menu-item.open > .nk-menu-link:after {
    transform: rotate(180deg);
}



</style>