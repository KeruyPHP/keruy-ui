<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Map as CaelrikMap;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikMap>
 * @mixin CaelrikMap
 */
final class Map extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikMap::class;
    }

    public function marker(
        float $lat,
        float $lng,
        string|object $name,
        string|object|null $description = null,
        ?string $url = null,
        string $color = 'primary',
    ): self {
        return $this->forward(__FUNCTION__, [
            $lat,
            $lng,
            TextValue::resolve($name),
            self::resolveOptionalText($description),
            $url,
            $color,
        ]);
    }

    public function tiles(
        string $url,
        string|object $attribution,
        ?string $attributionUrl = null,
        int $maxZoom = 19,
    ): self {
        return $this->forward(__FUNCTION__, [$url, TextValue::resolve($attribution), $attributionUrl, $maxZoom]);
    }
}
