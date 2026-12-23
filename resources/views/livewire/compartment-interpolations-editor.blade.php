<div>
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        {{-- Manual Readings Card --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Manual Readings</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $manualCount }}</p>
                </div>
                <div class="bg-green-100 dark:bg-green-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Calibration data points</p>
        </div>

        {{-- Interpolated Card --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Interpolated</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $interpolatedCount }}</p>
                </div>
                <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Calculated points</p>
        </div>

        {{-- Total Points Card --}}
        <div
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Points</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $interpolations->count() }}</p>
                </div>
                <div class="bg-purple-100 dark:bg-purple-900/30 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Complete dataset</p>
        </div>
    </div>

    @if($canEdit)
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Highlighted rows are manual readings (edits also update the source reading). White rows are direct interpolation overrides.
            </p>
            <x-filament::button
                wire:click="recalculateCompartment"
                wire:confirm="Regenerate all interpolated dips for Compartment {{ $compartment->number }} from manual readings? Any direct overrides on white rows will be overwritten."
                size="sm"
                color="warning"
                icon="heroicon-o-arrow-path"
            >
                Recalculate Compartment
            </x-filament::button>
        </div>
    @endif

    {{-- Interpolations Table --}}
    <table class="fi-ta-table w-full table-auto divide-y divide-gray-200 dark:divide-white/5">
        <thead class="divide-y divide-gray-200 dark:divide-white/5">
        <tr class="bg-gray-50 dark:bg-white/5">
            <th class="fi-ta-header-cell px-3 py-3.5 sm:first-of-type:ps-6 text-start">
                <span class="text-sm font-semibold text-gray-950 dark:text-white">Dip (mm)</span>
            </th>
            <th class="fi-ta-header-cell px-3 py-3.5 text-start">
                <span class="text-sm font-semibold text-gray-950 dark:text-white">Volume (L)</span>
            </th>
            <th class="fi-ta-header-cell px-3 py-3.5 text-start">
                <span class="text-sm font-semibold text-gray-950 dark:text-white">Average</span>
            </th>
            <th class="fi-ta-header-cell px-3 py-3.5 text-start">
                <span class="text-sm font-semibold text-gray-950 dark:text-white">Processed By</span>
            </th>
            @if($canEdit)
                <th class="fi-ta-header-cell px-3 py-3.5 sm:last-of-type:pe-6 text-end">
                    <span class="text-sm font-semibold text-gray-950 dark:text-white">Action</span>
                </th>
            @endif
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-white/5">
        @foreach($interpolations as $row)
            <tr
                wire:key="interp-row-{{ $row->id }}"
                class="fi-ta-row transition-colors dark:hover:bg-white/5 {{ $row->reading ? 'bg-blue-100 dark:bg-blue-400/10' : '' }}"
            >
                <td class="fi-ta-cell p-0 first-of-type:ps-1 sm:first-of-type:ps-3">
                    <div class="px-3 py-3">
                        @if($canEdit && $editingId === $row->id)
                            <input
                                type="number"
                                step="any"
                                min="0"
                                wire:model="editingDip"
                                wire:keydown.enter="saveEdit"
                                wire:keydown.escape="cancelEdit"
                                autofocus
                                style="width: 110px; height: 2rem; padding: 0 0.5rem; border-radius: 0.4rem; border: 1px solid #3b82f6; font-size: 0.875rem;"
                                class="bg-white dark:bg-gray-900 text-gray-950 dark:text-white"
                            />
                        @else
                            <span class="text-sm text-gray-950 dark:text-white">
                                {{ number_format($row->dip_mm, 2, '.', ' ') }}
                            </span>
                        @endif
                    </div>
                </td>
                <td class="fi-ta-cell p-0">
                    <div class="px-3 py-3">
                        <span class="text-sm text-gray-950 dark:text-white">
                            {{ number_format($row->volume, 2, '.', ' ') }}
                        </span>
                    </div>
                </td>
                <td class="fi-ta-cell p-0">
                    <div class="px-3 py-3">
                        <span class="text-sm text-gray-950 dark:text-white">{{ $row->interpolation_average }}</span>
                    </div>
                </td>
                <td class="fi-ta-cell p-0">
                    <div class="px-3 py-3">
                        <span class="text-sm text-gray-950 dark:text-white">{{ $row->runBy?->name }}</span>
                    </div>
                </td>
                @if($canEdit)
                    <td class="fi-ta-cell p-0 last-of-type:pe-1 sm:last-of-type:pe-3">
                        <div class="px-3 py-3" style="display: flex; justify-content: flex-end; gap: 0.4rem;">
                            @if($editingId === $row->id)
                                <x-filament::button
                                    wire:click="saveEdit"
                                    size="xs"
                                    color="success"
                                >
                                    Save
                                </x-filament::button>
                                <x-filament::button
                                    wire:click="cancelEdit"
                                    size="xs"
                                    color="gray"
                                >
                                    Cancel
                                </x-filament::button>
                            @else
                                <x-filament::button
                                    wire:click="startEdit({{ $row->id }})"
                                    size="xs"
                                    color="info"
                                    outlined
                                    icon="heroicon-o-pencil-square"
                                >
                                    Edit Dip
                                </x-filament::button>
                            @endif
                        </div>
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
