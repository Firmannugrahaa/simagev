<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6" style="font-family: 'Inter', 'Poppins', sans-serif;">Permission Management</h1>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-md overflow-hidden" style="box-shadow: 0 5px 10px rgba(0,0,0,0.1);">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            @foreach ($permissions as $permission)
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $permission->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($roles as $role)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $role->name }}</td>
                                @foreach ($permissions as $permission)
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                        <input
                                            type="checkbox"
                                            wire:model="rolePermissions.{{ $role->id }}.{{ $permission->id }}"
                                            wire:change="togglePermission({{ $role->id }}, {{ $permission->id }})"
                                            class="form-checkbox h-5 w-5 text-indigo-600 transition duration-150 ease-in-out rounded-md"
                                        >
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 bg-gray-50 text-right rounded-b-2xl">
                <button wire:click="save" wire:loading.attr="disabled" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" style="background-color: #012A4A;">
                    <span wire:loading.remove wire:target="save">Save Permissions</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>
        </div>
    </div>
</div>