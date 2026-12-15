<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Tabs as CaelrikTabs;
use Closure;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlNode;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/** @extends Component<CaelrikTabs> */
final class Tabs extends Component
{
    public function __construct(CaelrikTabs $component)
    {
        parent::__construct($component);
    }

    public function tab(
        string $id,
        string $label,
        string|HtmlNode|Closure $content,
        string|Stringable|null $icon = null,
    ): self {
        $this->component->tab(
            $id,
            $label,
            $content instanceof Closure ? new HtmlFragment($content) : $content,
            $icon,
        );

        return $this;
    }
}
