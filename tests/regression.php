<?php

declare(strict_types=1);

use Caelrik\Ui\Components\{
    Accordion, AdminLayout, Badge, Card as CaelrikCard, Carousel, ListView, MenuButton as CaelrikMenuButton,
    Modal as CaelrikModal, Popover, Splitter, Stat, Tabs as CaelrikTabs, ThemeBuilder, TileLayout, Timeline,
    Toolbar, Tooltip
};
use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Support\Html as CaelrikHtml;
use Caelrik\Ui\Support\Icon;
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlElement;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlRaw;
use KeruyPHP\KeruyTablerIcon\TablerIcon as InlineTablerIcon;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Components\Action;
use KeruyPHP\KeruyUi\Components\Card;
use KeruyPHP\KeruyUi\Components\MenuButton;
use KeruyPHP\KeruyUi\Components\Modal;
use KeruyPHP\KeruyUi\Components\Tabs;
use KeruyPHP\KeruyUi\TablerIcon;
use KeruyPHP\KeruyUi\Ui;

require __DIR__ . '/../vendor/autoload.php';

function check(bool $ok, string $scenario): void
{
    if (!$ok) {
        throw new RuntimeException($scenario);
    }
}

$group = static function (): void {
    Html::span('A');
    Html::strong('B');
};
$pair = '<span>A</span><strong>B</strong>';
$tree = Html::div(static function () use ($group): HtmlFragment {
    Ui::fragment($group);
    return Ui::fragment($group);
});
check((string) $tree === "<div>$pair$pair</div>", 'Implicit and returned fragments each mount once');

$calls = 0;
$tree = Html::section(static function () use ($group, &$calls): void {
    $parent = HtmlContext::current();
    check($parent !== null, 'Section is the active parent');
    try {
        Ui::modal('failed', static function (): void {
            check(HtmlContext::current() === null, 'Configuration is isolated');
            Html::span('discarded');
            throw new DomainException();
        });
        throw new RuntimeException('Factory swallowed an exception');
    } catch (DomainException) {
        check(HtmlContext::current() === $parent, 'Parent restored after failure');
    }

    Html::fragment(static function () use ($group, &$calls): void {
        Ui::modal('details', static function (Modal $modal) use ($group, &$calls): void {
            $modal->body(static function () use ($group, &$calls): void {
                $calls++;
                Ui::fragment($group);
            });
        });
        Ui::tabs('info', static function (Tabs $tabs): void {
            $tabs->tab('first', 'First', static fn(): HtmlElement => Html::em('Panel'));
            $tabs->tab('second', 'Second', '<em>plain</em>');
        });
    });
    Html::b('end');
});
check($calls === 1, 'Body built during configuration');
$html = (string) $tree;
check(substr_count($html, $pair) === 1 && substr_count($html, '<em>Panel</em>') === 1, 'Slots render once');
check(str_contains($html, '&lt;em&gt;plain&lt;/em&gt;') && !str_contains($html, 'discarded'), 'Escaping and atomicity');
check(str_ends_with($html, '<b>end</b></section>') && $calls === 1, 'Order and callback count');
require __DIR__ . '/components.php';

