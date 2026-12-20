<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Gantt as CaelrikGantt;
use DateTimeInterface;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikGantt>
 * @mixin CaelrikGantt
 */
final class Gantt extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikGantt::class;
    }

    public function milestone(
        string $id,
        string|object $name,
        DateTimeInterface|string $date,
        array $depends = [],
        string $color = 'primary',
        ?string $parent = null,
        array $resources = [],
        DateTimeInterface|string|null $planned = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $id,
            TextValue::resolve($name),
            $date,
            $depends,
            $color,
            $parent,
            $resources,
            $planned,
        ]);
    }

    public function summary(
        string $id,
        string|object $name,
        ?string $parent = null,
        array $depends = [],
        string $color = 'secondary',
        bool $collapsed = false,
    ): self {
        return $this->forward(__FUNCTION__, [$id, TextValue::resolve($name), $parent, $depends, $color, $collapsed]);
    }

    public function task(
        string $id,
        string|object $name,
        DateTimeInterface|string $start,
        DateTimeInterface|string $end,
        ?int $progress = null,
        array $depends = [],
        string $color = 'primary',
        ?string $parent = null,
        array $resources = [],
        ?array $planned = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $id,
            TextValue::resolve($name),
            $start,
            $end,
            $progress,
            $depends,
            $color,
            $parent,
            $resources,
            $planned,
        ]);
    }
}
