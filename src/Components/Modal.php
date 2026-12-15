<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Modal as CaelrikModal;
use Closure;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlNode;
use KeruyPHP\KeruyUi\Component;

/** @extends Component<CaelrikModal> */
final class Modal extends Component
{
    public function __construct(CaelrikModal $component)
    {
        parent::__construct($component);
    }

    public function body(string|HtmlNode|Closure $body): self
    {
        $this->component->body($body instanceof Closure ? new HtmlFragment($body) : $body);

        return $this;
    }
}
