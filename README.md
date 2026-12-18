# Keruy UI

Build [Caelrik UI](https://github.com/kivudesign/caelrik) components and KeruyHtml tags in the same PHP callback.

## Installation

```bash
composer require keruyphp/keruy-ui
```

Requires PHP `^8.3`, KeruyHtml `^2.2` and Caelrik UI `>=0.8 <1.0`. Load the Bootstrap and Caelrik assets described in the [Caelrik documentation](https://kivudesign.github.io/caelrik/) for interactive components.

## Build a page

```php
require __DIR__ . '/vendor/autoload.php';

use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyUi\Components\Modal;
use KeruyPHP\KeruyUi\Components\Tabs;
use KeruyPHP\KeruyUi\Ui;

echo Html::section(static function (): void {
    Html::h2('Orders');

    Ui::fragment(static function (): void {
        Html::span('Status ');
        Html::strong('Ready');
    });

    Ui::modal('details', static function (Modal $modal): void {
        $modal->title('Order details');
        $modal->body(static function (): void {
            Html::p('Order A-100');
            Html::strong('Ready');
        });
    });

    Ui::tabs('orders', static function (Tabs $tabs): void {
        $tabs->tab('open', 'Open', static fn() => Html::p('One order'));
        $tabs->tab('closed', 'Closed', 'No orders');
    });
});
```

## Where content goes

- Inside a content callback, each factory attaches its result to the current parent once construction succeeds. Outside a callback it returns a standalone object.
- `Ui::fragment()` delegates to `Html::fragment()`. Both group siblings without an extra tag. Inside an active callback, pass a closure to build nested content. PHP evaluates arguments first, so `Ui::fragment(Html::span('A'))` can insert the span twice.
- Component configuration runs in isolation. Use `body()` or `tab()` to place content in a specific slot. A slot closure runs once during configuration. Plain strings are escaped and `HtmlNode` objects render as markup.
- Use `new HtmlFragment(...)` from `KeruyPHP\KeruyHtml` for a detached group. Pass it to a slot or attach it explicitly with `append()`.

## Work with Caelrik

`Ui::chart()`, `Ui::form()` and `Ui::grid()` pass the underlying Caelrik object to the configuration callback. `Ui::modal()` and `Ui::tabs()` pass the Keruy UI wrappers shown above.

```php
use Caelrik\Ui\Components\Grid;
use KeruyPHP\KeruyUi\Ui;

$orders = Ui::grid('orders', static function (Grid $grid): void {
    $grid->column('number', 'Order');
    $grid->rows([['number' => 'A-100']]);
});

echo $orders;
```

Use `Ui::make(SomeComponent::class, 'id')` for other Caelrik components. The wrapper forwards method calls to Caelrik. Call `$orders->component()` to access the original object directly.

## Tabler Icons

Composer installs `keruyphp/keruy-tabler-icon` with Keruy UI. Its `TablerIconName` enum provides IDE completion for outline and filled icons in PhpStorm. The Keruy UI adapter `TablerIcon::make()` renders inline SVG in a KeruyHtml element or a Caelrik icon slot.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\TablerIcon;
use KeruyPHP\KeruyUi\Ui;

echo Html::span(TablerIcon::make(TablerIconName::OutlineHome), 'Home');
echo Ui::tabs('pages')->tab(
    'home',
    'Home',
    'Welcome',
    icon: TablerIcon::make(TablerIconName::FilledHome),
);
```

Each icon inherits the text color and takes up `1em`. The icons are decorative, so give icon-only controls an accessible name.

## Tests

Run `composer install` and then `php tests/regression.php` from the repository root.

## License

[MIT](LICENSE)
