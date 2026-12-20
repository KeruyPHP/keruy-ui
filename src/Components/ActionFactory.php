<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Closure;
use KeruyPHP\KeruyUi\Node;

final readonly class ActionFactory
{
    /** @param (Closure(Action): mixed)|null $configure */
    public function __construct(private ?Closure $configure = null)
    {
    }

    public function link(string $name, string $label, string $url): Action
    {
        return $this->wrap(CaelrikAction::link($name, $label, $url));
    }

    public function request(string $name, string $label, string $url): Action
    {
        return $this->wrap(CaelrikAction::request($name, $label, $url));
    }

    public function wrap(CaelrikAction $action): Action
    {
        return Node::mount(static fn(): Action => new Action($action), $this->configure);
    }
}