$slots = [
    [Accordion::class, static fn($node, $slot) => $node->panel('Panel', content: $slot, open: true)],
    [AdminLayout::class, static fn($node, $slot) => $node->appBar('plain <label>', $slot)],
    [AdminLayout::class, static fn($node, $slot) => $node->content($slot)],
    [CaelrikCard::class, static fn($node, $slot) => $node->body($slot)],
    [CaelrikCard::class, static fn($node, $slot) => $node->footer($slot)],
    [Carousel::class, static fn($node, $slot) => $node->slide($slot, label: 'Slide')],
    [CaelrikModal::class, static fn($node, $slot) => $node->body($slot)],
    [Popover::class, static fn($node, $slot) => $node->button('Help')->content($slot)],
    [Splitter::class, static fn($node, $slot) => $node->pane($slot, label: 'First')->pane('Second')],
    [CaelrikTabs::class, static fn($node, $slot) => $node->tab('details', 'Details', content: $slot)],
    [ThemeBuilder::class, static fn($node, $slot) => $node->preview($slot, 'plain <label>')],
    [TileLayout::class, static fn($node, $slot) => $node->tile('summary', 'Summary', content: $slot, cols: 2)],
    [Timeline::class, static fn($node, $slot) => $node->event('Created', content: $slot)],
    [Toolbar::class, static fn($node, $slot) => $node->label('Tools')->add('plain <label>', $slot)],
    [Tooltip::class, static fn($node, $slot) => $node->text('Help')->trigger($slot)],
];
foreach ($slots as [$class, $fillSlot]) {
    $shortName = substr($class, strrpos($class, '\\') + 1);
    $adapter = 'KeruyPHP\\KeruyUi\\Components\\' . $shortName;
    $factory = lcfirst($shortName);
    $calls = 0;
    $slot = static function () use (&$calls): void {
        $calls++;
        Html::strong('<slot content>');
    };
    $named = Ui::$factory('slot-check', static fn(Component $node) => $fillSlot($node, $slot));
    $generic = Ui::make($adapter, 'slot-check', static fn(Component $node) => $fillSlot($node, $slot));
    check($named::class === $generic::class, "Same adapter from both factories for $class");
    check($calls === 2, "Slot is built once during each configuration of $class");
    $markup = (string) $named;
    check($markup === (string) $generic, "Identical slot output from both factories for $class");
    check(substr_count($markup, '<strong>&lt;slot content&gt;</strong>') === 1, "Escaped content appears once in $class");
    check($calls === 2, "Rendering does not rebuild the slot for $class");

    $native = $class::make('nested-slot');
    $fillSlot($native, Badge::make('marker')->text('Ready'));
    $tree = Html::div(static fn() => $fillSlot(Ui::$factory('nested-slot'), Ui::badge('marker')->text('Ready')));
    check((string) $tree === '<div>' . $native . '</div>', "Direct child renders only inside the slot for $class");
}

$outline = Ui::tablerIcon(TablerIconName::OutlineHome);
$filled = Ui::tablerIcon(TablerIconName::FilledHome);
check((string) $outline === (string) TablerIcon::make(TablerIconName::OutlineHome), 'Both Tabler factories render the same SVG');
check((string) $outline === (string) InlineTablerIcon::make(TablerIconName::OutlineHome), 'UI adapter renders the package SVG');
$icons = (string) Html::div(static function (): void {
    Html::span(Ui::tablerIcon(TablerIconName::OutlineHome), 'Home');
    Ui::tabs('pages')->tab('home', 'Home', 'Welcome', icon: Ui::tablerIcon(TablerIconName::FilledHome));
    Ui::action()->link('edit', 'Edit', '/edit')->tablerIcon(TablerIconName::OutlinePencil);
});
check(substr_count($icons, (string) $outline) === 1, 'Outline icon renders once in KeruyHtml');
check(substr_count($icons, (string) $filled) === 1, 'Filled icon renders once in a Caelrik slot');
check(substr_count($icons, (string) Ui::tablerIcon(TablerIconName::OutlinePencil)) === 1, 'Action icon renders once without mounting as a sibling');
$edit = Ui::action()->link('edit', 'Edit', '/edit');
check($edit->tablerIcon(icon: TablerIconName::OutlinePencil, position: 'end') === $edit, 'The Tabler shorthand preserves the fluent action');
check((string) $edit === (string) CaelrikAction::link('edit', 'Edit', '/edit')->icon(Ui::tablerIcon(TablerIconName::OutlinePencil), 'end'), 'The shorthand preserves native icon positioning');
check((string) Html::div(static fn(): TablerIcon => Ui::tablerIcon(TablerIconName::OutlineHome)) === '<div>' . $outline . '</div>', 'An icon returned from an HTML callback is mounted');
check(str_contains((string) $outline, 'fill="none" stroke="currentColor"'), 'Outline icon inherits text color');
check(str_contains((string) $filled, 'fill="currentColor" stroke="none"'), 'Filled icon inherits text color');
check(str_contains($icons, '<path ') && !str_contains($icons, '<use'), 'Icon paths render inline without sprite references');

