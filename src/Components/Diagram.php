<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Diagram as CaelrikDiagram;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikDiagram>
 * @mixin CaelrikDiagram
 */
final class Diagram extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikDiagram::class;
    }
}
