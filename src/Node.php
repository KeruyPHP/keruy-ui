<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Component as CaelrikComponent;
use Caelrik\Ui\Components\Action as CaelrikAction;
use Closure;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlElement;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlNode;
use KeruyPHP\KeruyHtml\TextValue;
use LogicException;
use WeakMap;

/** @template T of CaelrikComponent|CaelrikAction */
abstract class Node implements HtmlNode
{
    /** @var WeakMap<HtmlElement, WeakMap<object, self>> */
    private static WeakMap $mounted;
    private bool $nested = false;
    /** @var list<object>|null Children awaiting successful configuration. */
    private ?array $pending = null;

    /** @param T $native */
    protected function __construct(protected readonly CaelrikComponent|CaelrikAction $native)
    {
    }

    final public static function fragment(mixed ...$children): HtmlFragment
    {
        $native = [];
        foreach ($children as $key => $child) {
            if ($child instanceof self) {
                $native[] = $child->native;
                $children[$key] = clone $child;
                $children[$key]->nested = false;
            }
        }

        $fragment = new HtmlFragment(...$children);
        HtmlContext::current()?->append($fragment);
        self::adopt($native);

        return $fragment;
    }

    // A fragment needs a renderable node after its automatic sibling is hidden.

    /**
     * @param Closure(): N $factory
     * @param (Closure(N): mixed)|null $configure
     * @return N
     * @internal
     * @template N of self
     */
    final public static function mount(Closure $factory, ?Closure $configure): self
    {
        $node = HtmlContext::mount(static function () use ($factory, $configure): self {
            $node = $factory();
            $node->pending = [];
            $configure?->__invoke($node);

            return $node;
        });

        self::adopt($node->pending);
        $node->pending = null;
        $parent = HtmlContext::current();
        if ($parent !== null) {
            self::siblings($parent)[$node->native] = $node;
        }

        return $node;
    }

    final protected static function resolveOptionalText(string|object|null $text): ?string
    {
        return $text === null ? null : TextValue::resolve($text);
    }

    private static function adopt(array $children): void
    {
        $parent = HtmlContext::current();
        if ($parent === null || $children === []) {
            return;
        }
        $siblings = self::siblings($parent);
        foreach ($children as $child) {
            if (isset($siblings[$child])) {
                $siblings[$child]->nested = true;
            }
        }
    }

    /**
     * @param HtmlElement $parent
     * @return WeakMap<object, self>
     */
    private static function siblings(HtmlElement $parent): WeakMap
    {
        self::$mounted ??= new WeakMap();

        return self::$mounted[$parent] ??= new WeakMap();
    }

    // PHP evaluates child factories first. Only suppress their mounts in the same HTML parent.

    final public function __call(string $method, array $arguments): mixed
    {
        return $this->forward($method, $arguments);
    }

    final public function __toString(): string
    {
        return $this->nested ? '' : HtmlContext::isolated($this->native->render(...));
    }

    final protected function forward(string $method, array $arguments): mixed
    {
        $children = [];
        foreach ($arguments as $key => $argument) {
            if ($argument instanceof self) {
                $argument = $argument->native;
                $arguments[$key] = $argument;
            }
            if ($argument === $this->native) {
                throw new LogicException('A UI node cannot contain itself.');
            }
            if ($argument instanceof CaelrikComponent || $argument instanceof CaelrikAction) {
                $children[] = $argument;
            }
        }

        $result = $this->native->$method(...$arguments);
        if ($this->pending !== null) {
            array_push($this->pending, ...$children);
        } else {
            self::adopt($children);
        }

        return $result === $this->native ? $this : $result;
    }
}
