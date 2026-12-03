<details class="staff-year-picker" x-data="{}" @click.outside="$el.open = false"
         @focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) $el.open = false"
         @keydown.escape="if ($el.open) { $event.stopPropagation(); $el.open = false; $el.querySelector('summary').focus() }">
    <summary>
        <span class="material-symbols-outlined" aria-hidden="true">school</span>
        <span>{{ $academicYearLabel }}</span>
        <span class="material-symbols-outlined year-chevron" aria-hidden="true">expand_more</span>
    </summary>
    <form method="POST" action="{{ route('staff.academic-year') }}" aria-label="Pilih tahun ajaran">
        @csrf
        @foreach($academicYearOptions as $yearValue => $yearText)
            <button type="submit" name="academic_year" value="{{ $yearValue }}" @if($selectedAcademicYear === $yearValue) aria-current="true" @endif>
                <span>{{ $yearText }}</span>
                @if($selectedAcademicYear === $yearValue)
                    <span class="material-symbols-outlined" aria-hidden="true">check</span>
                @endif
            </button>
        @endforeach
    </form>
</details>
