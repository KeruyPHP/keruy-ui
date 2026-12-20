<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyUi\DisplayText;
use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\ListView as CaelrikListView;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Component<CaelrikListView>
 * @mixin CaelrikListView
 */
final class ListView extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikListView::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function emptyState(
        string|object $title,
        string|object|null $description = null,
        CaelrikAction|Action|null $action = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($title),
            self::resolveOptionalText($description),
            $action,
        ]);
    }

    public function sorts(array $sorts): self
    {
        return $this->forward(__FUNCTION__, [DisplayText::values($sorts)]);
    }

    public function tablerIcon(
        ?TablerIconName $icon = null,
        ?string $field = null,
        string $color = 'primary',
        ?string $colorField = null,
    ): self {
        $this->native->icon(TablerIcon::from($icon), $field, $color, $colorField);

        return $this;
    }
}
