# Keruy UI

Build [Caelrik UI](https://github.com/kivudesign/caelrik) components and KeruyHtml tags in the same PHP callback.

## Installation

```bash
composer require keruyphp/keruy-ui
```

Requires PHP `^8.3`, KeruyHtml `^2.3` and Caelrik UI `>=0.9 <1.0`. Load the Bootstrap and Caelrik assets described in the [Caelrik documentation](https://kivudesign.github.io/caelrik/) for interactive components.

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

- Inside a content callback, component and action factories attach their result to the current parent after successful configuration. Outside a callback they return standalone nodes.
- `Ui::fragment()` groups siblings in a KeruyHtml `HtmlFragment` without an extra tag. You can pass UI components and actions directly to `Ui::fragment()`. For KeruyHtml tags created inside an active callback, use a closure such as `Ui::fragment(fn() => Html::span('A'))` to avoid attaching the tag twice.
- Component configuration runs in isolation. Pass a closure to a content slot to collect its HTML and nested components. The closure runs once when the slot is configured. Plain text is escaped. KeruyHtml nodes and Caelrik components, actions, icons and raw HTML render as markup.
- Use `new HtmlFragment(...)` from `KeruyPHP\KeruyHtml` for a detached group. Pass it to a slot or attach it explicitly with `append()`.

## Work with Caelrik

Every registered Caelrik component has a named factory on `Ui`, for example `Ui::grid()`, `Ui::adminLayout()` or `Ui::pdfViewer()`. `Ui::make(SomeComponent::class, 'id')` takes a Keruy UI adapter class. A custom adapter extends `Component` and declares its Caelrik class in `nativeClass()`.

```php
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Ui;

$orders = Ui::grid('orders', static function (Component $grid): void {
    $grid->column('number', 'Order');
    $grid->rows([['number' => 'A-100']]);
});

echo $orders;
```

Both factory forms pass the same Keruy UI node to the configuration callback and return it. The node forwards component methods to Caelrik. In configuration callbacks, use the Keruy UI node type or omit the type hint.

Pass UI components and actions directly to other UI components. The receiving method gets the underlying Caelrik object. Inside the same HTML callback, the child renders only in its new location.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyUi\Ui;

echo Html::div(static function (): void {
    Ui::card('order')
        ->body(Ui::badge('status')->text('Ready'))
        ->actions(Ui::action()->link('edit', 'Edit', '/orders/42/edit'));
});
```

Use `$node->component()` and `$action->action()` for access to native objects outside Keruy UI. Call `render()` for the standalone HTML of a nested component.

### Content slots that accept closures

| Component | Methods |
| --- | --- |
| Accordion | `panel()` |
| AdminLayout | `appBar()`, `content()` |
| Card | `body()`, `footer()` |
| Carousel | `slide()` |
| Modal | `body()` |
| Popover | `content()` |
| Splitter | `pane()` |
| Tabs | `tab()` |
| ThemeBuilder | `preview()` |
| TileLayout | `tile()` |
| Timeline | `event()` |
| Toolbar | `add()` |
| Tooltip | `trigger()` |

```php
use KeruyPHP\KeruyUi\Components\Modal;
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyUi\Ui;

$named = Ui::modal('named')->body(static fn() => Html::p('Named factory'));
$generic = Ui::make(Modal::class, 'generic')->body(static fn() => Html::p('Generic factory'));
```

## Objects as text

KeruyHtml's `TextValue::setConverter()` applies to text arguments on the Keruy UI adapters, labels in `labels()`, `Chart::periods()` and `TaskBoard::columns()`, and ordinary objects passed to content slots. For example, the same object can supply a modal title, a tab label, or a notification message. Converted values go through Caelrik as plain strings.

Import `KeruyPHP\KeruyUi\Components\Form\Section` to pass enum cases handled by your converter to `Section::make($heading)` or `Section::fieldset($legend)`. Both factories return a section adapter that also resolves `description()`. Pass it to `Form::add()` or another section. The form adapters also include `Field` and `Repeater`. Use the `Grid\Column` and `RecordView\Entry` adapters for column titles and record entry labels. Call `native()` when passing an adapter to Caelrik directly.

Navigation groups and grid column configuration callbacks receive Keruy UI adapters. Explicit text arguments in those callbacks use the same converter. Cell and record entry formatters use Caelrik?s native return types. Use `Ui::icon()` for a Bootstrap icon with a convertible accessible label, and the `Data\Event` and `Data\TimelineEvent` factories for event text.

In content slots, closures still build KeruyHtml content, and explicit HTML types retain their markup. Other `Stringable` objects use the converter first and fall back to escaped text. Wrap trusted custom markup in `\KeruyPHP\KeruyHtml\HtmlUtil::raw((string) $value)`. Technical arguments such as IDs, URLs, field names, and icon names retain their Caelrik types. Label maps and explicit option labels support the converter. Rows, imported data and raw JavaScript options pass through to Caelrik unchanged.

## Actions

Create an action with `Ui::action()->link()` or `Ui::action()->request()`. The factory attaches the action to the active KeruyHtml element inside a callback. The returned node supports Caelrik's fluent action methods.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyUi\Ui;

echo Html::div(static function (): void {
    Ui::action()->link('edit', 'Edit', '/orders/42/edit')->icon('pencil');
});
```

Use `Ui::action()->wrap($action)` to embed an existing Caelrik action. The optional configuration callback passed to `Ui::action()` receives the Keruy UI action node. Pass the node directly to `Ui::grid()->actions($node)` or `Ui::card()->actions($node)`.

Use `Ui::markup()` to insert an existing Caelrik `Icon` or `RawHtml` object into KeruyHtml. `RawHtml` represents trusted markup.

## Tabler Icons

Composer installs `keruyphp/keruy-tabler-icon` with Keruy UI. Its `TablerIconName` enum provides IDE completion for outline and filled icons in PhpStorm. `Ui::tablerIcon()` returns a detached inline SVG node, suitable for an HTML element or a Caelrik icon slot.

```php
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Ui;

echo Html::nav(static function (): void {
    Html::span(Ui::tablerIcon(TablerIconName::OutlineHome), 'Home');
    Ui::action()->link('edit', 'Edit', '/orders/42/edit')
        ->tablerIcon(TablerIconName::OutlinePencil);
    Ui::tabs('pages')->tab(
        'home',
        'Home',
        'Welcome',
        icon: Ui::tablerIcon(TablerIconName::FilledHome),
    );
});
```

`Action`, `Badge`, `ListView`, `MenuButton`, and `Stat` have a `tablerIcon()` shortcut. It keeps the component's native icon options, such as `position` on actions and stats or `field`, `color`, and `colorField` on lists. Each shortcut accepts `icon: null` to clear the Tabler icon. In `ListView`, `field` selects a native Caelrik icon per row, with the Tabler icon as the fallback.

For a standalone icon inside a KeruyHtml callback, return the node or append it explicitly. Each icon inherits the text color and takes up `1em`. The icons are decorative, so give icon-only controls an accessible name.

## Tests

Run `composer install` and then `php tests/regression.php` from the repository root. The suite compares both factory forms with every component in the installed Caelrik registry and checks nested components, escaping, slot callbacks and inline icons.

## License

[MIT](LICENSE)
