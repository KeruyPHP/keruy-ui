<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Form as CaelrikForm;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikForm>
 * @mixin CaelrikForm
 */
final class Form extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikForm::class;
    }
}
