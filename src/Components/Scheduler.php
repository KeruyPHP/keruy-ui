<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Scheduler as CaelrikScheduler;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikScheduler>
 * @mixin CaelrikScheduler
 */
final class Scheduler extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikScheduler::class;
    }

    public function title(string|object $title): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($title)]);
    }
}
