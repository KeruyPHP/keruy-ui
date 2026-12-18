<?php

declare(strict_types=1);

use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyTablerIcon\TablerIcon as InlineTablerIcon;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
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
check((string)$tree === "<div>$pair$pair</div>", 'Implicit and returned fragments each mount once');

$calls = 0;
$tree = Html::section(static function () use ($group, &$calls): void {
    $parent = HtmlContext::current();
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
            $tabs->tab('first', 'First', static fn() => Html::em('Panel'));
            $tabs->tab('second', 'Second', '<plain>');
        });
    });
    Html::b('end');
});
check($calls === 1, 'Body built during configuration');
$html = (string)$tree;
check(substr_count($html, $pair) === 1 && substr_count($html, '<em>Panel</em>') === 1, 'Slots render once');
check(str_contains($html, '&lt;plain&gt;') && !str_contains($html, 'discarded'), 'Escaping and atomicity');
check(str_ends_with($html, '<b>end</b></section>') && $calls === 1, 'Order and callback count');
foreach (['chart', 'grid', 'form'] as $factory) {
    $node = Ui::$factory('sample');
    check($node->component() instanceof Caelrik\Ui\Component, $factory);
}

$outline = TablerIcon::make(TablerIconName::OutlineHome);
$filled = TablerIcon::make(TablerIconName::FilledHome);
check((string) $outline === (string) InlineTablerIcon::make(TablerIconName::OutlineHome), 'UI adapter renders the package SVG');
$icons = (string) Html::div(static function () use ($outline, $filled): void {
    Html::span($outline, 'Home');
    Ui::tabs('pages')->tab('home', 'Home', 'Welcome', icon: $filled);
});
check(substr_count($icons, (string) $outline) === 1, 'Outline icon renders once in KeruyHtml');
check(substr_count($icons, (string) $filled) === 1, 'Filled icon renders once in a Caelrik slot');
check(str_contains((string) $outline, 'fill="none" stroke="currentColor"'), 'Outline icon inherits text color');
check(str_contains((string) $filled, 'fill="currentColor" stroke="none"'), 'Filled icon inherits text color');
check(str_contains($icons, '<path ') && !str_contains($icons, '<use'), 'Icon paths render inline without sprite references');

check(HtmlContext::current() === null, 'No leaked context');
echo 'UI regressions passed.', PHP_EOL;
