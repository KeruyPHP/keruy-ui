<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Modal as CaelrikModal;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikModal>
 * @mixin CaelrikModal
 */
final class Modal extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikModal::class;
    }

    public function body(string|object $body): self
    {
        return $this->forward(__FUNCTION__, [self::slot($body)]);
    }

    public function button(
        string|object $label,
        string $variant = 'primary',
        bool $dismiss = false,
        array $attributes = [],
    ): self {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $variant, $dismiss, $attributes]);
    }

    public function cancelButton(string|object $label = 'Cancel'): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label)]);
    }

    public function closeLabel(string|object $label): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label)]);
    }

    public function title(string|object $title): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($title)]);
    }

    public function trigger(string|object $label, string $variant = 'primary', array $attributes = []): string
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $variant, $attributes]);
    }
}
