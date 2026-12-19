<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Modal as CaelrikModal;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikModal>
 * @mixin CaelrikModal
 */
final class Modal extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikModal::class;
    }

    public function body(string|Stringable|Closure $body): self
    {
        return $this->forward(__FUNCTION__, [self::slot($body)]);
    }
}
