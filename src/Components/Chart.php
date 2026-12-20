<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Chart as CaelrikChart;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikChart>
 * @mixin CaelrikChart
 */
final class Chart extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikChart::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function dataset(string|object $label, array $data, array $options = []): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $data, $options]);
    }

    /** @param array<string, string|object> $periods */
    public function periods(
        array $periods,
        ?string $default = null,
        string $name = 'period',
        string|object $label = 'Period',
        string $display = 'buttons',
    ): self {
        return $this->forward(__FUNCTION__, [
            self::resolveLabels($periods),
            $default,
            $name,
            TextValue::resolve($label),
            $display,
        ]);
    }

    public function title(string|object $title, bool $visible = true): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($title), $visible]);
    }
}
