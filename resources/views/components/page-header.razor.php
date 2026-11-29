<header class="{{ $classes }}"{!! $attributes !!}>
  @if ($breadcrumbs !== null)<div class="cm-page-header__breadcrumbs">{{ $breadcrumbs }}</div>@endif
  <div class="cm-page-header__row">
    <div class="cm-page-header__content">
      @if ($title !== null)<{{ $heading }} class="cm-page-header__title">{{ $title }}</{{ $heading }}>@endif
      @if ($description !== null)<div class="cm-page-header__description">{{ $description }}</div>@endif
    </div>
    @if ($actions !== null)<div class="cm-page-header__actions">{{ $actions }}</div>@endif
  </div>
</header>
