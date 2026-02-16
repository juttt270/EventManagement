import { Chart } from "@/components/ui/chart"
// Admin Dashboard JavaScript
document.addEventListener("DOMContentLoaded", () => {
  // Initialize dashboard
  initializeDashboard()
  initializeChart()
  updateCurrentTime()

  // Update time every minute
  setInterval(updateCurrentTime, 60000)

  // Event Management Functions
  document.querySelectorAll(".approve-event").forEach((button) => {
    button.addEventListener("click", function () {
      const eventId = this.getAttribute("data-event-id")
      approveEvent(eventId)
    })
  })

  document.querySelectorAll(".reject-event").forEach((button) => {
    button.addEventListener("click", function () {
      const eventId = this.getAttribute("data-event-id")
      rejectEvent(eventId)
    })
  })

  document.querySelectorAll(".request-changes").forEach((button) => {
    button.addEventListener("click", function () {
      const eventId = this.getAttribute("data-event-id")
      requestChanges(eventId)
    })
  })

  document.querySelectorAll(".view-event-details").forEach((button) => {
    button.addEventListener("click", function () {
      const eventId = this.getAttribute("data-event-id")
      viewEventDetails(eventId)
    })
  })

  document.getElementById("refreshEventTable").addEventListener("click", refreshEventTable)

  document.getElementById("bulkApprove").addEventListener("click", bulkApprove)

  // User Management Functions
  document.querySelectorAll(".view-user-profile").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      viewUserProfile(userId)
    })
  })

  document.querySelectorAll(".change-user-role").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      changeUserRole(userId)
    })
  })

  document.querySelectorAll(".reset-password").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      resetPassword(userId)
    })
  })

  document.querySelectorAll(".suspend-user").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      suspendUser(userId)
    })
  })

  document.querySelectorAll(".unsuspend-user").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      unsuspendUser(userId)
    })
  })

  document.querySelectorAll(".delete-user").forEach((button) => {
    button.addEventListener("click", function () {
      const userId = this.getAttribute("data-user-id")
      deleteUser(userId)
    })
  })

  document.getElementById("refreshUserTable").addEventListener("click", refreshUserTable)

  document.getElementById("exportUsers").addEventListener("click", exportUsers)

  document.getElementById("addNewUser").addEventListener("click", addNewUser)

  // Initialize user management specific functions
  selectAllUsers()
  searchUsers()
  filterUsers()

  // Initialize reports charts
  setTimeout(() => {
    initializeReportsCharts()
  }, 500)
})

// Dashboard initialization
function initializeDashboard() {
  const sidebarToggle = document.getElementById("sidebarToggle")
  const sidebar = document.getElementById("sidebar")
  const mainContent = document.getElementById("mainContent")
  const menuLinks = document.querySelectorAll(".menu-link")

  // Sidebar toggle functionality
  sidebarToggle.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed")
    mainContent.classList.toggle("expanded")
  })

  // Menu navigation
  menuLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault()

      // Remove active class from all menu items
      document.querySelectorAll(".menu-item").forEach((item) => {
        item.classList.remove("active")
      })

      // Add active class to clicked item
      this.parentElement.classList.add("active")

      // Show corresponding page
      const targetPage = this.getAttribute("data-page")
      showPage(targetPage)
    })
  })

  // Handle responsive sidebar
  handleResponsiveSidebar()
  window.addEventListener("resize", handleResponsiveSidebar)
}

// Show specific page content
function showPage(pageId) {
  // Hide all pages
  document.querySelectorAll(".page-content").forEach((page) => {
    page.classList.add("d-none")
  })

  // Show target page
  const targetPage = document.getElementById(pageId + "-page")
  if (targetPage) {
    targetPage.classList.remove("d-none")
  }
}

// Handle responsive sidebar behavior
function handleResponsiveSidebar() {
  const sidebar = document.getElementById("sidebar")
  const mainContent = document.getElementById("mainContent")

  if (window.innerWidth <= 768) {
    sidebar.classList.add("collapsed")
    mainContent.classList.add("expanded")
  } else {
    sidebar.classList.remove("collapsed")
    mainContent.classList.remove("expanded")
  }
}

// Update current time display
function updateCurrentTime() {
  const timeElement = document.getElementById("currentTime")
  if (timeElement) {
    const now = new Date()
    const options = {
      year: "numeric",
      month: "short",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    }
    timeElement.textContent = now.toLocaleDateString("en-US", options)
  }
}

