<div class="{{ $classes }}" style="{{ $style }}"@if (!$ready) aria-busy="true"@endif{!! $attributes !!}>
  <div class="cm-skeleton-gate__content@if ($ready) cm-skeleton-gate__content--ready@endif"@if (!$ready) aria-hidden="true" inert@endif>{{ $content }}</div>
  <div class="cm-skeleton-gate__overlay" aria-hidden="true"@if ($ready) hidden@endif>{{ $skeleton }}</div>
</div>
