<{{ $element }} class="{{ $classes }}"{!! $attributes !!}>
  <div class="cm-page-layout__container">
    <div class="cm-error-layout__panel cm-page-layout__panel@if ($surface) cm-page-layout__panel--surface@endif">
      @if ($code !== null)<p class="cm-error-layout__code">{{ $code }}</p>@endif
      @if ($title !== null)<h1 class="cm-error-layout__title">{{ $title }}</h1>@endif
      @if ($description !== null)<p class="cm-error-layout__description">{{ $description }}</p>@endif
      @if ($actions !== null)<div class="cm-error-layout__actions">{{ $actions }}</div>@endif
    </div>
  </div>
</{{ $element }}>
