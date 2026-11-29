<?php

declare(strict_types=1);

namespace Codemonster\Ui\Components;

use Codemonster\Razor\Components\ComponentRenderContext;
use Codemonster\Razor\Components\Contracts\ComponentInterface;
use Codemonster\Razor\Components\RenderedHtml;
use Codemonster\Ui\Support\AttributeBag;
use Codemonster\Ui\Support\ClassBuilder;
use Codemonster\Ui\Support\DatePickerCalendar;
use Codemonster\Ui\Support\DomId;
use Codemonster\Ui\Support\PropBag;
use Codemonster\View\EngineInterface;
use InvalidArgumentException;

final readonly class CmDatePicker implements ComponentInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public function render(ComponentRenderContext $context): RenderedHtml
    {
        $props = new PropBag($context->props());
        $id = DomId::required($props->string('id'));
        $multiple = $props->bool('multiple');
        $range = $props->bool('range');
        $month = $props->bool('month-picker');
        $year = $props->bool('year-picker');
        $time = $props->bool('show-time');
        if (($multiple && $range) || ($month && $year) || (($month || $year) && $time)) {
            throw new InvalidArgumentException('Incompatible DatePicker modes.');
        }
        $mode = $range ? 'range' : ($multiple ? 'multiple' : 'single');
        $precision = $month ? 'month' : ($year ? 'year' : 'day');
        $values = $mode === 'single' ? [$props->string('value')] : $props->array('value');
        $min = $props->nullableString('min');
        $max = $props->nullableString('max');
        foreach ([...$values, $min ?? '', $max ?? ''] as $date) {
            if (!is_string($date) || !DatePickerCalendar::valid($date, $precision, $time)) {
                throw new InvalidArgumentException('DatePicker value or bound does not match its precision.');
            }
        }
        $dates = [];
        foreach ($values as $date) {
            if (is_string($date) && $date !== '' && !in_array($date, $dates, true)) {
                $dates[] = $date;
            }
        }
        $values = $dates;
        if ($range && count($values) > 2) {
            throw new InvalidArgumentException('A date range accepts at most two endpoints.');
        }
        if ($range) {
            sort($values);
        }
        if ($min !== null && $max !== null && $min !== '' && $max !== '' && $min > $max) {
            throw new InvalidArgumentException('DatePicker bounds are out of order.');
        }

        $placeholder = $props->nullableString('placeholder');
        $size = $props->oneOf('size', ['sm', 'md', 'lg'], 'md');
        $invalid = $props->bool('invalid');
        $disabled = $props->bool('disabled');
        $readonly = $props->bool('readonly');
        $required = $props->bool('required');
        $clearable = $props->bool('clearable');
        $clearLabel = $props->string('clear-label', 'Clear date');
        $placement = $props->oneOf('placement', ['bottom-start', 'bottom-end'], 'bottom-start');
        $portal = $props->nullableString('teleport-to');
        $inline = $props->bool('disable-teleport');
        if ($portal !== null && $portal !== 'body' && preg_match('/^#[a-zA-Z][a-zA-Z0-9_-]*$/D', $portal) !== 1) {
            throw new InvalidArgumentException('DatePicker portal must be body or an HTML identifier selector.');
        }
        $minuteStep = $props->positiveInt('minute-step', 1);
        if ($minuteStep > 60) {
            throw new InvalidArgumentException('DatePicker minute step must be at most 60.');
        }
        $locale = $props->nullableString('locale');
        $format = $props->nullableString('display-format');
        $firstDay = $props->nullableNonNegativeInt('first-day-of-week');
        if ($firstDay !== null && $firstDay > 6) {
            throw new InvalidArgumentException('DatePicker first day of week must be in the range 0 through 6.');
        }
        $period = match ($precision) {
            'month' => 'year',
            'year' => 'decade',
            default => 'month',
        };
        $previous = $props->string('previous-month-label', 'Previous ' . $period);
        $next = $props->string('next-month-label', 'Next ' . $period);
        $calendarLabel = $props->string('calendar-label', 'Choose date');
        $timeLabel = $props->string('time-label', 'Time');
        $hourLabel = $props->string('hour-label', 'Hour');
        $minuteLabel = $props->string('minute-label', 'Minute');
        $attributes = new AttributeBag($props->remaining());
        $name = $attributes->text('name');
        $form = $attributes->text('form');
        $classes = (new ClassBuilder())->add('cm-date-picker', "cm-date-picker--{$size}", $attributes->text('class'))
            ->addWhen($invalid, 'cm-date-picker--invalid')
            ->addWhen($values === [], 'cm-date-picker--placeholder')->value();
        $state = new AttributeBag([
            'aria-invalid' => $invalid ? 'true' : null,
            'aria-required' => $required ? 'true' : null,
            'aria-readonly' => $readonly ? 'true' : null,
            'disabled' => $disabled,
            'data-cm-min' => $min,
            'data-cm-max' => $max,
            'data-cm-placeholder' => $placeholder,
            'data-cm-filled' => $values === [] ? null : 'true',
            'data-cm-date-picker-mode' => $mode === 'single' ? null : $mode,
            'data-cm-date-picker-name' => $mode === 'single' ? null : $name,
            'data-cm-date-picker-precision' => $precision === 'day' ? null : $precision,
            'data-cm-date-picker-show-time' => $time ? 'true' : null,
            'data-cm-date-picker-minute-step' => $time && $minuteStep !== 1 ? $minuteStep : null,
            'data-cm-date-picker-placement' => $placement === 'bottom-end' ? $placement : null,
            'data-cm-date-picker-teleport-to' => $inline ? null : $portal,
            'data-cm-locale' => $locale,
            'data-cm-display-format' => $format,
            'data-cm-first-day-of-week' => $firstDay,
        ]);
        $display = array_map(
            static fn (string $value): string => DatePickerCalendar::display($value, $precision, $time, $format, $locale),
            $values,
        );
        $owned = [
            'class', 'id', 'name', 'form', 'value', 'disabled', 'required', 'role', 'aria-invalid', 'aria-required',
            'aria-readonly', 'aria-expanded', 'aria-haspopup', 'aria-controls', 'data-cm-filled', 'data-cm-min',
            'data-cm-max', 'data-cm-placeholder', 'data-cm-locale', 'data-cm-display-format', 'data-cm-first-day-of-week',
            'data-cm-date-picker-mode', 'data-cm-date-picker-name', 'data-cm-date-picker-precision',
            'data-cm-date-picker-show-time', 'data-cm-date-picker-minute-step', 'data-cm-date-picker-placement',
            'data-cm-date-picker-teleport-to',
        ];

        return RenderedHtml::fromTrustedString(rtrim($this->views->render('components.date-picker', [
            'id' => $id,
            'calendarId' => $id . '-calendar',
            'values' => $mode === 'single' && $values === [] ? [''] : $values,
            'filled' => $values !== [],
            'display' => $display === [] ? $placeholder : implode($range ? ' – ' : '; ', $display),
            'name' => $name,
            'form' => (new AttributeBag(['form' => $form]))->render(),
            'disabled' => $disabled,
            'hasClear' => $clearable && !$disabled && !$readonly,
            'clearLabel' => $clearLabel,
            'previousLabel' => $previous,
            'nextLabel' => $next,
            'calendarLabel' => $calendarLabel,
            'period' => $precision !== 'day',
            'multi' => $mode !== 'single',
            'weekdays' => DatePickerCalendar::weekdays($firstDay ?? 0, $locale),
            'time' => $time,
            'timeLabel' => $timeLabel,
            'hourLabel' => $hourLabel,
            'minuteLabel' => $minuteLabel,
            'classes' => $classes,
            'attributes' => $state->render() . $attributes->without($owned)->render(),
        ]), "\r\n"));
    }
}
