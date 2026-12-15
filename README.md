# Keruy UI

Keruy UI is a fluent PHP wrapper for Caelrik UI. Build an interface with ordinary PHP calls and closures, and combine Caelrik components with KeruyHtml elements in the same HTML tree.

## Why use it

- **Automatic escaping.** KeruyHtml escapes text and attribute values in its elements. Modal bodies and tab panels also escape plain strings and render `HtmlNode` objects as markup.
- **Ordinary PHP.** Configure components with method calls and use `if`, `foreach`, and application logic as needed. Declarative schemas and templates are optional.
- **Automatic nesting.** Components created inside a KeruyHtml callback attach to its active element. Modal and tab closures collect their own content, and `Ui::fragment()` groups nodes without an extra element. A body or panel closure runs once when its content is configured.
- **Access to Caelrik.** Use `Ui::make()` with any Caelrik component class and call its original methods, including `Grid::respond()` for server-side pagination. Caelrik still renders the component markup and data attributes used by its JavaScript.

## Example

```php
use Caelrik\Ui\Components\Grid;
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyUi\Components\Modal;
use KeruyPHP\KeruyUi\Ui;

$customerName = 'Smith & Co.';
$orders = [['number' => 'A-100', 'total' => 49.90]];

echo Html::section(function () use ($customerName, $orders) {
    Ui::modal('customer', function (Modal $modal) use ($customerName, $orders) {
        $modal->title('Customer details');
        $modal->body(function () use ($customerName, $orders) {
            Html::h3($customerName);

            if ($orders !== []) {
                Ui::grid('orders', function (Grid $grid) use ($orders) {
                    $grid->column('number', 'Order');
                    $grid->column('total', 'Total');
                    $grid->rows($orders);
                });
            }
        });
        $modal->cancelButton('Close');
    });
});
```

This example assumes Composer's autoloader is loaded. For interactive components, load the Caelrik and Bootstrap assets as described in the [Caelrik documentation](https://kivudesign.github.io/caelrik/).

## Requirements

PHP `^8.3`, Caelrik UI `^0.8.8`, and KeruyHtml `^2.1`.

## License

[MIT](LICENSE)
