<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\SplitButton as CaelrikSplitButton;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikSplitButton>
 * @mixin CaelrikSplitButton
 */
final class SplitButton extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikSplitButton::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }

    public function link(
        string|object $label,
        string $url,
        bool $disabled = false,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $url, $disabled, $icon]);
    }

    public function main(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }
}
