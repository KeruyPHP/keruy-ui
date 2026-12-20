<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\SplitButton as CaelrikSplitButton;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikSplitButton>
 * @mixin CaelrikSplitButton
 */
final class SplitButton extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikSplitButton::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }

    public function main(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }
}
