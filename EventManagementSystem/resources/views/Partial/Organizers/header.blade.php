<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.3.0/dist/chart.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Assets/panel/style.css">
    {{-- <link rel="stylesheet" href="Assets/panel/event.css">
    <link rel="stylesheet" href="Assets/panel/manage.css">
    <link rel="stylesheet" href="Assets/panel/participant.css">
    <link rel="stylesheet" href="Assets/panel/attendance.css">
    <link rel="stylesheet" href="Assets/panel/certificate.css">
    <link rel="stylesheet" href="Assets/panel/media.css">
    <link rel="stylesheet" href="Assets/panel/feedback.css">
    <link rel="stylesheet" href="Assets/panel/anounce.css">
    <link rel="stylesheet" href="Assets/panel/profile.css"> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div id="app" class="d-flex">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-calendar-alt"></i>
                    <a href="/" style="text-decoration: none; color: inherit;">EventSphere</a>
                </div>
            </div>
            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="/organizer">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Organizer Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse"
                            data-bs-target="#eventSubmenu" aria-expanded="false">
                            <i class="fas fa-calendar-check"></i>
                            <span>Event</span>
                        </a>
                        <div class="collapse" id="eventSubmenu">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item">
                                    <a class="nav-link" href="addevent">
                                        <i class="fas fa-clock"></i> Create Events
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="manageevent">
                                        <i class="fas fa-check-circle"></i> Manage Events
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse"
                            data-bs-target="#userSubmenu" aria-expanded="false">
                            <i class="fas fa-users"></i>
                            <span>Registrations</span>
                        </a>
                        <div class="collapse" id="userSubmenu">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item">
                                    <a class="nav-link" href="participant">
                                        <i class="fas fa-user"></i> Participants
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/attendance">
                            <i class="fas fa-images"></i>
                            <span>Attendance</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/certificateissue">
                            <i class="fas fa-star"></i>
                            <span>Certificates</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="omedia">
                            <i class="fas fa-bullhorn"></i>
                            <span>Media Management</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ofeedback">
                            <i class="fas fa-chart-bar"></i>
                            <span>Feedback & Queries</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="anounce">
                            <i class="fas fa-chart-bar"></i>
                            <span>Announcements</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="oprofile">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-fill">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light topbar">
                <div class="container-fluid">
                    <button class="btn btn-link sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown me-5">
                            <a class="nav-link position-relative" href="#" role="button"
                                data-bs-toggle="dropdown" id="notificationBell">
                                <i class="fas fa-bell"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-accent"
                                    id="notificationCount">
                                    0
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end notifications-dropdown"
                                id="notificationDropdown">
                                <h6 class="dropdown-header">Notifications</h6>
                                <div id="notificationList">
                                    <div class="text-center text-muted py-2">No notifications</div>
                                </div>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i>
                                <span>{{ session('UserName') }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/oprofile"><i
                                            class="fas fa-user me-2"></i>Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="/logout"><i
                                            class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

        </div>
    </div>
<script>
function loadNotifications() {
    fetch("{{ route('organizer.notifications') }}")
        .then(response => response.json())
        .then(data => {
            document.getElementById('notificationCount').textContent = data.unread;
            let list = document.getElementById('notificationList');
            list.innerHTML = '';
            if(data.notifications.length === 0){
                list.innerHTML = '<div class="text-center text-muted py-2">No notifications</div>';
            } else {
                data.notifications.forEach(function(n){
                    list.innerHTML += `
                        <a class="dropdown-item notification-item" href="#" data-id="${n.id}">
                            <div class="d-flex align-items-center">
                                <div class="notification-icon bg-${n.type === 'Announcement' ? 'primary' : (n.type === 'Reminder' ? 'warning' : 'info')}">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div class="ms-2">
                                    <div class="fw-bold">${n.title}</div>
                                    <div class="text-truncate">${n.message}</div>
                                    <small class="text-muted">${new Date(n.created_at).toLocaleString()}</small>
                                </div>
                            </div>
                        </a>
                    `;
                });

                // Mark as read on click
                document.querySelectorAll('.notification-item').forEach(function(item){
                    item.addEventListener('click', function(e){
                        e.preventDefault();
                        let id = this.getAttribute('data-id');
                        fetch("{{ route('organizer.notification.read') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({id: id})
                        })
                        .then(response => response.json())
                        .then(data => {
                            if(data.success){
                                this.remove();
                                let count = document.getElementById('notificationCount');
                                let newCount = parseInt(count.textContent) - 1;
                                count.textContent = newCount > 0 ? newCount : 0;
                            }
                        });
                    });
                });
            }
        });
}

// Bootstrap dropdown open event
document.getElementById('notificationBell').addEventListener('show.bs.dropdown', loadNotifications);
window.addEventListener('DOMContentLoaded', loadNotifications);
</script>