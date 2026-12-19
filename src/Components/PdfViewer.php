<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\PdfViewer as CaelrikPdfViewer;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikPdfViewer>
 * @mixin CaelrikPdfViewer
 */
final class PdfViewer extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikPdfViewer::class;
    }
}
