<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Grid;

use Caelrik\Ui\Components\Grid\Filter as NativeFilter;
use KeruyPHP\KeruyUi\DisplayText;

final class Filter
{
    public static function boolean(): NativeFilter
    {
        return NativeFilter::boolean();
    }

    public static function dateRange(): NativeFilter
    {
        return NativeFilter::dateRange();
    }

    public static function select(array $options): NativeFilter
    {
        return NativeFilter::select(DisplayText::values($options));
    }

    public static function text(): NativeFilter
    {
        return NativeFilter::text();
    }
}
