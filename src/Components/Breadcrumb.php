<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Breadcrumb as CaelrikBreadcrumb;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikBreadcrumb>
 * @mixin CaelrikBreadcrumb
 */
final class Breadcrumb extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikBreadcrumb::class;
    }

    public function item(string|object $label, ?string $url = null, string|Stringable|null $icon = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $url, $icon]);
    }
}
