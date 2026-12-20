<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Closure;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Node;

final readonly class ActionFactory
{
    /** @param (Closure(Action): mixed)|null $configure */
    public function __construct(private ?Closure $configure = null)
    {
    }

    public function link(string $name, string|object $label, string $url): Action
    {
        return $this->wrap(CaelrikAction::link($name, TextValue::resolve($label), $url));
    }

    public function request(string $name, string|object $label, string $url): Action
    {
        return $this->wrap(CaelrikAction::request($name, TextValue::resolve($label), $url));
    }

    public function wrap(CaelrikAction $action): Action
    {
        return Node::mount(static fn(): Action => new Action($action), $this->configure);
    }
}
