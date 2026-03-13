<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <h3 class="text-lg font-medium text-gray-900 mb-6">Vos organisations</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($organizations as $org)
            <a href="{{ route('org.qr.index', $org) }}"
               class="block bg-white overflow-hidden shadow-sm rounded-xl p-6 hover:shadow-md transition-shadow border border-gray-200">
                <div class="flex items-center space-x-3">
                    @if ($org->logo)
                        <img src="{{ Storage::url($org->logo) }}" alt="{{ $org->name }}" class="w-10 h-10 rounded-lg object-cover">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-gray-900 flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr($org->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $org->name }}</h4>
                        <p class="text-sm text-gray-500">{{ ucfirst($org->pivot->role) }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white shadow-sm rounded-xl p-12 text-center border border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21"/>
                </svg>
                <h3 class="mt-4 text-sm font-medium text-gray-900">Aucune organisation</h3>
                <p class="mt-1 text-sm text-gray-500">Commencez par créer votre première organisation.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
