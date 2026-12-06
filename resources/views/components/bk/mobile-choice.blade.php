@props(['label', 'model', 'options', 'placeholder' => 'Pilih opsi', 'alwaysVisible' => false])
<div class="mobile-choice {{ $alwaysVisible ? 'inline-choice' : 'hidden' }}" x-data="{ expanded: false, labels: @js($options) }"
     @unless($alwaysVisible) x-effect="if (!modal || !mobileViewport) expanded = false" @endunless
     @click.outside="expanded = false" @keydown.escape="if (expanded) { $event.stopPropagation(); expanded = false; $refs.trigger.focus() }">
    <span class="mobile-choice-label">{{ $label }}</span>
    <button type="button" x-ref="trigger" @click="expanded = !expanded" :aria-expanded="expanded"
            aria-label="{{ $label }}" :aria-label="@js($label) + ': ' + (labels[{{ $model }}] || @js($placeholder))" @disabled(empty($options))>
        <span x-text="labels[{{ $model }}] || @js($placeholder)"></span>
        <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
    </button>
    <div class="mobile-choice-options" role="group" aria-label="{{ $label }}" x-cloak x-show="expanded">
        @foreach($options as $value => $text)
            <button type="button" value="{{ $value }}" :aria-pressed="String({{ $model }}) === $el.value"
                    @click="{{ $model }} = $el.value; expanded = false; $refs.trigger.focus()">{{ $text }}</button>
        @endforeach
    </div>
</div>