$badge = Ui::badge('tabler-badge')->text('Ready')->tablerIcon(icon: TablerIconName::OutlineHome);
$nativeBadge = Badge::make('tabler-badge')->text('Ready')->icon($outline);
check((string) $badge === (string) $nativeBadge, 'Badge shorthand renders the native icon markup');

$menu = Ui::make(MenuButton::class, 'tabler-menu')->label('Menu')->link('Open', '/open');
$nativeMenu = CaelrikMenuButton::make('tabler-menu')->label('Menu')->link('Open', '/open')->icon($filled);
check($menu->tablerIcon(TablerIconName::FilledHome) === $menu && (string) $menu === (string) $nativeMenu, 'Generic factory supports the menu button shorthand');

$stat = Ui::stat('tabler-stat')->label('Orders')->value(3);
$nativeStat = Stat::make('tabler-stat')->label('Orders')->value(3);
$stat->tablerIcon(icon: TablerIconName::OutlineHome, position: 'end');
$nativeStat->icon($outline, position: 'end');
check((string) $stat === (string) $nativeStat, 'Stat shorthand keeps the native icon position');

$list = Ui::listView('tabler-list');
$rows = [
    ['title' => 'Fallback', 'shade' => 'danger'],
    ['title' => 'Named icon', 'glyph' => 'pencil'],
];
$list->title('title')->rows($rows)->tablerIcon(TablerIconName::OutlineHome, field: 'glyph', color: 'success', colorField: 'shade');
$nativeList = ListView::make('tabler-list')->title('title')->rows($rows)->icon($outline, field: 'glyph', color: 'success', colorField: 'shade');
check((string) $list === (string) $nativeList && substr_count((string) $list, (string) $outline) === 1, 'List shorthand keeps row fields, colors, and the Tabler fallback');

foreach ([$edit, $badge, $menu, $stat, $list] as $node) {
    check($node->tablerIcon(icon: TablerIconName::OutlineHome) === $node, 'Named icon on ' . $node::class);
    check(!str_contains((string) $node->tablerIcon(icon: null), (string) $outline), 'Clear icon on ' . $node::class);
}

$link = CaelrikAction::link('open', '<b>Open</b>', '/orders')->icon($outline);
$request = CaelrikAction::request('save', 'Save', '/orders')->csrf('test-token');
$actions = Html::div(static function () use ($link, $request): Action {
    Html::span('Actions');
    Ui::action(static function (Action $action): void {
        check(HtmlContext::current() === null, 'Action configuration is isolated');
        $action->solid();
    })->wrap($link);

    return Ui::action()->wrap($request);
});
check((string) $actions === '<div><span>Actions</span>' . $link . $request . '</div>', 'Link and request actions mount once and keep their native markup');
check(str_contains((string) $actions, '&lt;b&gt;Open&lt;/b&gt;') && str_contains((string) $actions, (string) $outline), 'Action label is escaped and the icon stays inline');
check((new Action($request))->action() === $request && (string) Html::div(new Action($request)) === '<div>' . $request . '</div>', 'Detached action preserves the native object');
check(str_contains((string) Html::div($link), '&lt;a'), 'An unwrapped Stringable is still escaped');

