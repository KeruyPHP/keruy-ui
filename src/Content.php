<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Component as CaelrikComponent;
use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Support\Icon;
use Caelrik\Ui\Support\RawHtml;
use Closure;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlNode;
use KeruyPHP\KeruyHtml\TextValue;
use Stringable;

/** @internal */
final class Content
{
    public static function resolve(string|object|null $content): string|Stringable|null
    {
        return match (true) {
            $content instanceof Closure => new HtmlFragment($content),
            $content === null,
                $content instanceof HtmlNode,
                $content instanceof CaelrikComponent,
                $content instanceof CaelrikAction,
                $content instanceof Icon,
                $content instanceof RawHtml => $content,
            default => TextValue::resolve($content),
        };
    }
}
