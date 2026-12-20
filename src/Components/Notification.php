<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Notification as CaelrikNotification;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikNotification>
 * @mixin CaelrikNotification
 */
final class Notification extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikNotification::class;
    }

    public function add(string $type, string|object $message): self
    {
        return $this->forward(__FUNCTION__, [$type, TextValue::resolve($message)]);
    }

    public function dismissLabel(string|object $label): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label)]);
    }

    public function error(string|object $message): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($message)]);
    }

    public function info(string|object $message): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($message)]);
    }

    public function success(string|object $message): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($message)]);
    }

    public function warning(string|object $message): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($message)]);
    }
}
