<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\FileManager as CaelrikFileManager;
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
}