$factory = Ui::action();
$fluentActions = Html::section(static function () use ($factory): Action {
    Ui::action();
    $factory->link('open', '<b>Open</b>', '/orders')->icon('pencil')->solid();

    return $factory->request('save', 'Save', '/orders')->method('PUT')->csrf('test-token');
});
$fluentLink = CaelrikAction::link('open', '<b>Open</b>', '/orders')->icon('pencil')->solid();
$fluentRequest = $request->method('PUT');
check((string) $fluentActions === '<section>' . $fluentLink . $fluentRequest . '</section>', 'The fluent factories mount only finished actions and keep native markup');

$afterFailure = Html::div(static function (): void {
    try {
        Ui::action(configure: static function (): void {
            check(HtmlContext::current() === null, 'Fluent action configuration is isolated');
            throw new DomainException();
        })->link('discarded', 'Discarded', '/');
        throw new RuntimeException('Action factory swallowed an exception');
    } catch (DomainException) {
        Html::span('Restored');
    }
});
check((string) $afterFailure === '<div><span>Restored</span></div>', 'Failed fluent action configuration restores the parent without mounting');

$nested = Html::div(static function (): void {
    $badge = Ui::badge()->text('Configured');
    Ui::card('outer', static function (Card $card) use ($badge): void {
        $card->body($badge);
    });
    check(str_contains($badge->render(), 'Configured'), 'A nested badge can still render independently');
    Ui::card('native')->actions(Ui::action()->link('view', 'View', '/view')->action());
    Ui::fragment(Ui::badge()->text('Grouped'));
    Ui::badge()->text('Sibling');
    Ui::badge()->text('Sibling');
});
$markup = (string) $nested;
check(substr_count($markup, 'Configured') === 1, 'Configuration can adopt a previously mounted node');
check(substr_count($markup, 'href="/view"') === 1, 'Explicit native actions are adopted too');
check(substr_count($markup, 'Grouped') === 1, 'A fragment renders a direct UI child once');
check(substr_count($markup, 'Sibling') === 2, 'Independent siblings with matching HTML are preserved');

$failed = Html::div(static function (): void {
    $badge = Ui::badge()->text('Keep badge');
    try {
        Ui::card('failed', static function (Card $card) use ($badge): void {
            $card->body($badge);
            throw new DomainException();
        });
    } catch (DomainException) {
        check((string) $badge === $badge->render(), 'Failed configuration preserves standalone rendering');
        check(HtmlContext::current() !== null, 'Parent is restored after failed configuration');
    }
    try {
        Ui::grid('reject')->column('name')->bulkActions(Ui::action()->link('keep', 'Keep action', '/keep'));
        throw new RuntimeException('Grid accepted a link as a bulk action');
    } catch (InvalidArgumentException) {
        check(HtmlContext::current() !== null, 'Native validation preserved the HTML scope');
    }
});
check(substr_count((string) $failed, 'Keep badge') === 1, 'Failed configuration does not hide the badge');
check(substr_count((string) $failed, 'href="/keep"') === 1, 'Rejected action remains in its original position');

$shared = null;
$first = Html::div(static function () use (&$shared): void {
    $shared = Ui::badge()->text('Shared');
});
$second = Html::div(static fn(): Card => Ui::card('second')->body($shared));
check(str_contains((string) $first, 'Shared') && str_contains((string) $second, 'Shared'), 'Adoption is local to one HTML parent');

$bootstrapIcon = Icon::make('pencil');
$rawMarkup = CaelrikHtml::raw('<b>Ready</b>');
$tree = Html::div(static function () use ($bootstrapIcon, $rawMarkup): HtmlRaw {
    Ui::markup($bootstrapIcon);

    return Ui::markup($rawMarkup);
});
check((string) $tree === '<div>' . $bootstrapIcon . $rawMarkup . '</div>', 'Caelrik Icon and RawHtml mount once as markup');
check((string) Html::div($rawMarkup) === '<div>&lt;b&gt;Ready&lt;/b&gt;</div>', 'RawHtml must be explicitly adapted');

check(HtmlContext::current() === null, 'No leaked context');
echo 'UI regressions passed.', PHP_EOL;
