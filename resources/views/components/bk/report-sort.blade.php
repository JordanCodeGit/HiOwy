@props(['defaultOrder' => 'Prioritas', 'inFilter' => false])
<label class="{{ $inFilter ? 'queue-filter-order hidden' : 'report-order' }}">
    <span>Urutkan</span>
    <select class="compact-filter-select" aria-label="Urutkan laporan" @if($inFilter) x-model="draftOrder" @else @change="sortReports($event.target.value)" @endif
            @if(!$inFilter && $defaultOrder === 'Terbaru')
                x-effect="if (!mobileViewport && $el.value === 'priority') { $el.value = 'default'; sortReports('default') }"
            @endif>
        <option value="default">{{ $defaultOrder }}</option>
        @if ($defaultOrder === 'Terbaru')<option value="priority" hidden :hidden="!mobileViewport">Prioritas</option>@endif
        @if ($defaultOrder !== 'Terbaru')<option value="newest">Terbaru</option>@endif
        <option value="oldest">Terlama</option>
    </select>
</label>
