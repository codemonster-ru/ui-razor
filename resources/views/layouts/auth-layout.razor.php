<{{ $element }} class="{{ $classes }}"{!! $attributes !!}>
  <div class="cm-page-layout__container">
    <div class="cm-auth-layout__panel cm-page-layout__panel@if ($surface) cm-page-layout__panel--surface@endif">
      @if ($brand !== null || $title !== null || $description !== null)
      <header class="cm-auth-layout__header">
        @if ($brand !== null)<div class="cm-auth-layout__brand">{{ $brand }}</div>@endif
        @if ($title !== null)<h1 class="cm-auth-layout__title">{{ $title }}</h1>@endif
        @if ($description !== null)<p class="cm-auth-layout__description">{{ $description }}</p>@endif
      </header>
      @endif
      <div class="cm-auth-layout__body">{{ $body }}</div>
      @if ($footer !== null)<footer class="cm-auth-layout__footer">{{ $footer }}</footer>@endif
    </div>
  </div>
</{{ $element }}>
