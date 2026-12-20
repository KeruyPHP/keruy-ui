<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\TreeList as CaelrikTreeList;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTreeList>
 * @mixin CaelrikTreeList
 */
final class TreeList extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikTreeList::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function caption(string|object $caption, bool $visuallyHidden = false): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($caption), $visuallyHidden]);
    }

    public function column(string $field, string|object|null $title = null, ?callable $configure = null): self
    {
        return $this->forward(__FUNCTION__, [$field, self::resolveOptionalText($title), $configure]);
    }
}
