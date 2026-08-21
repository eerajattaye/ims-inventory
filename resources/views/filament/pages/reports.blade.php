<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex flex-wrap gap-2">
            @foreach ($reports as $key => $label)
                <x-filament::button
                    type="button"
                    :color="$activeReport === $key ? 'primary' : 'gray'"
                    wire:click="selectReport('{{ $key }}')"
                >
                    {{ $label }}
                </x-filament::button>
            @endforeach
        </div>

        <x-filament::section heading="Report Filters" description="Filters apply to the figures, table, and CSV export.">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <label class="space-y-1">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">From</span>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="dateFrom" />
                    </x-filament::input.wrapper>
                </label>
                <label class="space-y-1">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">To</span>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="dateTo" />
                    </x-filament::input.wrapper>
                </label>
                <label class="space-y-1">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $contextLabel }}</span>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="contextId">
                            <option value="">All</option>
                            @foreach ($contextOptions as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </label>
                @if ($statusOptions)
                    <label class="space-y-1">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Status</span>
                        <x-filament::input.wrapper>
                            <x-filament::input.select wire:model.live="status">
                                <option value="">All</option>
                                @foreach ($statusOptions as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </x-filament::input.select>
                        </x-filament::input.wrapper>
                    </label>
                @endif
                <div class="flex items-end gap-2">
                    <x-filament::button type="button" color="gray" wire:click="clearFilters">Clear</x-filament::button>
                    <x-filament::button type="button" icon="heroicon-o-arrow-down-tray" wire:click="exportCsv">Export CSV</x-filament::button>
                </div>
            </div>
        </x-filament::section>

        <div class="grid gap-4 md:grid-cols-3">
            @foreach ($summary as $label => $value)
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</div>
                    <div class="mt-1 text-2xl font-semibold text-gray-950 dark:text-white">
                        {{ is_float($value) ? number_format($value, 2) : number_format($value) }}
                    </div>
                </div>
            @endforeach
        </div>

        <x-filament::section>
            <div class="overflow-x-auto">
                @if ($rows->isEmpty())
                    <div class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">No records match the selected filters.</div>
                @else
                    <table class="w-full divide-y divide-gray-200 text-sm dark:divide-white/10">
                        <thead>
                            <tr>
                                @foreach (array_keys($rows->first()) as $heading)
                                    <th class="whitespace-nowrap px-3 py-3 text-left font-semibold text-gray-950 dark:text-white">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                            @foreach ($rows as $row)
                                <tr>
                                    @foreach ($row as $value)
                                        <td class="whitespace-nowrap px-3 py-3 text-gray-700 dark:text-gray-300">
                                            {{ is_float($value) ? number_format($value, 2) : ($value ?? '—') }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if ($rows->count() === 100)
                        <p class="mt-4 text-xs text-gray-500">The preview shows the newest 100 matching records. CSV export includes all matches.</p>
                    @endif
                @endif
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
