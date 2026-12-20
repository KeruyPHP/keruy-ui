<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Stat as CaelrikStat;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Component<CaelrikStat>
 * @mixin CaelrikStat
 */
final class Stat extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikStat::class;
    }

    public function description(string|object $description): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($description)]);
    }

    public function tablerIcon(?TablerIconName $icon, string $position = 'label'): self
    {
        $this->native->icon(TablerIcon::from($icon), $position);

        return $this;
    }

    public function trend(float $change, string|object $text = '', string|object $suffix = '%'): self
    {
        return $this->forward(__FUNCTION__, [$change, TextValue::resolve($text), TextValue::resolve($suffix)]);
    }

    public function value(string|int|float|object $value, bool $inline = false): self
    {
        return $this->forward(__FUNCTION__, [is_object($value) ? TextValue::resolve($value) : $value, $inline]);
    }
}
