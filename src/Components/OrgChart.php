<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\OrgChart as CaelrikOrgChart;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikOrgChart>
 * @mixin CaelrikOrgChart
 */
final class OrgChart extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikOrgChart::class;
    }

    public function node(
        string $id,
        string|object $name,
        string|object|null $title = null,
        ?string $parent = null,
        ?string $image = null,
        ?string $url = null,
        ?int $teamSize = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $id,
            TextValue::resolve($name),
            self::resolveOptionalText($title),
            $parent,
            $image,
            $url,
            $teamSize,
        ]);
    }

    public function team(?string $managerId, string|object|null $managerName = null): self
    {
        return $this->forward(__FUNCTION__, [$managerId, self::resolveOptionalText($managerName)]);
    }
}
