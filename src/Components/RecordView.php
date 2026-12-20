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
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikRecordView::class;
    }

    public function section(
        string|object|null $title,
        array $entries,
        string|object|null $description = null,
        int $columns = 1,
    ): self {
        return $this->forward(__FUNCTION__, [
            self::resolveOptionalText($title),
            $entries,
            self::resolveOptionalText($description),
            $columns,
        ]);
    }
}
