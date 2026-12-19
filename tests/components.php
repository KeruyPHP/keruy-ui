<?php

declare(strict_types=1);

use Caelrik\Ui\ComponentRegistry;
use Caelrik\Ui\Components\{
    Accordion, Action, AdminLayout, Avatar, Badge, Barcode, Breadcrumb, Card, Carousel, Chart, Chip,
    ContextMenu, Diagram, FileManager, Form, Form\Field, Gantt, Gauge, Grid, ListView, Map, MediaPlayer,
    MenuButton, Navigation, OrgChart, PdfViewer, Popover, Progress, QrCode, RecordView, RecordView\Entry,
    Sparkline, SplitButton, Splitter, Stat, Stats, Tabs, TaskBoard, TileLayout, Timeline, Toolbar, Tooltip,
    TreeList, UserMenu
};
use KeruyPHP\KeruyHtml\Html;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Components\Action as UiAction;
use KeruyPHP\KeruyUi\Ui;

function examples(bool $ui): array
{
    $link = static fn(): Action|UiAction => $ui
        ? Ui::action()->link('edit', 'Edit', '/edit')
        : Action::link('edit', 'Edit', '/edit');
    $request = static fn(): Action|UiAction => $ui
        ? Ui::action()->request('save', 'Save', '/save')
        : Action::request('save', 'Save', '/save');

    return [
        'grid' => static fn(Grid|Component $node): Grid|Component =>
            $node->column('name')->rows([['name' => 'Sample']])->selectable('name')
                ->actions($link())->bulkActions($request())->emptyState('Empty', action: $link()),
        'listview' => static fn(ListView|Component $node): ListView|Component =>
            $node->title('name')->rows([['name' => 'Sample']])
                ->actions($link())->emptyState('Empty', action: $link()),
        'treelist' => static fn(TreeList|Component $node): TreeList|Component =>
            $node->column('name')->actions($link()),
        'chart' => static fn(Chart|Component $node): Chart|Component => $node->actions($link()),
        'form' => static fn(Form|Component $node): Form|Component => $node->add(Field::email('email')),
        'taskboard' => static fn(TaskBoard|Component $node): TaskBoard|Component =>
            $node->columns(['todo' => 'To do']),
        'tabs' => static fn(Tabs|Component $node): Tabs|Component => $node->tab('first', 'First', 'Content'),
        'filemanager' => static fn(FileManager|Component $node): FileManager|Component => $node->url('/connector'),
        'adminlayout' => static fn(AdminLayout|Component $node): AdminLayout|Component =>
            $node
                ->navigation(($ui ? Ui::navigation('nav') : Navigation::make('nav'))->item('Home', '/'))
                ->userMenu(($ui ? Ui::userMenu('user') : UserMenu::make('user'))->user('User')->action($link()))
                ->breadcrumb(($ui ? Ui::breadcrumb('trail') : Breadcrumb::make('trail'))->item('Home')),
        'navigation' => static fn(Navigation|Component $node): Navigation|Component => $node->item('Home', '/'),
        'usermenu' => static fn(UserMenu|Component $node): UserMenu|Component => $node->user('User')->action($link()),
        'menubutton' => static fn(MenuButton|Component $node): MenuButton|Component =>
            $node->label('Menu')->action($link()),
        'splitbutton' => static fn(SplitButton|Component $node): SplitButton|Component =>
            $node->main($link())->action($request()),
        'toolbar' => static fn(Toolbar|Component $node): Toolbar|Component =>
            $node->label('Tools')->add($link(), 'Item', $request()),
        'contextmenu' => static fn(ContextMenu|Component $node): ContextMenu|Component =>
            $node->for('.target')->action($link()),
        'accordion' => static fn(Accordion|Component $node): Accordion|Component => $node->panel('Title', 'Content'),
        'card' => static fn(Card|Component $node): Card|Component =>
            $node->body(($ui ? Ui::badge('status') : Badge::make('status'))->text('Ready'))
                ->actions($link(), $request()->form($ui ? Ui::form('save-form') : Form::make('save-form'))),
        'splitter' => static fn(Splitter|Component $node): Splitter|Component => $node->pane('First')->pane('Second'),
        'tilelayout' => static fn(TileLayout|Component $node): TileLayout|Component =>
            $node->tile('first', 'Title', 'Content'),
        'recordview' => static fn(RecordView|Component $node): RecordView|Component =>
            $node->record(['name' => 'Sample'])->section('Record', [Entry::text('name', 'Name')]),
        'stat' => static fn(Stat|Component $node): Stat|Component => $node->label('Count')->value(5),
        'stats' => static fn(Stats|Component $node): Stats|Component =>
            $node->add(($ui ? Ui::stat('count') : Stat::make('count'))->label('Count')->value(5)),
        'avatar' => static fn(Avatar|Component $node): Avatar|Component => $node->person('Sample Person'),
        'chip' => static fn(Chip|Component $node): Chip|Component =>
            $node->label('Tag')->avatar(($ui ? Ui::avatar('photo') : Avatar::make('photo'))->person('A')),
        'tooltip' => static fn(Tooltip|Component $node): Tooltip|Component => $node->text('Help')->trigger($link()),
        'popover' => static fn(Popover|Component $node): Popover|Component =>
            $node->button('Help')->content('Content'),
        'progress' => static fn(Progress|Component $node): Progress|Component => $node->label('Progress')->value(50),
        'timeline' => static fn(Timeline|Component $node): Timeline|Component => $node->event('First'),
        'carousel' => static fn(Carousel|Component $node): Carousel|Component => $node->slide('First'),
        'sparkline' => static fn(Sparkline|Component $node): Sparkline|Component =>
            $node->label('Trend')->values([1, 2, 3]),
        'gauge' => static fn(Gauge|Component $node): Gauge|Component => $node->label('Speed')->value(50),
        'gantt' => static fn(Gantt|Component $node): Gantt|Component =>
            $node->label('Schedule')->task('first', 'First', '2026-12-15', '2026-12-16'),
        'map' => static fn(Map|Component $node): Map|Component => $node->label('Map')->center(50.45, 30.52),
        'orgchart' => static fn(OrgChart|Component $node): OrgChart|Component =>
            $node->label('People')->node('first', 'Sample Person'),
        'diagram' => static fn(Diagram|Component $node): Diagram|Component =>
            $node->label('Workflow')->node('first', 'First'),
        'qrcode' => static fn(QrCode|Component $node): QrCode|Component => $node->value('sample'),
        'barcode' => static fn(Barcode|Component $node): Barcode|Component => $node->value('123456789012'),
        'pdfviewer' => static fn(PdfViewer|Component $node): PdfViewer|Component =>
            $node->label('Sample PDF')->url('/sample.pdf'),
        'mediaplayer' => static fn(MediaPlayer|Component $node): MediaPlayer|Component =>
            $node->label('Sample video')->source('/sample.mp4', 'video/mp4'),
    ];
}

