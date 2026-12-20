<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\FileManager as CaelrikFileManager;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikFileManager>
 * @mixin CaelrikFileManager
 */
final class FileManager extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikFileManager::class;
    }

    public function title(string|object $title): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($title)]);
    }
}
