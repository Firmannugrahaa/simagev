<div>
    @if($show)
    <div
        id="modal-container-{{ rand(1000, 9999) }}"
        class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 transform transition-all"
            onclick="Livewire.dispatch('closeModal')"
        >
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <div
            class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
            id="modal-content-{{ rand(1000, 9999) }}"
        >
            {{ $slot }}
        </div>
    </div>
    @endif

    <script>
        // Setup event listeners when component is mounted
        document.addEventListener('livewire:init', () => {
            const modalContainer = document.getElementById('modal-container-{{ rand(1000, 9999) }}');
            const modalContent = document.getElementById('modal-content-{{ rand(1000, 9999) }}');
            
            if (modalContainer) {
                // Handle click outside modal
                document.addEventListener('click', function(event) {
                    if (modalContainer.contains(event.target) && 
                        !modalContent.contains(event.target)) {
                        // Clicked on backdrop, close modal
                        @this.call('closeModal');
                    }
                });
                
                // Handle escape key
                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') {
                        @this.call('closeModal');
                    }
                });
            }
        });
    </script>
</div>