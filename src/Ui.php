<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Component as CaelrikComponent;
use Caelrik\Ui\Components\Chart;
use Caelrik\Ui\Components\Form;
use Caelrik\Ui\Components\Grid;
use Caelrik\Ui\Components\Modal as CaelrikModal;
use Caelrik\Ui\Components\Tabs as CaelrikTabs;
use Closure;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyUi\Components\Modal;
use KeruyPHP\KeruyUi\Components\Tabs;

final class Ui
{
    /**
     * @param string|null $id
     * @param (Closure(Chart): mixed)|null $configure
     * @return Component<Chart>
     */
    public static function chart(?string $id = null, ?Closure $configure = null): Component
    {
        return self::make(Chart::class, $id, $configure);
    }

    /**
     * @param string|null $id
     * @param (Closure(Form): mixed)|null $configure
     * @return Component<Form>
     */
    public static function form(?string $id = null, ?Closure $configure = null): Component
    {
        return self::make(Form::class, $id, $configure);
    }

    public static function fragment(mixed ...$children): HtmlFragment
    {
        return new HtmlFragment(...$children);
    }

    /**
     * @param string|null $id
     * @param (Closure(Grid): mixed)|null $configure
     * @return Component<Grid>
     */
    public static function grid(?string $id = null, ?Closure $configure = null): Component
    {
        return self::make(Grid::class, $id, $configure);
    }

    /**
     * @template T of CaelrikComponent
     * @param class-string<T> $class
     * @param string|null $id
     * @param (Closure(T): mixed)|null $configure
     * @return Component<T>
     */
    public static function make(string $class, ?string $id = null, ?Closure $configure = null): Component
    {
        return self::mount(static function () use ($class, $id, $configure): Component {
            $component = $class::make($id);
            $configure?->__invoke($component);

            return new Component($component);
        });
    }

    /**
     * @param string|null $id
     * @param (Closure(Modal): mixed)|null $configure
     * @return Modal
     */
    public static function modal(?string $id = null, ?Closure $configure = null): Modal
    {
        return self::mount(static function () use ($id, $configure): Modal {
            $modal = new Modal(CaelrikModal::make($id));
            $configure?->__invoke($modal);

            return $modal;
        });
    }

    /**
     * @param string|null $id
     * @param (Closure(Tabs): mixed)|null $configure
     * @return Tabs
     */
    public static function tabs(?string $id = null, ?Closure $configure = null): Tabs
    {
        return self::mount(static function () use ($id, $configure): Tabs {
            $tabs = new Tabs(CaelrikTabs::make($id));
            $configure?->__invoke($tabs);

            return $tabs;
        });
    }

    /**
     * @template T of Component
     * @param Closure(): T $factory
     * @return T
     */
    private static function mount(Closure $factory): Component
    {
        $parent = HtmlContext::current();
        $node = HtmlContext::isolated($factory);
        $parent?->append($node);

        return $node;
    }
}
