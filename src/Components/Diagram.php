<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Diagram as CaelrikDiagram;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikDiagram>
 * @mixin CaelrikDiagram
 */
final class Diagram extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikDiagram::class;
    }

    public function edge(string $from, string $to, string|object|null $label = null): self
    {
        return $this->forward(__FUNCTION__, [$from, $to, self::resolveOptionalText($label)]);
    }

    public function node(
        string $id,
        string|object $text,
        string $shape = 'box',
        ?string $color = null,
        ?string $url = null,
    ): self {
        return $this->forward(__FUNCTION__, [$id, TextValue::resolve($text), $shape, $color, $url]);
    }
}
