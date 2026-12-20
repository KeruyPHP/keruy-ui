<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\MediaPlayer as CaelrikMediaPlayer;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikMediaPlayer>
 * @mixin CaelrikMediaPlayer
 */
final class MediaPlayer extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikMediaPlayer::class;
    }
}
