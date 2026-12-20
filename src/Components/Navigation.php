<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Navigation as CaelrikNavigation;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikNavigation>
 * @mixin CaelrikNavigation
 */
final class Navigation extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikNavigation::class;
    }

    /** @param callable(Navigation): mixed $build */
    public function group(string|object $label, callable $build, string|Stringable|null $icon = null): self
    {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($label),
            static fn(CaelrikNavigation $group) => $build(new self($group)),
            $icon,
        ]);
    }

    public function item(
        string|object $label,
        string $url,
        string|object|null $badge = null,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($label),
            $url,
            self::resolveOptionalText($badge),
            $icon,
        ]);
    }
}