$nativeExamples = examples(false);
$uiExamples = examples(true);
$registry = ComponentRegistry::withDefaults()->all();
foreach ($registry as $name => $class) {
    $shortName = substr($class, strrpos($class, '\\') + 1);
    $adapter = 'KeruyPHP\\KeruyUi\\Components\\' . $shortName;
    $factory = lcfirst($shortName);
    $id = 'example-' . $name;
    $native = $class::make($id);
    if (isset($nativeExamples[$name])) {
        $nativeExamples[$name]($native);
    }
    $expected = '<div>' . $native->render() . '</div>';

    foreach ([$factory, 'make'] as $method) {
        $tree = Html::div(static function () use ($class, $id, $name, $native, $method, $uiExamples, $adapter): Component {
            $configured = null;
            $configure = static function (Component $node) use (&$configured, $class): void {
                check(HtmlContext::current() === null, "Isolated configuration for $class");
                check($configured === null, "Single configuration for $class");
                $configured = $node;
            };
            $node = $method === 'make' ? Ui::make($adapter, $id, $configure) : Ui::$method($id, $configure);
            check($node === $configured && $node::class === $adapter && $node->component() instanceof $class, "Adapter identity for $class");
            // Keep the outer HTML scope active while evaluating nested factory arguments.
            if (isset($uiExamples[$name])) {
                $uiExamples[$name]($node);
            }
            check($node->getId() === $id && $node->toArray() === $native->toArray(), "Options for $class");

            return $node;
        });
        $markup = (string) $tree;
        check($markup === $expected, "Native HTML via $method for $class");
        check((string) $tree === $markup, "Stable second render via $method for $class");
    }
}
echo count($registry), " components passed through both factories.", PHP_EOL;
