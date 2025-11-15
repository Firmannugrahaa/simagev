<div id="toast-container" 
     class="fixed inset-0 flex items-end px-4 py-6 pointer-events-none sm:pt-24 sm:items-start sm:justify-end z-50"
     style="display: {{ $show ? 'block' : 'none' }};">
    <div id="toast-content" class="max-w-sm w-full bg-surface-light shadow-lg rounded-lg pointer-events-auto border border-gray-200">
        <div id="toast-body" class="rounded-lg shadow-xs overflow-hidden 
            @if($type === 'danger') bg-red-500 text-white 
            @elseif($type === 'warning') bg-yellow-500 text-white 
            @elseif($type === 'success') bg-accent-green text-white
            @else bg-primary text-white @endif">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        @if($type === 'danger')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @elseif($type === 'warning')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        @elseif($type === 'success')
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @endif
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p id="toast-message" class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button id="close-toast-btn" 
                                type="button"
                                class="inline-flex text-white hover:text-gray-300 focus:outline-none"
                                onclick="Livewire.dispatch('hideToast')">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    // Ketika komponen ditampilkan
    Livewire.on('toast-shown', (data) => {
        const container = document.getElementById('toast-container');
        if (container) {
            container.style.display = 'block';
            
            // Set timeout untuk menyembunyikan toast
            setTimeout(() => {
                container.style.display = 'none';
                // Juga update state di Livewire
                @this.set('show', false);
            }, data.timeout || 5000);
        }
    });
    
    // Event untuk menyembunyikan toast
    Livewire.on('hideToast', () => {
        const container = document.getElementById('toast-container');
        if (container) {
            container.style.display = 'none';
            @this.set('show', false);
        }
    });
});

// Jika toast ditampilkan langsung dari server
document.addEventListener('DOMContentLoaded', () => {
    if ({{ $show ? 'true' : 'false' }}) {
        setTimeout(() => {
            Livewire.dispatch('toast-shown', { timeout: {{ $timeout }} });
        }, 100);
    }
});
</script>