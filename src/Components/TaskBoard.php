<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\TaskBoard as CaelrikTaskBoard;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTaskBoard>
 * @mixin CaelrikTaskBoard
 */
final class TaskBoard extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikTaskBoard::class;
    }

    /** @param array<string|int, string|object|array{label?: string|object, limit?: int|null}> $columns */
    public function columns(array $columns): self
    {
        foreach ($columns as $key => $column) {
            if (is_object($column)) {
                $columns[$key] = TextValue::resolve($column);
            } elseif (is_array($column) && is_object($column['label'] ?? null)) {
                $columns[$key]['label'] = TextValue::resolve($column['label']);
            }
        }

        return $this->forward(__FUNCTION__, [$columns]);
    }
}
