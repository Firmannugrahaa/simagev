// File: resources/js/app-optimized.js
// Kumpulan fungsi-fungsi interaktif yang terorganisir dengan baik

class AppUI {
    constructor() {
        this.init();
    }

    init() {
        this.setupFormConfirmations();
        this.setupSidebar();
        this.setupDropdowns();
        this.setupPasswordToggle();
        this.setupModals();
        this.setupDynamicEventSystem();
    }

    // Setup form confirmation
    setupFormConfirmations() {
        document.addEventListener('submit', (e) => {
            if (e.target.classList.contains('needs-confirmation')) {
                e.preventDefault();

                const formId = e.target.id;
                if (!formId) {
                    console.error('Form requiring confirmation must have an ID attribute.');
                    return;
                }

                const confirmationTitle = e.target.dataset.confirmationTitle || 'Konfirmasi Tindakan';
                const confirmationMessage = e.target.dataset.confirmationMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';

                window.dispatchEvent(new CustomEvent('open-confirmation-data', {
                    detail: {
                        formId: formId,
                        title: confirmationTitle,
                        message: confirmationMessage
                    }
                }));
            }
        });
    }

    // Setup sidebar toggle
    setupSidebar() {
        const menuToggle = document.getElementById('menu-toggle');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => this.toggleSidebar());
        }

        // Initialize sidebar state
        this.initializeSidebar();
        
        // Handle window resize
        window.addEventListener('resize', () => this.initializeSidebar());
    }

    toggleSidebar() {
        const sidebar = document.getElementById('sidebar-nav');
        const menuIconOpen = document.getElementById('menu-icon-open');
        const menuIconClose = document.getElementById('menu-icon-close');

        if (!sidebar) return;

        const isMobile = window.innerWidth < 1024;

        if (isMobile) {
            // Toggle mobile sidebar
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                
                // Tampilkan backdrop
                const backdrop = document.getElementById('sidebar-backdrop');
                if (backdrop) backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                
                // Sembunyikan backdrop
                const backdrop = document.getElementById('sidebar-backdrop');
                if (backdrop) backdrop.classList.add('hidden');
            }
        } else {
            // Toggle desktop sidebar width
            const wasExpanded = sidebar.classList.contains('w-64');
            if (wasExpanded) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');

                // Sembunyikan teks
                const sidebarTexts = document.querySelectorAll('.sidebar-text');
                sidebarTexts.forEach(text => text.style.display = 'none');

                // Tampilkan ikon close, sembunyikan ikon open
                if (menuIconOpen) menuIconOpen.style.display = 'none';
                if (menuIconClose) menuIconClose.style.display = 'block';

                // Dispatch event bahwa sidebar dipersempit
                document.body.dispatchEvent(new CustomEvent('sidebar-toggled', {
                    detail: { expanded: false }
                }));
            } else {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');

                // Tampilkan teks
                const sidebarTexts = document.querySelectorAll('.sidebar-text');
                sidebarTexts.forEach(text => text.style.display = 'inline');

                // Tampilkan ikon open, sembunyikan ikon close
                if (menuIconOpen) menuIconOpen.style.display = 'block';
                if (menuIconClose) menuIconClose.style.display = 'none';

                // Dispatch event bahwa sidebar diperluas
                document.body.dispatchEvent(new CustomEvent('sidebar-toggled', {
                    detail: { expanded: true }
                }));
            }
        }
    }

    initializeSidebar() {
        const sidebar = document.getElementById('sidebar-nav');
        if (!sidebar) return;

        const isMobile = window.innerWidth < 1024;

        if (isMobile) {
            // Mobile - sidebar should be hidden initially
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
        } else {
            // Desktop - sidebar should be expanded
            sidebar.classList.remove('w-20');
            sidebar.classList.add('w-64');
        }
    }

    // Setup dropdowns
    setupDropdowns() {
        // Menangani klik di luar dropdown
        document.addEventListener('click', (e) => {
            const dropdowns = document.querySelectorAll('.relative[id^="team-vendor-dropdown"]');
            dropdowns.forEach(dropdown => {
                const content = dropdown.querySelector('[id^="team-vendor-dropdown-content"]');
                if (content && content.style.display !== 'none' && !dropdown.contains(e.target)) {
                    content.style.opacity = '0';
                    content.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        content.style.display = 'none';
                    }, 300);
                    
                    const icon = document.getElementById('team-vendor-dropdown-icon');
                    if (icon) icon.classList.remove('rotate-180');
                }
            });
        });
    }

    // Setup password toggle
    setupPasswordToggle() {
        const toggleButton = document.getElementById('toggle-password');
        if (toggleButton) {
            toggleButton.addEventListener('click', () => {
                const passwordInput = document.getElementById('password');
                const eyeIcon = document.getElementById('eye-icon');
                const eyeSlashIcon = document.getElementById('eye-slash-icon');

                if (!passwordInput || !eyeIcon || !eyeSlashIcon) return;

                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle visibility of icons
                if (type === 'text') {
                    eyeIcon.style.display = 'none';
                    eyeSlashIcon.style.display = 'block';
                } else {
                    eyeIcon.style.display = 'block';
                    eyeSlashIcon.style.display = 'none';
                }
            });
        }
    }
    
    // Setup modals
    setupModals() {
        // Variables to store modal data
        let currentFormToSubmit = null;
        let needsReason = false;
        let reasonLabel = 'Alasan';
        let reasonPlaceholder = 'Masukkan alasan...';

        // Get modal elements
        const modal = document.getElementById('confirmation-modal-confirmation-modal');
        if (modal) {
            const backdrop = document.getElementById('modal-backdrop-confirmation-modal');
            const cancelBtn = document.getElementById('cancel-btn-confirmation-modal');
            const confirmBtn = document.getElementById('confirm-btn-confirmation-modal');
            const reasonContainer = document.getElementById('reason-container-confirmation-modal');
            const reasonInput = document.getElementById('reason_input_confirmation-modal');
            const reasonLabelEl = document.getElementById('reason-label-confirmation-modal');
            const reasonError = document.getElementById('reason-error-confirmation-modal');

            // Function to open modal
            function openModal(formId, title, message, reasonRequired = false, label = 'Alasan', placeholder = 'Masukkan alasan...') {
                currentFormToSubmit = formId;
                needsReason = reasonRequired;

                // Update modal content
                document.getElementById('modal-title-confirmation-modal').textContent = title;
                document.getElementById('modal-message-confirmation-modal').textContent = message;

                // Update reason field if needed
                if (reasonRequired) {
                    reasonLabelEl.textContent = label;
                    reasonInput.placeholder = placeholder;
                    reasonContainer.style.display = 'block';
                    reasonInput.value = '';
                    reasonError.style.display = 'none';
                } else {
                    reasonContainer.style.display = 'none';
                }

                // Show modal
                modal.style.display = 'block';
                setTimeout(() => {
                    modal.classList.add('opacity-100');
                }, 10);
            }

            // Function to close modal
            function closeModal() {
                modal.style.display = 'none';
                if (reasonInput) {
                    reasonInput.value = '';
                }
                if (reasonError) {
                    reasonError.style.display = 'none';
                }
                currentFormToSubmit = null;
            }

            // Confirm action
            function confirmAction() {
                if (needsReason && reasonInput && reasonInput.value.trim() === '') {
                    if (reasonError) reasonError.style.display = 'block';
                    return;
                }

                if (currentFormToSubmit) {
                    const form = document.getElementById(currentFormToSubmit);
                    if (form) {
                        // Add hidden input for reason if needed
                        if (needsReason) {
                            let reasonInputHidden = form.querySelector('input[name="invalidation_reason"]');
                            if (!reasonInputHidden) {
                                reasonInputHidden = document.createElement('input');
                                reasonInputHidden.type = 'hidden';
                                reasonInputHidden.name = 'invalidation_reason';
                                reasonInputHidden.value = reasonInput.value;
                                form.appendChild(reasonInputHidden);
                            } else {
                                reasonInputHidden.value = reasonInput.value;
                            }
                        }

                        // Temporarily remove the class to bypass app.js listener
                        form.classList.remove('needs-confirmation');

                        form.submit();
                    } else {
                        console.error('Form tidak ditemukan:', currentFormToSubmit);
                    }
                }

                closeModal();
            }

            // Event listeners
            if (backdrop) {
                backdrop.addEventListener('click', closeModal);
            }
            if (cancelBtn) {
                cancelBtn.addEventListener('click', closeModal);
            }
            if (confirmBtn) {
                confirmBtn.addEventListener('click', confirmAction);
            }

            // Handle escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && modal.style.display !== 'none') {
                    closeModal();
                }
            });

            // Validate reason input as user types
            if (reasonInput) {
                reasonInput.addEventListener('input', function() {
                    if (reasonInput.value.trim() !== '') {
                        if (reasonError) reasonError.style.display = 'none';
                    }
                });
            }

            // Listen for confirmation data event
            window.addEventListener('open-confirmation-data', function(event) {
                const detail = event.detail;
                openModal(
                    detail.formId,
                    detail.title || 'Konfirmasi Tindakan',
                    detail.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
                    detail.needsReason || false,
                    detail.reasonLabel || 'Alasan',
                    detail.reasonPlaceholder || 'Masukkan alasan...'
                );
            });
        }
    }

    // Setup dynamic event system to catch all show-alert-* events
    setupDynamicEventSystem() {
        // Create a global event dispatcher that maps event patterns to handlers
        const self = this;

        // Define the pattern handlers
        this.patternHandlers = {
            'show-alert-edit-user': (id) => self.handleAlertEventWithDetails('edit', 'user', id),
            'show-alert-delete-user': (id) => self.handleAlertEventWithDetails('delete', 'user', id),
            'show-alert-edit-guest': (id) => self.handleAlertEventWithDetails('edit', 'guest', id),
            'show-alert-delete-guest': (id) => self.handleAlertEventWithDetails('delete', 'guest', id),
            'show-alert-edit-role': (id) => self.handleAlertEventWithDetails('edit', 'role', id),
            'show-alert-delete-role': (id) => self.handleAlertEventWithDetails('delete', 'role', id),
            'show-alert-detach-vendor': (id) => self.handleAlertEventWithDetails('detach', 'vendor', id),
        };

        // Set up individual listeners for each pattern, but get ID from event detail
        Object.keys(this.patternHandlers).forEach(pattern => {
            document.addEventListener(pattern, (event) => {
                // Get ID from event detail (passed by our event proxy)
                const id = event.detail?.id || null;
                this.patternHandlers[pattern](id);
            });
        });

        // Add standard event listeners as well
        document.addEventListener('show-alert-edit', () => this.handleAlertEventWithDetails('edit', 'data'));
        document.addEventListener('show-alert-delete', () => this.handleAlertEventWithDetails('delete', 'item'));
        document.addEventListener('show-alert-add', () => this.handleAlertEventWithDetails('add', 'item'));
    }

    // Helper function to handle alert events with specific details
    handleAlertEventWithDetails(action, entity, entityId = null) {
        let title = '';
        let message = '';

        // Determine title and message based on action and entity
        if (action === 'edit') {
            title = `Edit ${entity.charAt(0).toUpperCase() + entity.slice(1)}`;
            message = `Apakah Anda yakin ingin mengedit ${entity} ${entityId ? '(ID: ' + entityId + ')' : ''}?`;
        } else if (action === 'delete') {
            title = `Konfirmasi Hapus ${entity.charAt(0).toUpperCase() + entity.slice(1)}`;
            message = `Apakah Anda yakin ingin menghapus ${entity} ${entityId ? '(ID: ' + entityId + ')' : ''}?`;
        } else if (action === 'add') {
            title = `Konfirmasi Tambah ${entity.charAt(0).toUpperCase() + entity.slice(1)}`;
            message = `Apakah Anda yakin ingin menambahkan ${entity} ${entityId ? '(ID: ' + entityId + ')' : ''}?`;
        } else if (action === 'detach') {
            title = `Konfirmasi Lepas ${entity.charAt(0).toUpperCase() + entity.slice(1)}`;
            message = `Apakah Anda yakin ingin melepaskan ${entity} ${entityId ? '(ID: ' + entityId + ')' : ''}?`;
        } else {
            title = 'Konfirmasi Tindakan';
            message = `Apakah Anda yakin ingin melakukan tindakan ini pada ${entity} ${entityId ? '(ID: ' + entityId + ')' : ''}?`;
        }

        // Try to open the main confirmation modal
        const modal = document.getElementById('confirmation-modal-confirmation-modal');
        if (modal) {
            document.getElementById('modal-title-confirmation-modal').textContent = title;
            document.getElementById('modal-message-confirmation-modal').textContent = message;

            // Hide reason container for edit actions (usually not needed)
            const reasonContainer = document.getElementById('reason-container-confirmation-modal');
            if (reasonContainer) {
                reasonContainer.style.display = 'none';
            }

            modal.style.display = 'block';
            setTimeout(() => {
                modal.classList.add('opacity-100');
            }, 10);
        } else {
            // If no modal found, show a basic alert
            alert(`${title}: ${message}`);
        }
    }
}

// Inisialisasi aplikasi setelah DOM siap
document.addEventListener('DOMContentLoaded', () => {
    new AppUI();
});