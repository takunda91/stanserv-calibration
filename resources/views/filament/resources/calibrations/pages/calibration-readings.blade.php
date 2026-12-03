<x-filament-panels::page>
    <style>
        .cr-card {
            border-radius: 0.75rem;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background: #ffffff;
            overflow: hidden;
        }
        .dark .cr-card {
            border-color: rgba(255, 255, 255, 0.1);
            background: #18181b;
        }
        .cr-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            padding: 0.75rem 1rem 0;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(15, 23, 42, 0.02);
        }
        .dark .cr-tabs {
            border-bottom-color: rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.02);
        }
        .cr-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-bottom: 2px solid transparent;
            color: #64748b;
            cursor: pointer;
            transition: color 0.15s, border-color 0.15s;
            background: transparent;
        }
        .cr-tab:hover {
            color: #0f172a;
        }
        .dark .cr-tab {
            color: #a1a1aa;
        }
        .dark .cr-tab:hover {
            color: #f4f4f5;
        }
        .cr-tab.is-active {
            color: #2563eb;
            border-bottom-color: #2563eb;
        }
        .dark .cr-tab.is-active {
            color: #60a5fa;
            border-bottom-color: #60a5fa;
        }
        .cr-badge {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.1rem 0.45rem;
            border-radius: 9999px;
            background: rgba(245, 158, 11, 0.15);
            color: #b45309;
        }
        .dark .cr-badge {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }
        .cr-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }
        .dark .cr-toolbar {
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }
        .cr-field-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }
        .cr-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
        }
        .dark .cr-label {
            color: #e4e4e7;
        }
        .cr-input {
            height: 2.25rem;
            padding: 0 0.65rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .dark .cr-input {
            border-color: rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.05);
            color: #f4f4f5;
        }
        .cr-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25);
        }
        .cr-input.is-warn {
            border-color: #f59e0b !important;
            background: rgba(245, 158, 11, 0.08);
        }
        .cr-input.is-filled {
            border-color: rgba(16, 185, 129, 0.55);
            font-weight: 600;
        }
        .cr-pills {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            padding: 0.2rem;
            border-radius: 0.5rem;
            background: rgba(15, 23, 42, 0.05);
        }
        .dark .cr-pills {
            background: rgba(255, 255, 255, 0.06);
        }
        .cr-pill {
            padding: 0.35rem 0.7rem;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 0.4rem;
            color: #475569;
            cursor: pointer;
            border: none;
            background: transparent;
            transition: background 0.15s, color 0.15s;
        }
        .dark .cr-pill {
            color: #a1a1aa;
        }
        .cr-pill.is-active {
            background: #2563eb;
            color: #ffffff;
        }
        .cr-grid-wrap {
            padding: 1rem 1.25rem 1.25rem;
        }
        .cr-grid {
            column-width: 240px;
            column-gap: 0.75rem;
        }
        .cr-row {
            display: grid;
            grid-template-columns: 88px 1fr;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.5rem;
            margin-bottom: 0.45rem;
            break-inside: avoid;
            page-break-inside: avoid;
            border-radius: 0.5rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(15, 23, 42, 0.015);
        }
        .dark .cr-row {
            border-color: rgba(255, 255, 255, 0.07);
            background: rgba(255, 255, 255, 0.02);
        }
        .cr-row.is-captured {
            border-color: rgba(16, 185, 129, 0.35);
            background: rgba(16, 185, 129, 0.05);
        }
        .cr-vol {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.85rem;
            font-weight: 700;
            color: #1e293b;
            text-align: right;
            padding-right: 0.35rem;
            white-space: nowrap;
        }
        .dark .cr-vol {
            color: #e4e4e7;
        }
        .cr-vol-unit {
            font-size: 0.72rem;
            font-weight: 500;
            color: #64748b;
            margin-left: 2px;
        }
        .cr-dip-cell {
            position: relative;
            display: flex;
            align-items: center;
        }
        .cr-dip-input {
            width: 100%;
            height: 2rem;
            padding: 0 0.55rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.85rem;
        }
        .cr-dip-input::placeholder {
            font-style: italic;
            color: #94a3b8;
        }
        .dark .cr-dip-input::placeholder {
            color: #71717a;
        }
        .cr-meta-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            font-size: 0.78rem;
            color: #64748b;
            background: rgba(15, 23, 42, 0.02);
            border-top: 1px solid rgba(15, 23, 42, 0.06);
        }
        .dark .cr-meta-bar {
            color: #a1a1aa;
            background: rgba(255, 255, 255, 0.02);
            border-top-color: rgba(255, 255, 255, 0.06);
        }
        .cr-warn-text {
            color: #d97706;
            font-weight: 600;
        }
        .dark .cr-warn-text {
            color: #fbbf24;
        }
    </style>

    {{ $this->form }}

    @if (empty($compartmentMeta))
        <div class="cr-card" style="padding: 1.5rem; text-align: center; color: #64748b;">
            No compartments configured for this calibration yet.
        </div>
    @else
        <div
            class="cr-card"
            x-data="{
                activeComp: $wire.entangle('activeCompartment'),
                dips: $wire.entangle('dips'),
                heights: $wire.entangle('heights'),
                meta: $wire.entangle('compartmentMeta'),
                stepFilter: '100',
                customVolume: '',

                capturedCount(compNo) {
                    const map = this.dips[compNo] || {};
                    return Object.values(map).filter(v => v !== '' && v !== null && v !== undefined).length;
                },

                totalCount(compNo) {
                    return (this.meta[compNo]?.volumes || []).length;
                },

                isRowVisible(compNo, vol) {
                    const val = this.dips[compNo]?.[String(vol)];
                    const hasVal = val !== '' && val !== null && val !== undefined;

                    if (this.stepFilter === 'captured') {
                        return hasVal;
                    }
                    if (this.stepFilter === '100') {
                        return true;
                    }

                    const step = parseInt(this.stepFilter, 10);
                    const comp = this.meta[compNo];
                    if (!comp) return true;

                    return hasVal
                        || vol === comp.starting_volume
                        || vol === comp.capacity
                        || (vol % step === 0);
                },

                sortedCapturedPoints(compNo) {
                    const map = this.dips[compNo] || {};
                    const pts = [];
                    for (const [k, v] of Object.entries(map)) {
                        if (v !== '' && v !== null && v !== undefined && !isNaN(parseFloat(v))) {
                            pts.push({ vol: parseInt(k, 10), dip: parseFloat(v) });
                        }
                    }
                    pts.sort((a, b) => a.vol - b.vol);
                    return pts;
                },

                previewDip(compNo, vol) {
                    const val = this.dips[compNo]?.[String(vol)];
                    if (val !== '' && val !== null && val !== undefined) {
                        return '';
                    }
                    const pts = this.sortedCapturedPoints(compNo);
                    if (pts.length < 2) return '';

                    let lower = null;
                    let upper = null;
                    for (let i = 0; i < pts.length; i++) {
                        if (pts[i].vol < vol) lower = pts[i];
                        if (pts[i].vol > vol) {
                            upper = pts[i];
                            break;
                        }
                    }
                    if (!lower || !upper || upper.vol === lower.vol) return '';

                    const avgPer100 = Math.round(((upper.dip - lower.dip) / (upper.vol - lower.vol)) * 100 * 100) / 100;
                    const steps = (vol - lower.vol) / 100;
                    const est = Math.round((lower.dip + avgPer100 * steps) * 100) / 100;
                    return '~ ' + est;
                },

                hasOrderWarning(compNo, vol) {
                    const val = this.dips[compNo]?.[String(vol)];
                    if (val === '' || val === null || val === undefined || isNaN(parseFloat(val))) {
                        return false;
                    }
                    const numVal = parseFloat(val);
                    const pts = this.sortedCapturedPoints(compNo);
                    const idx = pts.findIndex(p => p.vol === vol);
                    if (idx > 0 && numVal <= pts[idx - 1].dip) {
                        return true;
                    }
                    return false;
                },

                warningCount(compNo) {
                    const pts = this.sortedCapturedPoints(compNo);
                    let count = 0;
                    for (let i = 1; i < pts.length; i++) {
                        if (pts[i].dip <= pts[i - 1].dip) count++;
                    }
                    return count;
                },

                formatNumber(n) {
                    return Number(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
                },

                focusOffset(el, delta) {
                    const inputs = Array.from(this.$root.querySelectorAll('.cr-dip-input'))
                        .filter(i => i.offsetParent !== null);
                    const idx = inputs.indexOf(el);
                    if (idx !== -1 && inputs[idx + delta]) {
                        inputs[idx + delta].focus();
                        inputs[idx + delta].select();
                    }
                },

                async submitCustomVolume() {
                    const vol = parseInt(this.customVolume, 10);
                    if (!vol || vol <= 0) return;
                    await $wire.addCustomVolume(this.activeComp, vol);
                    this.customVolume = '';
                }
            }"
        >
            {{-- Compartment Tabs --}}
            <div class="cr-tabs" role="tablist">
                @foreach ($compartmentMeta as $compNo => $comp)
                    <button
                        type="button"
                        role="tab"
                        class="cr-tab"
                        :class="{ 'is-active': Number(activeComp) === {{ $compNo }} }"
                        @click="activeComp = {{ $compNo }}"
                    >
                        <span>Compartment {{ $compNo }}</span>
                        <span class="cr-badge" x-text="capturedCount({{ $compNo }}) + ' / ' + totalCount({{ $compNo }})"></span>
                    </button>
                @endforeach
            </div>

            {{-- Active Compartment Panel --}}
            @foreach ($compartmentMeta as $compNo => $comp)
                <div x-show="Number(activeComp) === {{ $compNo }}" x-cloak>
                    {{-- Toolbar: Ref Height + Step Filter + Custom Volume --}}
                    <div class="cr-toolbar">
                        <div class="cr-field-group">
                            <label class="cr-label" for="ref-height-{{ $compNo }}">
                                Reference Height — Compartment {{ $compNo }} (mm)
                            </label>
                            <div style="display: flex; align-items: center; gap: 0.4rem;">
                                <input
                                    id="ref-height-{{ $compNo }}"
                                    type="number"
                                    step="any"
                                    min="0"
                                    class="cr-input"
                                    style="width: 170px;"
                                    placeholder="e.g. 1450"
                                    x-model="heights[{{ $compNo }}]"
                                />
                                <span style="font-size: 0.8rem; color: #64748b;">mm</span>
                            </div>
                        </div>

                        <div class="cr-field-group">
                            <span class="cr-label">Show Volume Steps</span>
                            <div class="cr-pills">
                                <button type="button" class="cr-pill" :class="{ 'is-active': stepFilter === '100' }" @click="stepFilter = '100'">All (100 L)</button>
                                <button type="button" class="cr-pill" :class="{ 'is-active': stepFilter === '500' }" @click="stepFilter = '500'">Every 500 L</button>
                                <button type="button" class="cr-pill" :class="{ 'is-active': stepFilter === '1000' }" @click="stepFilter = '1000'">Every 1 000 L</button>
                                <button type="button" class="cr-pill" :class="{ 'is-active': stepFilter === 'captured' }" @click="stepFilter = 'captured'">Captured Only</button>
                            </div>
                        </div>

                        <div class="cr-field-group">
                            <label class="cr-label" for="custom-vol-{{ $compNo }}">Add Custom Volume (L)</label>
                            <div style="display: flex; align-items: center; gap: 0.4rem;">
                                <input
                                    id="custom-vol-{{ $compNo }}"
                                    type="number"
                                    min="1"
                                    class="cr-input"
                                    style="width: 120px;"
                                    placeholder="e.g. 250"
                                    x-model="customVolume"
                                    @keydown.enter.prevent="submitCustomVolume()"
                                />
                                <x-filament::button
                                    type="button"
                                    size="sm"
                                    color="gray"
                                    @click="submitCustomVolume()"
                                >
                                    Add
                                </x-filament::button>
                            </div>
                        </div>
                    </div>

                    {{-- Spreadsheet Grid --}}
                    <div class="cr-grid-wrap">
                        <div class="cr-grid">
                            @foreach ($comp['volumes'] as $vol)
                                <div
                                    wire:key="comp-{{ $compNo }}-vol-{{ $vol }}"
                                    class="cr-row"
                                    x-show="isRowVisible({{ $compNo }}, {{ $vol }})"
                                    :class="{
                                        'is-captured': dips[{{ $compNo }}]?.['{{ $vol }}'] !== '' && dips[{{ $compNo }}]?.['{{ $vol }}'] !== null && dips[{{ $compNo }}]?.['{{ $vol }}'] !== undefined
                                    }"
                                >
                                    <div class="cr-vol">
                                        {{ number_format($vol, 0, '.', ' ') }}<span class="cr-vol-unit">L</span>
                                    </div>
                                    <div class="cr-dip-cell">
                                        <input
                                            type="number"
                                            step="1"
                                            min="0"
                                            inputmode="numeric"
                                            class="cr-input cr-dip-input"
                                            x-model="dips[{{ $compNo }}]['{{ $vol }}']"
                                            :placeholder="previewDip({{ $compNo }}, {{ $vol }}) || 'Dip (mm)'"
                                            :class="{
                                                'is-filled': dips[{{ $compNo }}]?.['{{ $vol }}'] !== '' && dips[{{ $compNo }}]?.['{{ $vol }}'] !== null && dips[{{ $compNo }}]?.['{{ $vol }}'] !== undefined,
                                                'is-warn': hasOrderWarning({{ $compNo }}, {{ $vol }})
                                            }"
                                            :title="hasOrderWarning({{ $compNo }}, {{ $vol }}) ? 'Warning: Dip value is not higher than the previous volume reading' : ''"
                                            @keydown.enter.prevent="focusOffset($el, 1)"
                                            @keydown.arrow-down.prevent="focusOffset($el, 1)"
                                            @keydown.arrow-up.prevent="focusOffset($el, -1)"
                                        />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Footer Status Bar --}}
                    <div class="cr-meta-bar">
                        <div>
                            Range: <strong>{{ number_format($comp['starting_volume'], 0, '.', ' ') }} L</strong>
                            &rarr;
                            <strong>{{ number_format($comp['capacity'], 0, '.', ' ') }} L</strong>
                            &nbsp;|&nbsp;
                            Captured: <strong x-text="capturedCount({{ $compNo }})"></strong>
                            &nbsp;|&nbsp;
                            <span>Blank rows showing <em>~ value</em> preview interpolated dips (only entered rows are saved).</span>
                        </div>
                        <div x-show="warningCount({{ $compNo }}) > 0" class="cr-warn-text">
                            &#9888; <span x-text="warningCount({{ $compNo }})"></span> reading(s) are not increasing with volume — check highlighted inputs.
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <x-filament::button
            wire:click="saveReading"
            wire:loading.attr="disabled"
            type="button"
            size="md"
            color="info"
            icon="heroicon-o-check-circle"
            icon-position="before"
        >
            Save Readings
        </x-filament::button>
    </div>
</x-filament-panels::page>
