<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\RecordView as CaelrikRecordView;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikRecordView>
 * @mixin CaelrikRecordView
 */
final class RecordView extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikRecordView::class;
    }
}
