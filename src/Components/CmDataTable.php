<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\DataTableData;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final readonly class CmDataTable implements ComponentInterface
{
    public function __construct(private EngineInterface $views) {}

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = $props->string('id');
        if (preg_match('/^[a-z][a-z0-9]*(?:-[a-z0-9]+)*$/D', $id) !== 1) {
            throw new InvalidArgumentException('Component prop [id] must use lowercase kebab-case.');
        }
        $rowKey = $props->nullableString('row-key');
        $columns = DataTableData::columns($props->array('columns'), $rowKey !== null);
        $rows = DataTableData::rows($props->array('rows'), $columns, $rowKey);
        $sortMode = $props->oneOf('sorting-mode', ['manual', 'client'], 'manual');
        $resizable = $props->bool('resizable-columns');
        $widths = $props->array('column-widths', $props->array('default-column-widths'));
        $resizeLabel = $props->string('resize-column-label-template', 'Resize {column} column');
        $visibleColumns = DataTableData::visibleColumns($props->nullableArray('visible-column-keys'), $columns);
        $caption = $props->string('caption');
        $headers = $this->columnPresentation($visibleColumns, $widths, $resizable, $sortMode === 'client', $resizeLabel);
        $density = $props->oneOf('density', ['default', 'compact'], 'default');
        $striped = $props->bool('striped');
        $columnDividers = $props->bool('column-dividers');
        $stickyHeader = $props->bool('sticky-header');
        $selectable = $props->bool('selectable');
        $selected = DataTableData::selectedIds($props->array('selected-row-ids'), $rows);
        $details = $context->hasSlot('expandedRow');
        $expandedIds = DataTableData::selectedIds($props->array('expanded-row-keys', $props->array('default-expanded-row-keys')), $rows);
        $sort = DataTableData::sort($props->nullableArray('sort'), $columns);
        $page = $props->positiveInt('page', 1);
        $pageCount = $props->positiveInt('page-count', 1);
        $pageSize = $props->positiveInt('page-size', 10);
        $pageSizeOptions = DataTableData::pageSizes($props->array('page-size-options'), $pageSize);
        $totalRows = $props->nullableNonNegativeInt('total-rows');
        if ($totalRows !== null) $pageCount = max(1, (int) ceil($totalRows / $pageSize));
        if ($page > $pageCount) throw new InvalidArgumentException('Component prop [page] must not exceed [page-count].');
        $loading = $props->bool('loading');
        $error = $props->bool('error');
        $emptyText = $props->string('empty-text', 'No data');
        $loadingText = $props->string('loading-text', 'Loading...');
        $errorText = $props->string('error-text', 'Failed to load data');
        $paginationLabel = $props->string('pagination-label', 'Table pagination');
        $rowsPerPageLabel = $props->string('rows-per-page-label', 'Rows per page');
        $pageSummaryTemplate = $props->string('page-summary-template', 'Page {page} of {pageCount}');
        $paginationSummaryTemplate = $props->string('pagination-summary-template', '{firstRow}-{lastRow} of {totalRows}');
        $emptyPaginationSummaryText = $props->string('empty-pagination-summary-text', '0 rows');
        $previousPageText = $props->string('previous-page-text', 'Previous');
        $nextPageText = $props->string('next-page-text', 'Next');
        $previousPageLabel = $props->string('previous-page-label', 'Previous page');
        $nextPageLabel = $props->string('next-page-label', 'Next page');
        $selectAllLabel = $props->string('select-all-label', 'Select all rows');
        $selectRowLabelTemplate = $props->string('select-row-label-template', 'Select {row}');
        $sortAscendingLabelTemplate = $props->string('sort-ascending-label-template', 'Sort {column} ascending');
        $sortDescendingLabelTemplate = $props->string('sort-descending-label-template', 'Sort {column} descending');
        $clearSortLabelTemplate = $props->string('clear-sort-label-template', 'Clear sorting for {column}');
        foreach ([$emptyText, $loadingText, $errorText, $paginationLabel, $rowsPerPageLabel, $emptyPaginationSummaryText, $previousPageText, $nextPageText, $previousPageLabel, $nextPageLabel, $selectAllLabel] as $label) {
            if (trim($label) === '') throw new InvalidArgumentException('DataTable labels must be non-empty strings.');
        }
        $this->requirePlaceholders($pageSummaryTemplate, ['{page}', '{pageCount}'], 'page-summary-template');
        $this->requirePlaceholders($paginationSummaryTemplate, ['{firstRow}', '{lastRow}', '{totalRows}'], 'pagination-summary-template');
        $this->requirePlaceholders($selectRowLabelTemplate, ['{row}'], 'select-row-label-template');
        $this->requirePlaceholders($sortAscendingLabelTemplate, ['{column}'], 'sort-ascending-label-template');
        $this->requirePlaceholders($sortDescendingLabelTemplate, ['{column}'], 'sort-descending-label-template');
        $this->requirePlaceholders($clearSortLabelTemplate, ['{column}'], 'clear-sort-label-template');
        $pageSummary = strtr($pageSummaryTemplate, ['{page}' => (string) $page, '{pageCount}' => (string) $pageCount]);
        $paginationSummary = $totalRows === null ? null : ($totalRows === 0 ? $emptyPaginationSummaryText : strtr(
            $paginationSummaryTemplate,
            ['{firstRow}' => (string) (($page - 1) * $pageSize + 1), '{lastRow}' => (string) min($page * $pageSize, $totalRows), '{totalRows}' => (string) $totalRows],
        ));
        $renderRows = array_map(static fn (array $row): array => [
            ...$row, 'selected' => in_array($row['id'], $selected, true),
            'expanded' => in_array($row['id'], $expandedIds, true),
        ], $rows);
        $selectableRows = array_filter($renderRows, static fn (array $row): bool => $row['selectable']);
        $selectedSelectableRows = array_filter($selectableRows, static fn (array $row): bool => $row['selected']);
        $attributes = new AttributeBag($props->remaining());
        $classes = (new ClassBuilder())->add('cm-data-table')
            ->addWhen($density === 'compact', 'cm-data-table--compact')->addWhen($striped, 'cm-data-table--striped')
            ->addWhen($columnDividers, 'cm-data-table--column-dividers')->addWhen($stickyHeader, 'cm-data-table--sticky-header')
            ->add($this->className($attributes))->value();
        $stateText = $loading ? $loadingText : ($error ? $errorText : ($rows === [] ? $emptyText : null));

        $pageSizeControl = $pageSizeOptions === [] ? null : (new CmSelect($this->views))->render(new ComponentRenderContext([
            'id' => $id . '-page-size', 'size' => 'sm', 'value' => (string) $pageSize,
            'options' => array_map(static fn (int $option): array => ['value' => (string) $option, 'label' => (string) $option], $pageSizeOptions),
            'tabindex' => 0, 'data-cm-data-table-page-size-control' => '', 'teleport-to' => 'body',
        ], []));
        $icons = [];
        $iconRenderer = new CmIcon($this->views);
        foreach (['none' => 'sortNeutral', 'ascending' => 'sortAscending', 'descending' => 'sortDescending'] as $direction => $icon) {
            $icons[] = $iconRenderer->render(new ComponentRenderContext(['icon' => $icon, 'data-cm-sort-icon' => $direction], []));
        }
        $expandIcon = $details ? $iconRenderer->render(new ComponentRenderContext(['icon' => 'chevronDown'], [])) : null;
        $pagination = $context->hasSlot('pagination') ? $context->slot('pagination') : null;

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.data-table', [
            'id' => $id, 'columns' => $headers, 'rows' => $renderRows, 'caption' => $caption,
            'sortIcons' => $icons, 'sortMode' => $sortMode, 'resizable' => $resizable,
            'hasDetails' => $details, 'detailContent' => $context->slot('expandedRow'), 'expandIcon' => $expandIcon,
            'pageSizeControl' => $pageSizeControl, 'pagination' => $pagination,
            'selectable' => $selectable, 'selected' => $selected, 'sort' => $sort, 'page' => $page,
            'pageCount' => $pageCount, 'paginationLabel' => $paginationLabel,
            'pageSize' => $pageSize, 'pageSizeOptions' => $pageSizeOptions, 'rowsPerPageLabel' => $rowsPerPageLabel,
            'totalRows' => $totalRows, 'pageSummaryTemplate' => $pageSummaryTemplate, 'pageSummary' => $pageSummary,
            'paginationSummaryTemplate' => $paginationSummaryTemplate, 'paginationSummary' => $paginationSummary,
            'emptyPaginationSummaryText' => $emptyPaginationSummaryText,
            'previousPageText' => $previousPageText, 'nextPageText' => $nextPageText,
            'previousPageLabel' => $previousPageLabel, 'nextPageLabel' => $nextPageLabel,
            'selectAllLabel' => $selectAllLabel, 'selectRowLabelTemplate' => $selectRowLabelTemplate,
            'sortAscendingLabelTemplate' => $sortAscendingLabelTemplate,
            'sortDescendingLabelTemplate' => $sortDescendingLabelTemplate,
            'clearSortLabelTemplate' => $clearSortLabelTemplate,
            'classes' => $classes, 'stateText' => $stateText,
            'selectableRowCount' => count($selectableRows),
            'selectedSelectableRowCount' => count($selectedSelectableRows),
            'columnCount' => count($visibleColumns) + ($selectable ? 1 : 0) + ($details ? 1 : 0),
            'attributes' => $attributes->without(['class', 'id', 'data-cm-controller', 'data-cm-data-table-sort-key',
                'data-cm-data-table-sort-direction', 'data-cm-data-table-sort-mode', 'data-cm-data-table-page', 'data-cm-data-table-page-count',
                'data-cm-data-table-page-size', 'data-cm-data-table-total-rows', 'data-cm-data-table-selected-count'])->render(),
        ]), "\r\n"));
    }

    /**
     * @param list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}> $visible
     * @param array<mixed> $widths
     * @return list<array{key: string, header: string, sortable: bool, attrs: string, resizeLabel: ?string}>
     */
    private function columnPresentation(array $visible, array $widths, bool $resizable, bool $clientSort, string $resizeLabel): array
    {
        $pins = ['start' => [], 'none' => [], 'end' => []];
        foreach ($visible as $column) {
            $pins[$column['pin'] ?? 'none'][] = $column;
        }
        $columns = [...$pins['start'], ...$pins['none'], ...$pins['end']];
        $out = [];
        foreach ($columns as $index => $column) {
            $width = DataTableData::length($widths[$column['key']] ?? null);
            $styles = [];
            foreach (['inline-size' => $width, 'min-inline-size' => $column['min'], 'max-inline-size' => $column['max']] as $property => $value) {
                if ($value !== null) {
                    $styles[] = $property . ':' . $value;
                }
            }
            $attr = (new AttributeBag([
                'class' => $column['align'] === 'start' ? null : 'cm-data-table__cell--' . $column['align'],
                'data-cm-data-table-column' => $resizable || $column['pin'] !== null || ($clientSort && $column['sortable']) ? $column['key'] : null,
                'data-cm-data-table-pin' => $column['pin'],
            ]))->render();
            if ($styles !== []) {
                $attr .= ' style="' . implode(';', $styles) . ';"';
            }
            $out[] = [
                'key' => $column['key'], 'header' => $column['header'], 'sortable' => $column['sortable'],
                'attrs' => $attr,
                'resizeLabel' => $resizable && $column['resize'] && ($columns[$index + 1]['resize'] ?? false)
                    ? strtr($resizeLabel, ['{column}' => $column['header']]) : null,
            ];
        }

        return $out;
    }

    /** @param non-empty-list<string> $placeholders */
    private function requirePlaceholders(string $template, array $placeholders, string $prop): void
    {
        foreach ($placeholders as $placeholder) {
            if (!str_contains($template, $placeholder)) {
                throw new InvalidArgumentException("Component prop [{$prop}] must contain " . implode(', ', $placeholders) . '.');
            }
        }
    }

    private function className(AttributeBag $attributes): ?string
    {
        $class = $attributes->get('class');
        if ($class === null || is_string($class)) return $class;
        throw new InvalidArgumentException('Component attribute [class] must be a string.');
    }
}
