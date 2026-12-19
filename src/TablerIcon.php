<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use KeruyPHP\KeruyHtml\HtmlNode;
use KeruyPHP\KeruyTablerIcon\TablerIcon as InlineTablerIcon;
use KeruyPHP\KeruyTablerIcon\TablerIconName;

final readonly class TablerIcon implements HtmlNode
{
    private function __construct(private InlineTablerIcon $icon)
    {
    }

    public static function from(?TablerIconName $icon): ?self
    {
        return $icon === null ? null : self::make($icon);
    }

    public static function make(TablerIconName $name): self
    {
        return new self(InlineTablerIcon::make($name));
    }

    public function __toString(): string
    {
        return (string)$this->icon;
    }
}
