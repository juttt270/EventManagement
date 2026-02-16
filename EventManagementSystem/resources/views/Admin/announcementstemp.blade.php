@extends('Layout.admin');

@section('content')

<div class="container-fluid siding" id="close_side">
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
</div>

@endsection
