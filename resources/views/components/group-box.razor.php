<fieldset class="{{ $classes }}"@if ($collapsible) data-cm-controller="group-box"@endif@if ($disabled) disabled@endif{!! $attributes !!}>
  @if ($title !== null)
  <legend class="cm-group-box__legend">
    @if ($collapsible)
    <button type="button" class="cm-button cm-button--ghost cm-button--md cm-group-box__trigger" id="{{ $triggerId }}" aria-controls="{{ $contentId }}" aria-expanded="{{ $expanded }}"@if ($disabled) disabled@endif><span class="cm-button__leading">{{ $icon }}</span><span class="cm-button__label"><span class="cm-group-box__title">{{ $title }}</span></span></button>
    @else
    <span class="cm-group-box__title">{{ $title }}</span>
    @endif
  </legend>
  @endif
  <div class="cm-group-box__content"@if ($collapsible) id="{{ $contentId }}" aria-labelledby="{{ $triggerId }}" role="region"@endif@if ($collapsed) hidden@endif>{{ $content }}</div>
</fieldset>
