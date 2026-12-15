<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Component as CaelrikComponent;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlNode;

/** @template T of CaelrikComponent */
class Component implements HtmlNode
{
    /** @param T $component */
    public function __construct(protected readonly CaelrikComponent $component)
    {
    }

    public function __call(string $method, array $arguments): mixed
    {
        $result = $this->component->$method(...$arguments);

        return $result === $this->component ? $this : $result;
    }

    public function __toString(): string
    {
        return $this->render();
    }

    /** @return T */
    public function component(): CaelrikComponent
    {
        return $this->component;
    }

    public function render(): string
    {
        return HtmlContext::isolated($this->component->render(...));
    }
}
