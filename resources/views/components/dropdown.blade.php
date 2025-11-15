@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};
@endphp

<div class="relative" id="dropdown-{{ rand(1000, 9999) }}">
    <div onclick="toggleDropdown(this)">
        {{ $trigger }}
    </div>

    <div id="dropdown-content-{{ rand(1000, 9999) }}"
         class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
         style="display: none; opacity: 0; transform: scale(0.95); transition: opacity 0.2s ease, transform 0.2s ease;"
         onclick="event.stopPropagation()">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>

<script>
function toggleDropdown(trigger) {
    const dropdown = trigger.closest('[id^="dropdown-"]');
    if (!dropdown) return;
    
    const content = dropdown.querySelector('[id^="dropdown-content-"]');
    if (!content) return;
    
    if (content.style.display === 'none' || content.style.opacity === '0') {
        // Show dropdown
        content.style.display = 'block';
        setTimeout(() => {
            content.style.opacity = '1';
            content.style.transform = 'scale(1)';
        }, 10);
    } else {
        // Hide dropdown
        content.style.opacity = '0';
        content.style.transform = 'scale(0.95)';
        setTimeout(() => {
            content.style.display = 'none';
        }, 200);
    }
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('[id^="dropdown-"]');
    dropdowns.forEach(dropdown => {
        const content = dropdown.querySelector('[id^="dropdown-content-"]');
        if (content && content.style.display !== 'none' && !dropdown.contains(event.target)) {
            content.style.opacity = '0';
            content.style.transform = 'scale(0.95)';
            setTimeout(() => {
                content.style.display = 'none';
            }, 200);
        }
    });
});

// Close dropdowns when pressing escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const dropdowns = document.querySelectorAll('[id^="dropdown-content-"]');
        dropdowns.forEach(content => {
            if (content.style.display !== 'none' && content.style.opacity !== '0') {
                content.style.opacity = '0';
                content.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    content.style.display = 'none';
                }, 200);
            }
        });
    }
});
</script>