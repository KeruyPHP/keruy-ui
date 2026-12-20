<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\TaskBoard as CaelrikTaskBoard;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTaskBoard>
 * @mixin CaelrikTaskBoard
 */
final class TaskBoard extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTaskBoard::class;
    }
}
