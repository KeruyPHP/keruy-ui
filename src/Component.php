<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Component as CaelrikComponent;
use KeruyPHP\KeruyHtml\HtmlContext;
use Stringable;

/**
 * @template T of CaelrikComponent
 * @extends Node<T>
 * @mixin T
 */
abstract class Component extends Node
{
    /** @param T $component */
    public function __construct(CaelrikComponent $component)
    {
        parent::__construct($component);
    }

    /** @return class-string<T> */
    abstract protected static function nativeClass(): string;

    /** @internal */
    final public static function fromId(?string $id): static
    {
        $class = static::nativeClass();

        return new static($class::make($id));
    }

    protected static function slot(string|object|null $content): string|Stringable|null
    {
        return Content::resolve($content);
    }

    /** @return T */
    public function component(): CaelrikComponent
    {
        return $this->native;
    }

    public function render(): string
    {
        return HtmlContext::isolated($this->native->render(...));
    }
}
