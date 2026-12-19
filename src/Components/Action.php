<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Form as CaelrikForm;
use Caelrik\Ui\Components\Action as CaelrikAction;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Node;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Node<CaelrikAction>
 * @mixin CaelrikAction
 */
final class Action extends Node
{
    public function __construct(CaelrikAction $action)
    {
        parent::__construct($action);
    }

    public function action(): CaelrikAction
    {
        return $this->native;
    }

    public function form(
        CaelrikForm|Component $form,
        ?string $title = null,
        ?string $submitLabel = null,
        ?string $size = null
    ): self {
        return $this->forward(__FUNCTION__, [$form, $title, $submitLabel, $size]);
    }

    public function tablerIcon(?TablerIconName $icon, string $position = 'start'): self
    {
        $this->native->icon(TablerIcon::from($icon), $position);

        return $this;
    }
}
