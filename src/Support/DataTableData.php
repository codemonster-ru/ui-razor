<?php

declare(strict_types=1);

namespace Codemonster\Ui\Support;

use InvalidArgumentException;

final class DataTableData
{
    /**
     * @param array<mixed> $values
     * @return list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}>
     */
    public static function columns(array $values, bool $recordMode = false): array
    {
        if ($values === []) throw new InvalidArgumentException('Component prop [columns] must not be empty.');
        $columns = [];
        $seen = [];
        foreach ($values as $value) {
            $key = is_array($value) ? ($value['key'] ?? null) : null;
            $header = is_array($value) ? ($value['header'] ?? null) : null;
            if (!is_array($value)
                || !is_string($key)
                || preg_match($recordMode ? '/^[a-zA-Z][a-zA-Z0-9_.-]*$/D' : '/^[a-z][a-z0-9]*(?:-[a-z0-9]+)*$/D', $key) !== 1
                || isset($seen[$key])
                || !is_string($header)
                || trim($header) === ''
                || (isset($value['pinned']) && !in_array($value['pinned'], ['start', 'end'], true))
                || (isset($value['resizable']) && !is_bool($value['resizable']))
                || (isset($value['sortable']) && !is_bool($value['sortable']))
                || (isset($value['align']) && !in_array($value['align'], ['start', 'center', 'end'], true))) {
                throw new InvalidArgumentException('Component prop [columns] contains an invalid DataTable column.');
            }
            $seen[$key] = true;
            $columns[] = [
                'key' => $key,
                'header' => $header,
                'sortable' => $value['sortable'] ?? false,
                'align' => $value['align'] ?? 'start',
                'pin' => $value['pinned'] ?? null,
                'min' => self::length($value['minWidth'] ?? null),
                'max' => self::length($value['maxWidth'] ?? null),
                'resize' => $value['resizable'] ?? true,
            ];
        }
        return $columns;
    }

    /**
     * @param array<mixed>|null $keys
     * @param list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}> $columns
     * @return list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}>
     */
    public static function visibleColumns(?array $keys, array $columns): array
    {
        if ($keys === null) return $columns;
        if ($keys === []) {
            throw new InvalidArgumentException('Component prop [visible-column-keys] must not be empty.');
        }
        $columnsByKey = [];
        foreach ($columns as $column) $columnsByKey[$column['key']] = $column;
        $visible = [];
        foreach ($keys as $key) {
            if (!is_string($key) || !isset($columnsByKey[$key]) || isset($visible[$key])) {
                throw new InvalidArgumentException('Component prop [visible-column-keys] contains an invalid column key.');
            }
            $visible[$key] = $columnsByKey[$key];
        }
        return array_values($visible);
    }

    /**
     * @param array<mixed> $values
     * @param list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}> $columns
     * @return list<array{id: string, cells: array<string, string|int|float|bool|null>, selectable: bool, sourceIndex: ?int}>
     */
    public static function rows(array $values, array $columns, ?string $rowKey = null): array
    {
        $columnKeys = array_fill_keys(array_column($columns, 'key'), true);
        $rows = [];
        $seen = [];
        foreach (array_values($values) as $index => $value) {
            $id = is_array($value) ? ($value['id'] ?? null) : null;
            $rawCells = is_array($value) ? ($value['cells'] ?? null) : null;
            if ($rowKey !== null && is_array($value)) {
                $identity = self::path($value, $rowKey);
                $id = is_string($identity) || is_int($identity) || (is_float($identity) && is_finite($identity)) ? (string) $identity : (string) $index;
                $rawCells = [];
                foreach ($columns as $column) {
                    $rawCells[$column['key']] = self::path($value, $column['key']);
                }
            }
            if (!is_array($value) || !is_string($id)
                || preg_match($rowKey === null ? '/^[a-z][a-z0-9]*(?:-[a-z0-9]+)*$/D' : '/^[a-zA-Z0-9][a-zA-Z0-9_.-]*$/D', $id) !== 1
                || isset($seen[$id]) || !is_array($rawCells)
                || (array_key_exists('selectable', $value) && !is_bool($value['selectable']))) {
                throw new InvalidArgumentException('Component prop [rows] contains an invalid DataTable row.');
            }
            $cells = [];
            foreach ($rawCells as $key => $cell) {
                if (!is_string($key) || !isset($columnKeys[$key])
                    || ($cell !== null && !is_string($cell) && !is_int($cell)
                        && !($rowKey !== null && is_bool($cell)) && (!is_float($cell) || !is_finite($cell)))) {
                    throw new InvalidArgumentException('Component prop [rows] contains an invalid DataTable cell.');
                }
                $cells[$key] = $cell;
            }
            $seen[$id] = true;
            $rows[] = ['id' => $id, 'cells' => $cells, 'selectable' => $value['selectable'] ?? true, 'sourceIndex' => $rowKey === null ? null : $index];
        }
        return $rows;
    }

    public static function length(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            throw new InvalidArgumentException('Expected a column width.');
        }

        return CssValue::length($value);
    }

    /** @param array<mixed> $record */
    private static function path(array $record, string $key): mixed
    {
        $current = $record;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return null;
            }
            $current = $current[$segment];
        }

        return $current;
    }

    /**
     * @param array<mixed> $values
     * @param list<array{id: string, cells: array<string, string|int|float|bool|null>, selectable: bool, sourceIndex: ?int}> $rows
     * @return list<string>
     */
    public static function selectedIds(array $values, array $rows): array
    {
        $rowIds = array_fill_keys(array_column($rows, 'id'), true);
        $selected = [];
        foreach ($values as $value) {
            if (!is_string($value) || !isset($rowIds[$value]) || in_array($value, $selected, true)) {
                throw new InvalidArgumentException('Component prop [selected-row-ids] contains an invalid row id.');
            }
            $selected[] = $value;
        }
        return $selected;
    }

    /**
     * @param array<mixed>|null $value
     * @param list<array{key: string, header: string, sortable: bool, align: string, pin: ?string, min: ?string, max: ?string, resize: bool}> $columns
     * @return array{key: string, direction: 'ascending'|'descending'}|null
     */
    public static function sort(?array $value, array $columns): ?array
    {
        if ($value === null) return null;
        $sortable = [];
        foreach ($columns as $column) if ($column['sortable']) $sortable[$column['key']] = true;
        if (!is_string($value['key'] ?? null) || !isset($sortable[$value['key']])
            || !in_array($value['direction'] ?? null, ['ascending', 'descending'], true)) {
            throw new InvalidArgumentException('Component prop [sort] must identify a sortable DataTable column.');
        }
        /** @var 'ascending'|'descending' $direction */
        $direction = $value['direction'];
        return ['key' => $value['key'], 'direction' => $direction];
    }

    /**
     * @param array<mixed> $values
     * @return list<int>
     */
    public static function pageSizes(array $values, int $pageSize): array
    {
        $options = [];
        foreach ($values as $value) {
            if (!is_int($value) || $value < 1 || in_array($value, $options, true)) {
                throw new InvalidArgumentException('Component prop [page-size-options] must contain unique positive integers.');
            }
            $options[] = $value;
        }
        if ($options !== [] && !in_array($pageSize, $options, true)) {
            throw new InvalidArgumentException('Component prop [page-size-options] must contain [page-size].');
        }
        return $options;
    }

}
