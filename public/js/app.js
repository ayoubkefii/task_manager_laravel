// ===== TASK MANAGER PRO - JAVASCRIPT =====

// Global variables
let currentUser = null;
let notifications = [];

// Initialize the application
document.addEventListener("DOMContentLoaded", function () {
    initializeApp();
    setupEventListeners();
    setupAnimations();
});

// Initialize application
function initializeApp() {
    console.log("Task Manager Pro initialized");

    // Check if user is authenticated
    const userElement = document.querySelector("[data-user]");
    if (userElement) {
        currentUser = JSON.parse(userElement.dataset.user);
    }

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="popover"]')
    );
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

// Setup event listeners
function setupEventListeners() {
    // Task status change
    document.querySelectorAll(".task-status-select").forEach((select) => {
        select.addEventListener("change", function () {
            updateTaskStatus(this.dataset.taskId, this.value);
        });
    });

    // Task search
    const searchInput = document.querySelector("#task-search");
    if (searchInput) {
        searchInput.addEventListener(
            "input",
            debounce(function () {
                filterTasks(this.value);
            }, 300)
        );
    }

    // Bulk actions
    const bulkCheckboxes = document.querySelectorAll(".bulk-checkbox");
    bulkCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", updateBulkActions);
    });

    // Form validation
    document.querySelectorAll(".needs-validation").forEach((form) => {
        form.addEventListener("submit", function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add("was-validated");
        });
    });

    // Modal events
    document.querySelectorAll(".modal").forEach((modal) => {
        modal.addEventListener("show.bs.modal", function () {
            const modalElement = this;
            const form = modalElement.querySelector("form");
            if (form) {
                form.reset();
                form.classList.remove("was-validated");
            }
        });
    });
}

// Setup animations
function setupAnimations() {
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px",
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("animate-in");
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll(".animate-on-scroll").forEach((el) => {
        observer.observe(el);
    });

    // Add smooth scrolling to anchor links
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute("href"));
            if (target) {
                target.scrollIntoView({
                    behavior: "smooth",
                    block: "start",
                });
            }
        });
    });
}

// Task management functions
function updateTaskStatus(taskId, status) {
    const token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    fetch(`/api/tasks/${taskId}`, {
        method: "PATCH",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token,
            Accept: "application/json",
        },
        body: JSON.stringify({ status: status }),
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                showNotification(
                    "Task status updated successfully!",
                    "success"
                );
                updateTaskRow(taskId, status);
            } else {
                showNotification("Failed to update task status", "error");
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            showNotification(
                "An error occurred while updating the task",
                "error"
            );
        });
}

function updateTaskRow(taskId, status) {
    const taskRow = document.querySelector(`[data-task-id="${taskId}"]`);
    if (taskRow) {
        // Update status badge
        const statusBadge = taskRow.querySelector(".status-badge");
        if (statusBadge) {
            statusBadge.className = `badge badge-${status}`;
            statusBadge.textContent =
                status.charAt(0).toUpperCase() + status.slice(1);
        }

        // Update row class
        taskRow.className = `task-card ${status}`;

        // Add success animation
        taskRow.classList.add("status-updated");
        setTimeout(() => {
            taskRow.classList.remove("status-updated");
        }, 2000);
    }
}

function filterTasks(searchTerm) {
    const taskRows = document.querySelectorAll(".task-row");
    const searchTermLower = searchTerm.toLowerCase();

    taskRows.forEach((row) => {
        const title = row
            .querySelector(".task-title")
            .textContent.toLowerCase();
        const description = row
            .querySelector(".task-description")
            .textContent.toLowerCase();
        const assignedTo = row
            .querySelector(".task-assigned")
            .textContent.toLowerCase();

        if (
            title.includes(searchTermLower) ||
            description.includes(searchTermLower) ||
            assignedTo.includes(searchTermLower)
        ) {
            row.style.display = "";
            row.classList.add("fade-in");
        } else {
            row.style.display = "none";
        }
    });
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll(".bulk-checkbox:checked");
    const bulkActionsContainer = document.querySelector(".bulk-actions");

    if (checkedBoxes.length > 0) {
        bulkActionsContainer.style.display = "block";
        bulkActionsContainer.querySelector(".selected-count").textContent =
            checkedBoxes.length;
    } else {
        bulkActionsContainer.style.display = "none";
    }
}

function bulkUpdateStatus(status) {
    const checkedBoxes = document.querySelectorAll(".bulk-checkbox:checked");
    const taskIds = Array.from(checkedBoxes).map((cb) => cb.dataset.taskId);

    if (taskIds.length === 0) {
        showNotification("Please select tasks to update", "warning");
        return;
    }

    const token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    fetch("/api/tasks/bulk-update-status", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": token,
            Accept: "application/json",
        },
        body: JSON.stringify({
            task_ids: taskIds,
            status: status,
        }),
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                showNotification(
                    `Successfully updated ${data.data.updated_count} tasks!`,
                    "success"
                );
                // Update UI
                taskIds.forEach((taskId) => {
                    updateTaskRow(taskId, status);
                    document.querySelector(
                        `[data-task-id="${taskId}"] .bulk-checkbox`
                    ).checked = false;
                });
                updateBulkActions();
            } else {
                showNotification("Failed to update tasks", "error");
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            showNotification("An error occurred while updating tasks", "error");
        });
}

// Notification system
function showNotification(message, type = "info", duration = 5000) {
    const notification = createNotificationElement(message, type);
    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.add("show");
    }, 100);

    // Auto remove
    setTimeout(() => {
        notification.classList.remove("show");
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, duration);

    // Store notification
    notifications.push(notification);
}

function createNotificationElement(message, type) {
    const notification = document.createElement("div");
    notification.className = `notification notification-${type}`;

    const icon = getNotificationIcon(type);

    notification.innerHTML = `
        <div class="notification-content">
            <i class="bi ${icon} me-2"></i>
            <span>${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    `;

    return notification;
}

function getNotificationIcon(type) {
    const icons = {
        success: "bi-check-circle-fill",
        error: "bi-exclamation-triangle-fill",
        warning: "bi-exclamation-triangle-fill",
        info: "bi-info-circle-fill",
    };
    return icons[type] || icons.info;
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffTime = Math.abs(now - date);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

    if (diffDays === 0) {
        return "Today";
    } else if (diffDays === 1) {
        return "Yesterday";
    } else if (diffDays < 7) {
        return `${diffDays} days ago`;
    } else {
        return date.toLocaleDateString();
    }
}

function formatDateTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString();
}

function copyToClipboard(text) {
    navigator.clipboard
        .writeText(text)
        .then(() => {
            showNotification("Copied to clipboard!", "success");
        })
        .catch(() => {
            showNotification("Failed to copy to clipboard", "error");
        });
}

// Export functions for global use
window.TaskManager = {
    updateTaskStatus,
    filterTasks,
    bulkUpdateStatus,
    showNotification,
    formatDate,
    formatDateTime,
    copyToClipboard,
};
