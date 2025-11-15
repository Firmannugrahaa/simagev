@props([
'name' => 'confirmation-modal',
])

<div id="confirmation-modal-{{ $name }}" class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50" style="display: none;">
    <!-- Backdrop -->
    <div class="fixed inset-0 transform transition-all" id="modal-backdrop-{{ $name }}">
        <div class="absolute inset-0 bg-gray-500 dark:bg-gray-900 opacity-75"></div>
    </div>

    <!-- Modal Box -->
    <div class="mb-6 bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-2xl sm:mx-auto" id="modal-content-{{ $name }}">
        <form class="p-6">
            <h2 id="modal-title-{{ $name }}" class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Konfirmasi Tindakan
            </h2>

            <p id="modal-message-{{ $name }}" class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </p>

            <!-- Reason input field (conditionally rendered) -->
            <div id="reason-container-{{ $name }}" class="mt-4" style="display: none;">
                <x-input-label for="reason_input_{{ $name }}" id="reason-label-{{ $name }}" />
                <x-text-input id="reason_input_{{ $name }}" type="text" class="mt-1 block w-full" placeholder="Masukkan alasan..." required />
                <p id="reason-error-{{ $name }}" class="mt-2 text-sm text-red-600" style="display: none;">Alasan harus diisi.</p>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="cancel-btn-{{ $name }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-500 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150">
                    Batal
                </button>

                <button type="button" id="confirm-btn-{{ $name }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-25 transition ease-in-out duration-150" style="background-color: #012A4A;">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables to store modal data
    let currentFormToSubmit = null;
    let needsReason = false;
    let reasonLabel = 'Alasan';
    let reasonPlaceholder = 'Masukkan alasan...';
    let livewireEventToDispatch = null; // New variable to store Livewire event

    // Get modal elements
    const modal = document.getElementById('confirmation-modal-{{ $name }}');
    const backdrop = document.getElementById('modal-backdrop-{{ $name }}');
    const cancelBtn = document.getElementById('cancel-btn-{{ $name }}');
    const confirmBtn = document.getElementById('confirm-btn-{{ $name }}');
    const reasonContainer = document.getElementById('reason-container-{{ $name }}');
    const reasonInput = document.getElementById('reason_input_{{ $name }}');
    const reasonLabelEl = document.getElementById('reason-label-{{ $name }}');
    const reasonError = document.getElementById('reason-error-{{ $name }}');
    
    // Function to open modal
    function openModal(formId, title, templateMessage, data = {}, reasonRequired = false, label = 'Alasan', placeholder = 'Masukkan alasan...', livewireEvent = null) {
        currentFormToSubmit = formId;
        needsReason = reasonRequired;
        livewireEventToDispatch = livewireEvent; // Store the Livewire event

        // Construct the final message from template and data
        let finalMessage = templateMessage;
        for (const key in data) {
            if (data.hasOwnProperty(key)) {
                finalMessage = finalMessage.replace(new RegExp(`{${key}}`, 'g'), data[key]);
            }
        }

        // Update modal content
        document.getElementById('modal-title-{{ $name }}').textContent = title;
        document.getElementById('modal-message-{{ $name }}').textContent = finalMessage;
        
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
        reasonInput.value = '';
        reasonError.style.display = 'none';
        currentFormToSubmit = null;
        livewireEventToDispatch = null; // Reset Livewire event
    }
    
    // Confirm action
    function confirmAction() {
        if (needsReason && reasonInput.value.trim() === '') {
            reasonError.style.display = 'block';
            return;
        }
        
        console.log('Attempting to confirm action.'); // DEBUG
        console.log('typeof Livewire:', typeof Livewire); // DEBUG
        console.log('livewireEventToDispatch:', livewireEventToDispatch); // DEBUG

        if (livewireEventToDispatch && typeof Livewire !== 'undefined') {
            console.log('Dispatching Livewire event:', livewireEventToDispatch); // DEBUG
            Livewire.dispatch(livewireEventToDispatch);
        } else if (currentFormToSubmit) {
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
    backdrop.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    confirmBtn.addEventListener('click', confirmAction);
    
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
                reasonError.style.display = 'none';
            }
        });
    }
    
    // Listen for custom event to open modal
    window.addEventListener('open-confirmation-data', function(event) {
        console.log('open-confirmation-data event received:', event.detail); // ADDED FOR DEBUGGING
        const detail = event.detail[0]; // FIX: Access the first element of the array
        openModal(
            detail.formId || null, // formId can be null if Livewire event is used
            detail.title || 'Konfirmasi Tindakan',
            detail.templateMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
            detail.data || {},
            detail.needsReason || false,
            detail.reasonLabel || 'Alasan',
            detail.reasonPlaceholder || 'Masukkan alasan...',
            detail.livewireEvent || null // Pass the Livewire event
        );
    });
});
</script>