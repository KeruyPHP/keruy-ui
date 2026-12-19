<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Card as CaelrikCard;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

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

    public function body(string|Stringable|Closure|null $body): self
    {
        return $this->forward(__FUNCTION__, [self::slot($body)]);
    }

    public function footer(string|Stringable|Closure|null $footer, ?string $color = null, bool $solid = false): self
    {
        return $this->forward(__FUNCTION__, [self::slot($footer), $color, $solid]);
    }
}
