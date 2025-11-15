<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @stack('styles')

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans antialiased bg-[#F7F7F7] text-[#1A1A1A]">
    <!-- Fixed navigation sidebar -->
    @include('layouts.navigation')

    <!-- Main content area that shifts based on sidebar -->
    <div id="main-content" class="transition-all duration-300 ease-in-out lg:ml-64">

        <!-- Page Heading -->
        @isset($header)
        <header class="p-2 border-b border-[#E0E0E0] bg-[#FFFFFF] shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main class="min-h-screen bg-[#F7F7F7] pt-4">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>
    <x-alert-modal /> {{-- Our confirmation modal --}}
    @if (session()->has('message') || session()->has('status'))
        <x-toast-alert :message="session('message') ?? session('status')" type="success" />
    @endif
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @stack('scripts')
    
    <script>
        // Update main content margin based on sidebar state
        document.addEventListener('DOMContentLoaded', function() {
            // Listen for sidebar toggle event
            document.addEventListener('sidebar-toggled', function(event) {
                const mainContent = document.getElementById('main-content');
                const detail = event.detail;
                
                if (mainContent) {
                    if (detail.expanded) {
                        mainContent.classList.remove('lg:ml-20');
                        mainContent.classList.add('lg:ml-64');
                    } else {
                        mainContent.classList.remove('lg:ml-64');
                        mainContent.classList.add('lg:ml-20');
                    }
                }
            });
            
            // Initialize main content margin based on initial sidebar state
            const sidebar = document.getElementById('sidebar-nav');
            if (sidebar) {
                const isExpanded = sidebar.classList.contains('w-64');
                const mainContent = document.getElementById('main-content');
                
                if (mainContent) {
                    if (isExpanded) {
                        mainContent.classList.remove('lg:ml-20');
                        mainContent.classList.add('lg:ml-64');
                    } else {
                        mainContent.classList.remove('lg:ml-64');
                        mainContent.classList.add('lg:ml-20');
                    }
                }
            }
        });
    </script>
    @livewireScripts
</body>

</html>