<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Form as CaelrikForm;
use Caelrik\Ui\Components\Action as CaelrikAction;
use KeruyPHP\KeruyHtml\TextValue;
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
    use HasLabels;

    public function __construct(CaelrikAction $action)
    {
        parent::__construct($action);
    }

    public function action(): CaelrikAction
    {
        return $this->native;
    }

    public function ariaLabel(string|object $ariaLabel): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($ariaLabel)]);
    }

    public function confirm(string|object $question, string|object|null $detail = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($question), self::resolveOptionalText($detail)]);
    }

    public function form(
        CaelrikForm|Component $form,
        string|object|null $title = null,
        string|object|null $submitLabel = null,
        ?string $size = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $form,
            self::resolveOptionalText($title),
            self::resolveOptionalText($submitLabel),
            $size,
        ]);
    }

    public function render(
        array $row = [],
        bool $small = false,
        string|object|null $ariaLabel = null,
        bool $modal = true,
    ): string {
        return $this->forward(__FUNCTION__, [$row, $small, self::resolveOptionalText($ariaLabel), $modal]);
    }

    public function tablerIcon(?TablerIconName $icon, string $position = 'start'): self
    {
        $this->native->icon(TablerIcon::from($icon), $position);

        return $this;
    }
}
