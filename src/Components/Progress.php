<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Progress as CaelrikProgress;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikProgress>
 * @mixin CaelrikProgress
 */
final class Progress extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikProgress::class;
    }

    public function label(string|object $label, bool $visible = true): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $visible]);
    }
}