// Initialize Chart.js chart
function initializeChart() {
  const ctx = document.getElementById("participationChart")
  if (ctx) {
    new Chart(ctx, {
      type: "line",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
        datasets: [
          {
            label: "Event Participation",
            data: [65, 78, 90, 81, 95, 102],
            borderColor: "#ffffff",
            backgroundColor: "rgba(255, 255, 255, 0.1)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {
              color: "#ffffff",
            },
          },
        },
        scales: {
          x: {
            ticks: {
              color: "#b0b0b0",
            },
            grid: {
              color: "rgba(255, 255, 255, 0.1)",
            },
          },
          y: {
            ticks: {
              color: "#b0b0b0",
            },
            grid: {
              color: "rgba(255, 255, 255, 0.1)",
            },
          },
        },
      },
    })
  }
}

// Initialize additional charts for reports page
function initializeReportsCharts() {
  // Growth Chart
  const growthCtx = document.getElementById("growthChart")
  if (growthCtx) {
    new Chart(growthCtx, {
      type: "line",
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [
          {
            label: "New Users",
            data: [45, 52, 48, 61, 55, 67, 73, 69, 78, 82, 89, 95],
            borderColor: "#ffffff",
            backgroundColor: "rgba(255, 255, 255, 0.1)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
          },
          {
            label: "Active Users",
            data: [120, 135, 142, 158, 165, 178, 185, 192, 205, 218, 225, 240],
            borderColor: "#28a745",
            backgroundColor: "rgba(40, 167, 69, 0.1)",
            borderWidth: 2,
            fill: true,
            tension: 0.4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {
              color: "#ffffff",
            },
          },
        },
        scales: {
          x: {
            ticks: {
              color: "#b0b0b0",
            },
            grid: {
              color: "rgba(255, 255, 255, 0.1)",
            },
          },
          y: {
            ticks: {
              color: "#b0b0b0",
            },
            grid: {
              color: "rgba(255, 255, 255, 0.1)",
            },
          },
        },
      },
    })
  }

  // Feedback Chart (Doughnut)
  const feedbackCtx = document.getElementById("feedbackChart")
  if (feedbackCtx) {
    new Chart(feedbackCtx, {
      type: "doughnut",
      data: {
        labels: ["5 Stars", "4 Stars", "3 Stars", "2 Stars", "1 Star"],
        datasets: [
          {
            data: [65, 25, 7, 2, 1],
            backgroundColor: ["#28a745", "#17a2b8", "#ffc107", "#fd7e14", "#dc3545"],
            borderColor: "#1a1a1a",
            borderWidth: 2,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "bottom",
            labels: {
              color: "#ffffff",
              padding: 15,
            },
          },
        },
      },
    })
  }

  // Category Chart (Pie)
  const categoryCtx = document.getElementById("categoryChart")
  if (categoryCtx) {
    new Chart(categoryCtx, {
      type: "pie",
      data: {
        labels: ["Conferences", "Workshops", "Seminars", "Networking", "Training"],
        datasets: [
          {
            data: [35, 28, 18, 12, 7],
            backgroundColor: ["#17a2b8", "#28a745", "#ffc107", "#dc3545", "#6f42c1"],
            borderColor: "#1a1a1a",
            borderWidth: 2,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: "bottom",
            labels: {
              color: "#ffffff",
              padding: 15,
            },
          },
        },
      },
    })
  }
}

// Event Management Functions
function approveEvent(eventId) {
  if (confirm("Are you sure you want to approve this event?")) {
    // Simulate API call
    showNotification(`Event ${eventId} has been approved successfully!`, "success")
    updateEventStatus(eventId, "approved")
  }
}

function rejectEvent(eventId) {
  const reason = prompt("Please provide a reason for rejection (optional):")
  if (reason !== null) {
    // Simulate API call
    showNotification(`Event ${eventId} has been rejected.`, "danger")
    updateEventStatus(eventId, "rejected")
  }
}

function requestChanges(eventId) {
  const changes = prompt("Please specify the changes required:")
  if (changes && changes.trim()) {
    // Simulate API call
    showNotification(`Change request sent for event ${eventId}.`, "warning")
    updateEventStatus(eventId, "changes-requested")
  }
}

function viewEventDetails(eventId) {
  // Simulate opening event details modal
  showNotification(`Opening details for event ${eventId}...`, "info")
  // In a real application, this would open a modal or navigate to a details page
}

function updateEventStatus(eventId, newStatus) {
  // Find the row and update the status badge
  const row = document.querySelector(`input[data-event-id="${eventId}"]`).closest("tr")
  const statusCell = row.cells[5] // Status column

  let badgeClass = "bg-secondary"
  let statusText = newStatus

  switch (newStatus) {
    case "approved":
      badgeClass = "bg-success"
      statusText = "Approved"
      break
    case "rejected":
      badgeClass = "bg-danger"
      statusText = "Rejected"
      break
    case "changes-requested":
      badgeClass = "bg-warning"
      statusText = "Changes Requested"
      break
  }

  statusCell.innerHTML = `<span class="badge ${badgeClass}">${statusText}</span>`
}

