<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\TreeView as CaelrikTreeView;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTreeView>
 * @mixin CaelrikTreeView
 */
final class TreeView extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikTreeView::class;
    }
}
