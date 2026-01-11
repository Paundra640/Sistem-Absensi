<!-- Notification Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="attendanceToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fas fa-bell text-primary me-2"></i>
            <strong class="me-auto">Notifikasi Absensi</strong>
            <small class="text-muted" id="toastTime"></small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage">
            <!-- Message will be inserted here -->
        </div>
    </div>
</div>

<script>
// Function to show notification
function showNotification(message, type = 'success') {
    const toast = document.getElementById('attendanceToast');
    const toastMessage = document.getElementById('toastMessage');
    const toastTime = document.getElementById('toastTime');
    const toastHeader = toast.querySelector('.toast-header');
    
    // Set message and time
    toastMessage.textContent = message;
    toastTime.textContent = new Date().toLocaleTimeString('id-ID');
    
    // Set color based on type
    const icon = toastHeader.querySelector('i');
    icon.className = `fas fa-bell text-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'danger'} me-2`;
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

// Check for session messages
@if(session('success'))
    showNotification('{{ session('success') }}', 'success');
@endif

@if(session('warning'))
    showNotification('{{ session('warning') }}', 'warning');
@endif

@if(session('error'))
    showNotification('{{ session('error') }}', 'error');
@endif
</script>