function refreshEventTable() {
  showNotification("Refreshing event table...", "info")
  // Simulate table refresh
  setTimeout(() => {
    showNotification("Event table refreshed successfully!", "success")
  }, 1000)
}

function bulkApprove() {
  const checkedEvents = document.querySelectorAll(".event-checkbox:checked")
  if (checkedEvents.length === 0) {
    showNotification("Please select events to approve.", "warning")
    return
  }

  if (confirm(`Are you sure you want to approve ${checkedEvents.length} selected events?`)) {
    checkedEvents.forEach((checkbox) => {
      const eventId = checkbox.getAttribute("data-event-id")
      updateEventStatus(eventId, "approved")
    })
    showNotification(`${checkedEvents.length} events approved successfully!`, "success")

    // Uncheck all checkboxes
    checkedEvents.forEach((checkbox) => (checkbox.checked = false))
    document.getElementById("selectAll").checked = false
  }
}

// User Management Functions
function viewUserProfile(userId) {
  showNotification(`Opening profile for user ${userId}...`, "info")
  // In a real application, this would open a modal or navigate to a profile page
}

function changeUserRole(userId) {
  const newRole = prompt("Select new role:\n1. Student\n2. Organizer\n3. Admin\n\nEnter number (1-3):")

  if (newRole && ["1", "2", "3"].includes(newRole)) {
    const roles = { 1: "Student", 2: "Organizer", 3: "Admin" }
    const roleName = roles[newRole]

    if (confirm(`Are you sure you want to change user ${userId}'s role to ${roleName}?`)) {
      showNotification(`User ${userId}'s role changed to ${roleName}`, "success")
      updateUserRole(userId, roleName)
    }
  }
}

function resetPassword(userId) {
  if (
    confirm(
      `Are you sure you want to reset password for user ${userId}? A new temporary password will be sent to their email.`,
    )
  ) {
    showNotification(`Password reset email sent to user ${userId}`, "success")
    // In a real application, this would trigger a password reset email
  }
}

function suspendUser(userId) {
  const reason = prompt("Please provide a reason for suspension:")
  if (reason && reason.trim()) {
    if (confirm(`Are you sure you want to suspend user ${userId}?`)) {
      showNotification(`User ${userId} has been suspended`, "warning")
      updateUserStatus(userId, "suspended")
    }
  }
}

function unsuspendUser(userId) {
  if (confirm(`Are you sure you want to unsuspend user ${userId}?`)) {
    showNotification(`User ${userId} has been unsuspended`, "success")
    updateUserStatus(userId, "active")
  }
}

function deleteUser(userId) {
  const confirmation = prompt("Type 'DELETE' to confirm permanent deletion of this user:")
  if (confirmation === "DELETE") {
    if (confirm(`This action cannot be undone. Are you absolutely sure you want to delete user ${userId}?`)) {
      showNotification(`User ${userId} has been permanently deleted`, "danger")
      // Remove the row from the table
      const row = document.querySelector(`input[data-user-id="${userId}"]`).closest("tr")
      row.remove()
    }
  }
}

function updateUserRole(userId, newRole) {
  // Find the row and update the role badge
  const row = document.querySelector(`input[data-user-id="${userId}"]`).closest("tr")
  const roleCell = row.cells[3] // Role column

  let badgeClass = "bg-primary"
  switch (newRole.toLowerCase()) {
    case "student":
      badgeClass = "bg-primary"
      break
    case "organizer":
      badgeClass = "bg-warning"
      break
    case "admin":
      badgeClass = "bg-danger"
      break
  }

  roleCell.innerHTML = `<span class="badge ${badgeClass}">${newRole}</span>`
}

function updateUserStatus(userId, newStatus) {
  // Find the row and update the status badge
  const row = document.querySelector(`input[data-user-id="${userId}"]`).closest("tr")
  const statusCell = row.cells[5] // Status column
  const avatarCell = row.querySelector(".user-avatar")

  let badgeClass = "bg-secondary"
  let statusText = newStatus

  switch (newStatus) {
    case "active":
      badgeClass = "bg-success"
      statusText = "Active"
      avatarCell.classList.remove("suspended")
      avatarCell.innerHTML = '<i class="fas fa-user"></i>'
      break
    case "suspended":
      badgeClass = "bg-danger"
      statusText = "Suspended"
      avatarCell.classList.add("suspended")
      avatarCell.innerHTML = '<i class="fas fa-user-slash"></i>'
      break
    case "inactive":
      badgeClass = "bg-secondary"
      statusText = "Inactive"
      break
  }

  statusCell.innerHTML = `<span class="badge ${badgeClass}">${statusText}</span>`
}

