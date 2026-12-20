<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\MediaPlayer as CaelrikMediaPlayer;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikMediaPlayer>
 * @mixin CaelrikMediaPlayer
 */
final class MediaPlayer extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikMediaPlayer::class;
    }

    public function captions(string $url, string $language, string|object $label, bool $default = false): self
    {
        return $this->forward(__FUNCTION__, [$url, $language, TextValue::resolve($label), $default]);
    }

    public function descriptions(string $url, string $language, string|object $label): self
    {
        return $this->forward(__FUNCTION__, [$url, $language, TextValue::resolve($label)]);
    }

    public function subtitles(string $url, string $language, string|object $label, bool $default = false): self
    {
        return $this->forward(__FUNCTION__, [$url, $language, TextValue::resolve($label), $default]);
    }
}
