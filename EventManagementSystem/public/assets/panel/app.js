// EventSphere Admin Dashboard App
class EventSphereApp {
    constructor() {
        this.currentPage = 'dashboard';
        this.sidebarCollapsed = false;
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadPage('dashboard');
        this.setupCharts();
    }

    setupEventListeners() {
        // Sidebar navigation
        document.querySelectorAll('.sidebar-nav .nav-link[data-page]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const page = link.getAttribute('data-page');
                this.loadPage(page);
                this.setActiveNavItem(link);
            });
        });

        // Sidebar toggle
        // document.getElementById('sidebarToggle').addEventListener('click', () => {
        //     this.toggleSidebar();
        // });
          // Sidebar toggle
         let sidebarOpen = true;  // Assume sidebar initially open

document.getElementById('sidebarToggle').addEventListener('click', () => {
    if (sidebarOpen) {
        // Sidebar band karna hai
        document.getElementById('close_side').style.paddingLeft = '100px';
        this.toggleSidebar();  // Assuming this function hides the sidebar
        sidebarOpen = false;
    } else {
        // Sidebar kholna hai
        document.getElementById('close_side').style.paddingLeft = '300px';
        this.toggleSidebar();  // Assuming this function shows the sidebar
        sidebarOpen = true;
    }
});

        // Mobile responsive
        this.handleResponsive();
        window.addEventListener('resize', () => this.handleResponsive());
    }

    loadPage(pageName) {
        this.currentPage = pageName;
        const content = document.getElementById('content');
        
        // Add loading state
        content.innerHTML = '<div class="text-center py-5"><div class="loading-spinner"></div></div>';
        
        // Simulate loading delay for better UX
        setTimeout(() => {
            content.innerHTML = this.getPageContent(pageName);
            content.classList.add('fade-in');
            
            // Re-initialize charts if needed
            if (pageName === 'dashboard' || pageName === 'reports') {
                setTimeout(() => this.setupCharts(), 100);
            }
        }, 300);
    }

    getPageContent(pageName) {
        const pages = {
            dashboard: this.getDashboardContent(),
            'events-pending': this.getPendingEventsContent(),
            'events-approved': this.getApprovedEventsContent(),
            'events-rejected': this.getRejectedEventsContent(),
            'users-participants': this.getParticipantsContent(),
            'users-organizers': this.getOrganizersContent(),
            'users-admins': this.getAdminsContent(),
            media: this.getMediaContent(),
            feedback: this.getFeedbackContent(),
            announcements: this.getAnnouncementsContent(),
            reports: this.getReportsContent(),
            settings: this.getSettingsContent()
        };

        return pages[pageName] || this.getDashboardContent();
    }

    getDashboardContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Dashboard</h1>
                <div class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    ${new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon primary">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="ms-3 flex-fill">
                                    <div class="stats-number">2,847</div>
                                    <div class="stats-label">Total Users</div>
                                    <div class="stats-change positive">
                                        <i class="fas fa-arrow-up"></i> +12% from last month
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon success">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="ms-3 flex-fill">
                                    <div class="stats-number">156</div>
                                    <div class="stats-label">Total Events</div>
                                    <div class="stats-change positive">
                                        <i class="fas fa-arrow-up"></i> +8% from last month
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon warning">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="ms-3 flex-fill">
                                    <div class="stats-number">23</div>
                                    <div class="stats-label">Pending Approvals</div>
                                    <div class="stats-change negative">
                                        <i class="fas fa-arrow-down"></i> -3% from last month
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon info">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="ms-3 flex-fill">
                                    <div class="stats-number">1,932</div>
                                    <div class="stats-label">Feedback Received</div>
                                    <div class="stats-change positive">
                                        <i class="fas fa-arrow-up"></i> +18% from last month
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="row g-4 mb-4">
                <div class="col-xl-8">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">User Growth</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="userGrowthChart" class="chart-container"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">Event Categories</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="eventCategoriesChart" class="chart-container"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Activity</h5>
                    <button class="btn btn-sm btn-accent">View All</button>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Activity</th>
                                <th>Event</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Sarah Johnson</span>
                                    </div>
                                </td>
                                <td>Event Registration</td>
                                <td>Tech Conference 2024</td>
                                <td><span class="badge bg-success">Confirmed</span></td>
                                <td>2 minutes ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Mike Chen</span>
                                    </div>
                                </td>
                                <td>Event Submission</td>
                                <td>Music Festival</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>15 minutes ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Emma Wilson</span>
                                    </div>
                                </td>
                                <td>Feedback Submitted</td>
                                <td>Art Exhibition</td>
                                <td><span class="badge bg-info">Reviewed</span></td>
                                <td>1 hour ago</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1181519/pexels-photo-1181519.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>David Brown</span>
                                    </div>
                                </td>
                                <td>Event Approved</td>
                                <td>Business Summit</td>
                                <td><span class="badge bg-success">Approved</span></td>
                                <td>2 hours ago</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getPendingEventsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Pending Events</h1>
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button class="btn btn-sm btn-accent">
                        <i class="fas fa-plus me-1"></i> Add Event
                    </button>
                </div>
            </div>

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Organizer</th>
                                <th>Date</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Tech Innovators Summit</strong>
                                        <br><small class="text-muted">Technology conference featuring latest trends</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Sarah Johnson</span>
                                    </div>
                                </td>
                                <td>Mar 15, 2024</td>
                                <td><span class="badge bg-primary">Technology</span></td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success me-1" onclick="app.approveEvent('tech-summit')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger me-1" onclick="app.rejectEvent('tech-summit')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="app.viewEventDetails('tech-summit')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Local Music Festival</strong>
                                        <br><small class="text-muted">Community music event with local artists</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Mike Chen</span>
                                    </div>
                                </td>
                                <td>Apr 22, 2024</td>
                                <td><span class="badge bg-info">Music</span></td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success me-1" onclick="app.approveEvent('music-fest')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger me-1" onclick="app.rejectEvent('music-fest')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="app.viewEventDetails('music-fest')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Startup Networking Event</strong>
                                        <br><small class="text-muted">Connect with fellow entrepreneurs</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Emma Wilson</span>
                                    </div>
                                </td>
                                <td>May 10, 2024</td>
                                <td><span class="badge bg-success">Business</span></td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <button class="btn btn-sm btn-success me-1" onclick="app.approveEvent('startup-network')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger me-1" onclick="app.rejectEvent('startup-network')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="app.viewEventDetails('startup-network')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getApprovedEventsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Approved Events</h1>
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <button class="btn btn-sm btn-accent">
                        <i class="fas fa-plus me-1"></i> Add Event
                    </button>
                </div>
            </div>

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Organizer</th>
                                <th>Date</th>
                                <th>Participants</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Annual Developer Conference</strong>
                                        <br><small class="text-muted">3-day tech conference</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1181519/pexels-photo-1181519.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>David Brown</span>
                                    </div>
                                </td>
                                <td>Feb 28, 2024</td>
                                <td>
                                    <span class="badge bg-primary">1,250 / 1,500</span>
                                </td>
                                <td><span class="badge bg-success">Live</span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-chart-line"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getRejectedEventsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Rejected Events</h1>
                <button class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Organizer</th>
                                <th>Rejection Reason</th>
                                <th>Date Rejected</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Inappropriate Content Event</strong>
                                        <br><small class="text-muted">Event with questionable content</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Unknown User</span>
                                    </div>
                                </td>
                                <td><span class="text-danger">Violates content policy</span></td>
                                <td>Jan 15, 2024</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getParticipantsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Participants</h1>
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <button class="btn btn-sm btn-accent">
                        <i class="fas fa-plus me-1"></i> Add Participant
                    </button>
                </div>
            </div>

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Events Joined</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=40&h=40&fit=crop&crop=face" alt="" class="rounded-circle me-3" width="40" height="40">
                                        <div>
                                            <strong>Sarah Johnson</strong>
                                            <br><small class="text-muted">Member since Jan 2024</small>
                                        </div>
                                    </div>
                                </td>
                                <td>sarah.johnson@email.com</td>
                                <td><span class="badge bg-primary">12 events</span></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-eye me-2"></i>View Profile</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-ban me-2"></i>Suspend</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getOrganizersContent() {
        return this.getParticipantsContent().replace('Participants', 'Organizers').replace('Add Participant', 'Add Organizer');
    }

    getAdminsContent() {
        return this.getParticipantsContent().replace('Participants', 'Admins').replace('Add Participant', 'Add Admin');
    }

    getMediaContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Media Moderation</h1>
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button class="btn btn-sm btn-accent">
                        <i class="fas fa-upload me-1"></i> Upload Media
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="media-item">
                        <img src="https://images.pexels.com/photos/1190297/pexels-photo-1190297.jpeg?auto=compress&cs=tinysrgb&w=300&h=200&fit=crop" alt="Event Photo">
                        <div class="media-overlay">
                            <div class="w-100">
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <small class="text-white mt-2 d-block">Tech Conference 2024</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="media-item">
                        <img src="https://images.pexels.com/photos/1763075/pexels-photo-1763075.jpeg?auto=compress&cs=tinysrgb&w=300&h=200&fit=crop" alt="Event Photo">
                        <div class="media-overlay">
                            <div class="w-100">
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <small class="text-white mt-2 d-block">Music Festival</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="media-item">
                        <img src="https://images.pexels.com/photos/1105666/pexels-photo-1105666.jpeg?auto=compress&cs=tinysrgb&w=300&h=200&fit=crop" alt="Event Photo">
                        <div class="media-overlay">
                            <div class="w-100">
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <small class="text-white mt-2 d-block">Art Exhibition</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="media-item">
                        <img src="https://images.pexels.com/photos/1708936/pexels-photo-1708936.jpeg?auto=compress&cs=tinysrgb&w=300&h=200&fit=crop" alt="Event Photo">
                        <div class="media-overlay">
                            <div class="w-100">
                                <div class="d-flex justify-content-between">
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <small class="text-white mt-2 d-block">Business Summit</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getFeedbackContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Feedback & Reviews</h1>
                <button class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-download me-1"></i> Export
                </button>
            </div>

            <div class="card table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Event</th>
                                <th>Rating</th>
                                <th>Comment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=32&h=32&fit=crop&crop=face" alt="" class="rounded-circle me-2" width="32" height="32">
                                        <span>Emma Wilson</span>
                                    </div>
                                </td>
                                <td>Art Exhibition</td>
                                <td>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </td>
                                <td>
                                    <div style="max-width: 200px;">
                                        Amazing exhibition with incredible artwork. Highly recommended!
                                    </div>
                                </td>
                                <td>Jan 20, 2024</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-reply"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    getAnnouncementsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Announcements</h1>
                <button class="btn btn-sm btn-accent" data-bs-toggle="modal" data-bs-target="#announcementModal">
                    <i class="fas fa-plus me-1"></i> Create Announcement
                </button>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Announcements</h5>
                        </div>
                        <div class="card-body">
                            <div class="announcement-item p-3 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6>System Maintenance Schedule</h6>
                                        <p class="text-muted mb-2">The system will undergo maintenance on March 1st from 2:00 AM to 4:00 AM EST.</p>
                                        <small class="text-muted">
                                            <i class="fas fa-users me-1"></i> Sent to: All Users
                                            <span class="ms-3"><i class="fas fa-clock me-1"></i> 2 days ago</span>
                                        </small>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit</a></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card stats-card">
                        <div class="card-body">
                            <h6>Announcement Stats</h6>
                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Total Sent</span>
                                    <strong>2,847</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Open Rate</span>
                                    <strong>84.2%</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Click Rate</span>
                                    <strong>23.1%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Announcement Modal -->
            <div class="modal fade" id="announcementModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create Announcement</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" placeholder="Enter announcement title">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Target Audience</label>
                                    <select class="form-select">
                                        <option>All Users</option>
                                        <option>Participants</option>
                                        <option>Organizers</option>
                                        <option>Admins</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control" rows="4" placeholder="Enter your announcement message"></textarea>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="sendEmail">
                                        <label class="form-check-label" for="sendEmail">
                                            Send email notification
                                        </label>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-accent">Send Announcement</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getReportsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Reports & Analytics</h1>
                <div>
                    <button class="btn btn-sm btn-outline-success me-2">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </button>
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-file-pdf me-1"></i> Export PDF
                    </button>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-6">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">Event Performance</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="eventPerformanceChart" class="chart-container"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">User Engagement</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="userEngagementChart" class="chart-container"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">Top Performing Events</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Participants</th>
                                        <th>Revenue</th>
                                        <th>Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Annual Developer Conference</td>
                                        <td>1,250</td>
                                        <td>$125,000</td>
                                        <td>4.8/5.0</td>
                                    </tr>
                                    <tr>
                                        <td>Tech Innovation Summit</td>
                                        <td>850</td>
                                        <td>$85,000</td>
                                        <td>4.6/5.0</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card stats-card">
                        <div class="card-body">
                            <h6>Key Metrics</h6>
                            <div class="mt-3">
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Total Revenue</span>
                                    <strong class="text-success">$892,340</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span>Avg. Rating</span>
                                    <strong class="text-warning">4.7/5.0</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Completion Rate</span>
                                    <strong class="text-info">94.2%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    getSettingsContent() {
        return `
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Settings</h1>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card table-card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Profile Information</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" value="John">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" value="Admin">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" value="john.admin@eventsphere.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" value="+1 (555) 123-4567">
                                </div>
                                <button type="submit" class="btn btn-accent">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">Change Password</h5>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-accent">Change Password</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card table-card">
                        <div class="card-header">
                            <h5 class="mb-0">System Preferences</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                    <label class="form-check-label" for="emailNotifications">
                                        Email Notifications
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="smsNotifications">
                                    <label class="form-check-label" for="smsNotifications">
                                        SMS Notifications
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="darkMode">
                                    <label class="form-check-label" for="darkMode">
                                        Dark Mode
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Language</label>
                                <select class="form-select">
                                    <option>English</option>
                                    <option>Spanish</option>
                                    <option>French</option>
                                    <option>German</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    setActiveNavItem(activeLink) {
        // Remove active class from all nav links
        document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Add active class to clicked link
        activeLink.classList.add('active');
    }

    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('collapsed');
        this.sidebarCollapsed = !this.sidebarCollapsed;
    }

    handleResponsive() {
        const sidebar = document.getElementById('sidebar');
        const windowWidth = window.innerWidth;
        
        if (windowWidth <= 992) {
            sidebar.classList.remove('show');
            document.getElementById('sidebarToggle').addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
    }

    setupCharts() {
        this.setupUserGrowthChart();
        this.setupEventCategoriesChart();
        this.setupEventPerformanceChart();
        this.setupUserEngagementChart();
    }

    setupUserGrowthChart() {
        const ctx = document.getElementById('userGrowthChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'New Users',
                    data: [120, 190, 300, 500, 200, 300],
                    borderColor: '#f82249',
                    backgroundColor: 'rgba(248, 34, 73, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    setupEventCategoriesChart() {
        const ctx = document.getElementById('eventCategoriesChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Technology', 'Business', 'Music', 'Art', 'Sports'],
                datasets: [{
                    data: [35, 25, 20, 15, 5],
                    backgroundColor: [
                        '#f82249',
                        '#17a2b8',
                        '#28a745',
                        '#ffc107',
                        '#6c757d'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    setupEventPerformanceChart() {
        const ctx = document.getElementById('eventPerformanceChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                datasets: [{
                    label: 'Events',
                    data: [40, 65, 55, 80],
                    backgroundColor: '#f82249'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    setupUserEngagementChart() {
        const ctx = document.getElementById('userEngagementChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Engagement %',
                    data: [78, 82, 85, 88],
                    borderColor: '#17a2b8',
                    backgroundColor: 'rgba(23, 162, 184, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Event action methods
    approveEvent(eventId) {
        this.showConfirmModal('Approve this event?', () => {
            alert(`Event ${eventId} approved successfully!`);
            // In a real app, you would make an API call here
        });
    }

    rejectEvent(eventId) {
        this.showConfirmModal('Reject this event?', () => {
            alert(`Event ${eventId} rejected successfully!`);
            // In a real app, you would make an API call here
        });
    }

    viewEventDetails(eventId) {
        alert(`Viewing details for event: ${eventId}`);
        // In a real app, you would open a modal or navigate to a detail page
    }

    showConfirmModal(message, callback) {
        const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        document.getElementById('confirmMessage').textContent = message;
        
        const confirmButton = document.getElementById('confirmButton');
        confirmButton.onclick = () => {
            callback();
            modal.hide();
        };
        
        modal.show();
    }
}

// Initialize the app when the DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new EventSphereApp();
});