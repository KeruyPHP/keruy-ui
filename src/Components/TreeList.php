<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\TreeList as CaelrikTreeList;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTreeList>
 * @mixin CaelrikTreeList
 */
final class TreeList extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTreeList::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }
}
