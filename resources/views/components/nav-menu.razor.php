<!-- prettier-ignore -->
<nav class="{{ $classes }}" aria-label="{{ $ariaLabel }}" data-cm-controller="nav-menu"@if ($mode !== 'multiple') data-cm-nav-menu-expand-mode="{{ $mode }}"@endif{!! $attributes !!}><ul class="cm-nav-menu__list">@foreach ($nodes as $node)@include('components.nav-menu-node', ['node' => $node])@endforeach</ul></nav>
