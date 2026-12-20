<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Avatar as CaelrikAvatar;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikAvatar>
 * @mixin CaelrikAvatar
 */
final class Avatar extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikAvatar::class;
    }

    public function person(string|object $name): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($name)]);
    }
}
