<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Card as CaelrikCard;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikCard>
 * @mixin CaelrikCard
 */
final class Card extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikCard::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function body(string|object|null $body): self
    {
        return $this->forward(__FUNCTION__, [self::slot($body)]);
    }

    public function footer(string|object|null $footer, ?string $color = null, bool $solid = false): self
    {
        return $this->forward(__FUNCTION__, [self::slot($footer), $color, $solid]);
    }

    public function image(?string $url, string|object $alt = ''): self
    {
        return $this->forward(__FUNCTION__, [$url, TextValue::resolve($alt)]);
    }

    public function subtitle(string|object|null $subtitle): self
    {
        return $this->forward(__FUNCTION__, [self::resolveOptionalText($subtitle)]);
    }

    public function text(string|object|null $text): self
    {
        return $this->forward(__FUNCTION__, [self::resolveOptionalText($text)]);
    }

    public function title(string|object $title, int $level = 3): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($title), $level]);
    }
}
