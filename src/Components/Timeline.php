<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Timeline as CaelrikTimeline;
use DateTimeInterface;
use KeruyPHP\KeruyUi\DisplayText;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTimeline>
 * @mixin CaelrikTimeline
 */
final class Timeline extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikTimeline::class;
    }

    public function event(
        string|object $title,
        string|object|null $time = null,
        string|object|null $content = null,
        ?string $color = null,
        string|object|null $marker = null,
        ?string $url = null,
        bool $current = false,
        string|Stringable|null $icon = null,
        ?string $key = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($title),
            $time instanceof DateTimeInterface ? $time : DisplayText::optional($time),
            self::slot($content),
            $color,
            DisplayText::optional($marker),
            $url,
            $current,
            $icon,
            $key,
        ]);
    }
}
