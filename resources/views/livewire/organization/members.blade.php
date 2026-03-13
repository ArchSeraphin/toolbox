<div class="max-w-3xl">
    <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Membres de l'organisation</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $members->count() }} membre{{ $members->count() > 1 ? 's' : '' }}</p>
        </div>

        <ul class="divide-y divide-gray-100">
            @foreach($members as $member)
                <li class="px-6 py-4 flex items-center justify-between" wire:key="member-{{ $member->id }}">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-sm font-bold flex-shrink-0">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $member->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $member->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 ml-4">
                        @if($member->pivot->role === 'owner')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                Propriétaire
                            </span>
                        @else
                            @can('manageMembers', $organization)
                                <select wire:change="updateRole({{ $member->id }}, $event.target.value)"
                                        class="text-sm rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 py-1.5">
                                    <option value="admin" {{ $member->pivot->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="member" {{ $member->pivot->role === 'member' ? 'selected' : '' }}>Membre</option>
                                </select>
                                <button wire:click="removeMember({{ $member->id }})"
                                        wire:confirm="Retirer ce membre de l'organisation ?"
                                        class="p-1.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $member->pivot->role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $member->pivot->role === 'admin' ? 'Admin' : 'Membre' }}
                                </span>
                            @endcan
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
