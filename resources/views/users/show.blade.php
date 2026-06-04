<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            User Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow p-6">

            {{-- USER HEADER --}}
            <div class="flex items-center gap-4 mb-6">

                @if ($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" class="w-20 h-20 rounded-full object-cover">
                @else
                    <div
                        class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-2xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <h3 class="text-xl font-semibold">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>

                    {{-- STATUS --}}
                    @if ($user->status == 'active')
                        <span class="inline-block mt-1 px-3 py-1 text-xs bg-green-100 text-green-600 rounded-full">
                            Active
                        </span>
                    @else
                        <span class="inline-block mt-1 px-3 py-1 text-xs bg-red-100 text-red-600 rounded-full">
                            Suspended
                        </span>
                    @endif
                </div>

            </div>

            {{-- DETAILS GRID --}}
            <div class="grid grid-cols-2 gap-6">

                <div>
                    <h4 class="text-sm text-gray-400">Username</h4>
                    <p class="text-gray-800">{{ $user->username }}</p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Phone</h4>
                    <p class="text-gray-800">{{ $user->phone_number ?? '—' }}</p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Gender</h4>
                    <p class="text-gray-800">{{ $user->gender ?? '—' }}</p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Department</h4>
                    <p class="text-gray-800">{{ $user->department?->name ?? '—' }}</p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Role</h4>
                    <p class="text-gray-800">
                        {{ \Spatie\Permission\Models\Role::find($user->role_id)?->name ?? '—' }}
                    </p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Level</h4>
                    <p class="text-gray-800">{{ $user->level ?? '—' }}</p>
                </div>

                <div>
                    <h4 class="text-sm text-gray-400">Client Company</h4>
                    <p class="text-gray-800">{{ $user->client_company ?? '—' }}</p>
                </div>

            </div>

            {{-- BIO --}}
            <div class="mt-6">
                <h4 class="text-sm text-gray-400">Bio</h4>
                <p class="text-gray-800 mt-1">
                    {{ $user->bio ?? 'No bio available.' }}
                </p>
            </div>
            {{-- Status --}}
            <div class="mt-6">
                <h4 class="text-sm text-gray-400">Status</h4>
                <p class="text-gray-800 mt-1">
                    {{ $user->status }}
                </p>
            </div>

            @if ($user->suspend_reason != null && ($user->status = 'suspend'))
                <div class="mt-6">
                    <h4 class="text-sm text-gray-400">Suspend Reason</h4>
                    <p class="text-gray-800 mt-1">
                        {{ $user->suspend_reason }}
                    </p>
                </div>
            @endif


            {{-- PERMISSIONS --}}
            <div class="mt-6">
                <h4 class="text-sm text-gray-400 mb-2">Permissions</h4>

                <div class="flex flex-wrap gap-2">
                    @forelse($user->getAllPermissions() as $perm)
                        <span class="px-2 py-1 text-xs bg-indigo-50 text-indigo-600 rounded">
                            {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-gray-400 text-sm">No permissions assigned</span>
                    @endforelse
                </div>
            </div>

            {{-- BACK BUTTON --}}
            <div class="mt-6">
                <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-100 rounded-lg">
                    Back
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