function refreshUserTable() {
  showNotification("Refreshing user table...", "info")
  // Simulate table refresh
  setTimeout(() => {
    showNotification("User table refreshed successfully!", "success")
  }, 1000)
}

function exportUsers() {
  showNotification("Exporting user data...", "info")
  // Simulate export functionality
  setTimeout(() => {
    showNotification("User data exported successfully!", "success")
  }, 1500)
}

function addNewUser() {
  showNotification("Opening new user form...", "info")
  // In a real application, this would open a modal or navigate to a form page
}

// Select All Users functionality
function selectAllUsers() {
  const selectAllCheckbox = document.getElementById("selectAllUsers")
  if (selectAllCheckbox) {
    selectAllCheckbox.addEventListener("change", function () {
      const userCheckboxes = document.querySelectorAll(".user-checkbox")
      userCheckboxes.forEach((checkbox) => {
        checkbox.checked = this.checked
      })
    })
  }
}

// User Search functionality
function searchUsers() {
  const searchInput = document.getElementById("userSearch")
  if (searchInput) {
    searchInput.addEventListener("input", function () {
      const searchTerm = this.value.toLowerCase()
      // In a real application, this would filter the table or make an API call
      showNotification(`Searching for: ${searchTerm}`, "info")
    })
  }
}

// Filter functionality for users
function filterUsers() {
  const roleFilter = document.getElementById("roleFilter")
  const statusFilter = document.getElementById("statusFilter")

  if (roleFilter) {
    roleFilter.addEventListener("change", function () {
      const selectedRole = this.value
      showNotification(`Filtering users by role: ${selectedRole}`, "info")
    })
  }

  if (statusFilter) {
    statusFilter.addEventListener("change", function () {
      const selectedStatus = this.value
      showNotification(`Filtering users by status: ${selectedStatus}`, "info")
    })
  }
}

// Reports Management Functions
function downloadReport(reportType, format) {
  showNotification(`Generating ${reportType} report in ${format.toUpperCase()} format...`, "info")

  // Simulate report generation
  setTimeout(() => {
    showNotification(`${reportType} report downloaded successfully!`, "success")
    // In a real application, this would trigger the actual download
  }, 2000)
}

function redownloadReport(reportId) {
  showNotification(`Re-downloading report ${reportId}...`, "info")

  // Simulate re-download
  setTimeout(() => {
    showNotification(`Report ${reportId} downloaded successfully!`, "success")
  }, 1000)
}

function refreshReports() {
  showNotification("Refreshing reports data...", "info")

  // Simulate data refresh
  setTimeout(() => {
    showNotification("Reports data refreshed successfully!", "success")
    // In a real application, this would update all charts and statistics
  }, 1500)
}

function switchChart(chartType, period) {
  // Remove active class from all buttons in the same group
  const buttons = document.querySelectorAll(".chart-controls .btn")
  buttons.forEach((btn) => btn.classList.remove("active"))

  // Add active class to clicked button
  event.target.classList.add("active")

  showNotification(`Switching ${chartType} chart to ${period} view...`, "info")

  // In a real application, this would update the chart data
  setTimeout(() => {
    showNotification(`Chart updated to ${period} view`, "success")
  }, 800)
}

// Enhanced filter functionality for reports
function filterReportsByDateRange() {
  const dateRange = document.getElementById("dateRangeFilter").value
  showNotification(`Filtering reports by: ${dateRange}`, "info")

  // In a real application, this would update all charts and statistics
  setTimeout(() => {
    showNotification("Reports filtered successfully!", "success")
  }, 1000)
}

// Utility functions for future pages
function showNotification(message, type = "info") {
  // Create notification element
  const notification = document.createElement("div")
  notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`
  notification.style.cssText = "top: 80px; right: 20px; z-index: 9999; min-width: 300px;"
  notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `

  document.body.appendChild(notification)

  // Auto remove after 5 seconds
  setTimeout(() => {
    if (notification.parentNode) {
      notification.remove()
    }
  }, 5000)
}

// Mock data functions for demonstration
function generateMockData() {
  return {
    users: [
      { id: 1, name: "John Doe", role: "Student", status: "Active", lastLogin: "2024-01-15" },
      { id: 2, name: "Jane Smith", role: "Organizer", status: "Active", lastLogin: "2024-01-14" },
      { id: 3, name: "Mike Johnson", role: "Admin", status: "Active", lastLogin: "2024-01-15" },
    ],
    events: [
      { id: 1, title: "Tech Conference 2024", organizer: "John Doe", date: "2024-02-15", status: "Pending" },
      { id: 2, title: "Workshop: AI Basics", organizer: "Jane Smith", date: "2024-02-20", status: "Approved" },
      { id: 3, title: "Networking Event", organizer: "Mike Johnson", date: "2024-02-25", status: "Rejected" },
    ],
  }
}
