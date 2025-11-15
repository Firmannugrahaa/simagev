@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div id="modal-{{ $name }}"
     class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
     style="{{ $show ? 'display: block;' : 'display: none;' }}">
    <div id="modal-backdrop-{{ $name }}"
         class="fixed inset-0 transform transition-all"
         onclick="closeModal('{{ $name }}')">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div id="modal-content-{{ $name }}"
         class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
         style="opacity: {{ $show ? '1' : '0' }}; transform: {{ $show ? 'translateY(0) scale(1)' : 'translateY(-10px) scale(0.95)' }}; transition: opacity 0.3s ease, transform 0.3s ease;">
        {{ $slot }}
    </div>
</div>

<script>
function openModal(name) {
    const modal = document.getElementById('modal-' + name);
    const backdrop = document.getElementById('modal-backdrop-' + name);
    const content = document.getElementById('modal-content-' + name);
    
    if (modal && backdrop && content) {
        modal.style.display = 'block';
        setTimeout(() => {
            content.style.opacity = '1';
            content.style.transform = 'translateY(0) scale(1)';
        }, 10);
        
        // Add escape key listener
        document.addEventListener('keydown', handleEscapeKey);
    }
}

function closeModal(name) {
    const modal = document.getElementById('modal-' + name);
    const content = document.getElementById('modal-content-' + name);
    
    if (modal && content) {
        content.style.opacity = '0';
        content.style.transform = 'translateY(-10px) scale(0.95)';
        
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
        
        // Remove escape key listener
        document.removeEventListener('keydown', handleEscapeKey);
    }
}

function handleEscapeKey(event) {
    if (event.key === 'Escape') {
        // Close the most recently opened modal
        const modals = document.querySelectorAll('[id^="modal-"]');
        modals.forEach(modal => {
            if (modal.style.display === 'block') {
                const name = modal.id.replace('modal-', '');
                closeModal(name);
            }
        });
    }
}

// Listen for custom events
document.addEventListener('open-modal', function(event) {
    if (event.detail === '{{ $name }}') {
        openModal('{{ $name }}');
    }
});

document.addEventListener('close-modal', function(event) {
    if (event.detail === '{{ $name }}') {
        closeModal('{{ $name }}');
    }
});

// Simulate Alpine.js window event listeners
window.addEventListener('open-modal', function(event) {
    if (event.detail === '{{ $name }}') {
        openModal('{{ $name }}');
    }
});

window.addEventListener('close-modal', function(event) {
    if (event.detail === '{{ $name }}') {
        closeModal('{{ $name }}');
    }
});
</script>