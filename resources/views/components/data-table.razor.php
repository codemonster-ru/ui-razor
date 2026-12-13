<div class="{{ $classes }}" id="{{ $id }}" data-cm-controller="data-table"@if ($sortMode === 'client') data-cm-data-table-sort-mode="client"@endif{{ ' ' }}data-cm-data-table-sort-key="{{ $sort['key'] ?? '' }}" data-cm-data-table-sort-direction="{{ $sort['direction'] ?? '' }}" data-cm-data-table-page="{{ $page }}" data-cm-data-table-page-count="{{ $pageCount }}" data-cm-data-table-page-size="{{ $pageSize }}"@if ($totalRows !== null) data-cm-data-table-total-rows="{{ $totalRows }}"@endif{{ ' ' }}data-cm-data-table-selected-count="{{ count($selected) }}"{!! $attributes !!}>
  <div class="cm-data-table__scroll">
    <table class="cm-data-table__table"@if ($resizable) data-cm-data-table-fixed-columns@endif>
      @if ($caption !== '')<caption class="cm-data-table__caption">{{ $caption }}</caption>@endif
      <thead class="cm-data-table__head">
        <tr>
          @if ($selectable)<th class="cm-data-table__selection" scope="col">@include('components.data-table-selection', ['selectionLabel' => $selectAllLabel, 'selectionValue' => 'on', 'selectionChecked' => $selectableRowCount > 0 && $selectedSelectableRowCount === $selectableRowCount, 'selectionDisabled' => $selectableRowCount === 0, 'selectAll' => true])</th>@endif
          @if ($hasDetails)<th class="cm-data-table__expansion" scope="col" aria-label="Row details"></th>@endif
          @foreach ($columns as $column)
          <th scope="col"{!! $column['attrs'] !!}@if ($column['sortable']) aria-sort="{{ $sort !== null && $sort['key'] === $column['key'] ? $sort['direction'] : 'none' }}"@endif>@if ($column['sortable'])<button class="cm-button cm-button--ghost cm-button--sm cm-data-table__sort" type="button" aria-label="{{ strtr($sort === null || $sort['key'] !== $column['key'] ? $sortAscendingLabelTemplate : ($sort['direction'] === 'ascending' ? $sortDescendingLabelTemplate : $clearSortLabelTemplate), ['{column}' => $column['header']]) }}" data-cm-data-table-sort="{{ $column['key'] }}" data-cm-data-table-sort-ascending-label-template="{{ $sortAscendingLabelTemplate }}" data-cm-data-table-sort-descending-label-template="{{ $sortDescendingLabelTemplate }}" data-cm-data-table-clear-sort-label-template="{{ $clearSortLabelTemplate }}"><span class="cm-button__label">{{ $column['header'] }}</span><span class="cm-button__trailing"><span class="cm-data-table__sort-indicator" aria-hidden="true">@foreach ($sortIcons as $icon){{ $icon }}@endforeach</span></span></button>@else{{ $column['header'] }}@endif@if ($column['resizeLabel'] !== null)<span class="cm-data-table__column-resizer" role="separator" aria-orientation="vertical" aria-label="{{ $column['resizeLabel'] }}" aria-valuenow="0" tabindex="0" data-cm-data-table-resize></span>@endif</th>
          @endforeach
        </tr>
      </thead>
      <tbody class="cm-data-table__body">
        @if ($stateText !== null)
        <tr><td class="cm-data-table__state" colspan="{{ $columnCount }}" role="status">{{ $stateText }}</td></tr>
        @else
        @foreach ($rows as $row)
        <tr data-cm-data-table-row="{{ $row['id'] }}"@if ($row['sourceIndex'] !== null && $sortMode === 'client') data-cm-data-table-source-index="{{ $row['sourceIndex'] }}"@endif@if ($row['selected']) class="cm-data-table__row--selected"@endif>
          @if ($selectable)<td class="cm-data-table__selection">@include('components.data-table-selection', ['selectionLabel' => strtr($selectRowLabelTemplate, ['{row}' => ucwords(str_replace('-', ' ', $row['id']))]), 'selectionValue' => $row['id'], 'selectionChecked' => $row['selected'], 'selectionDisabled' => !$row['selectable'], 'selectAll' => false])</td>@endif
          @if ($hasDetails)<td class="cm-data-table__expansion"><button class="cm-icon-button cm-icon-button--ghost cm-icon-button--sm" type="button" aria-label="{{ ($row['expanded'] ? 'Collapse ' : 'Expand ') . ucwords(str_replace('-', ' ', $row['id'])) }}" aria-controls="{{ $id }}-expanded-{{ $row['id'] }}" aria-expanded="{{ $row['expanded'] ? 'true' : 'false' }}" data-cm-data-table-expand data-cm-data-table-expand-label="{{ 'Expand ' . ucwords(str_replace('-', ' ', $row['id'])) }}" data-cm-data-table-collapse-label="{{ 'Collapse ' . ucwords(str_replace('-', ' ', $row['id'])) }}"><span class="cm-icon-button__icon" aria-hidden="true">{{ $expandIcon }}</span></button></td>@endif
          @foreach ($columns as $column)
          <td{!! $column['attrs'] !!}@if ($column['sortable'] && $sortMode === 'client') data-cm-data-table-sort-value="{{ json_encode($row['cells'][$column['key']] ?? null, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE) }}"@endif>{{ $row['cells'][$column['key']] ?? '' }}</td>
          @endforeach
        </tr>
        @if ($hasDetails)
        <tr class="cm-data-table__expanded-row" id="{{ $id }}-expanded-{{ $row['id'] }}"@if (!$row['expanded']) hidden@endif><td colspan="{{ $columnCount }}">{{ $detailContent }}</td></tr>
        @endif
        @endforeach
        @endif
      </tbody>
    </table>
  </div>
  @if ($pagination !== null)
  {{ $pagination }}
  @elseif ($pageCount > 1 || $pageSizeControl !== null || $totalRows !== null)
  <nav class="cm-data-table__pagination" aria-label="{{ $paginationLabel }}">
    @if ($pageSizeControl !== null)<div class="cm-data-table__page-size"><label for="{{ $id }}-page-size">{{ $rowsPerPageLabel }}</label>{{ $pageSizeControl }}</div>@endif
    @if ($paginationSummary !== null)<span class="cm-data-table__pagination-summary" aria-live="polite" data-cm-data-table-pagination-summary-template="{{ $paginationSummaryTemplate }}" data-cm-data-table-empty-pagination-summary="{{ $emptyPaginationSummaryText }}">{{ $paginationSummary }}</span>@endif
    <button class="cm-button cm-button--ghost cm-button--sm cm-data-table__page-button" type="button" aria-label="{{ $previousPageLabel }}" tabindex="0" data-cm-data-table-page-action="previous"@if ($page <= 1) disabled@endif><span class="cm-button__label">{{ $previousPageText }}</span></button>
    <span class="cm-data-table__page-summary" aria-live="polite" data-cm-data-table-page-summary-template="{{ $pageSummaryTemplate }}">{{ $pageSummary }}</span>
    <button class="cm-button cm-button--ghost cm-button--sm cm-data-table__page-button" type="button" aria-label="{{ $nextPageLabel }}" tabindex="0" data-cm-data-table-page-action="next"@if ($page >= $pageCount) disabled@endif><span class="cm-button__label">{{ $nextPageText }}</span></button>
  </nav>
  @endif
</div>
