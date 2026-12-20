<?php

declare(strict_types=1);

use Caelrik\Ui\ComponentRegistry;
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
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyTablerIcon\TablerIcon as InlineTablerIcon;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Components\Action;
use KeruyPHP\KeruyUi\Components\Card;
use KeruyPHP\KeruyUi\Components\Form\Section;
use KeruyPHP\KeruyUi\Components\Form\Field;
use KeruyPHP\KeruyUi\Components\Form\Repeater;
use KeruyPHP\KeruyUi\Components\Grid\Column;
use KeruyPHP\KeruyUi\Components\Grid\Editor;
use KeruyPHP\KeruyUi\Components\Grid\Filter;
use KeruyPHP\KeruyUi\Components\Navigation;
use KeruyPHP\KeruyUi\Components\RecordView\Entry;
use KeruyPHP\KeruyUi\Data\Event;
use KeruyPHP\KeruyUi\Data\TimelineEvent;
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

$label = new stdClass();
$stringable = new class implements Stringable {
    public function __toString(): string
    {
        return '<i>Unconverted</i>';
    }
};
$rowValue = new class implements Stringable {
    public function __toString(): string
    {
        return 'stable-slug';
    }
};
$converted = '<b>Save & close</b>';
$escaped = '&lt;b&gt;Save &amp; close&lt;/b&gt;';
$fallback = new class implements Stringable {
    public function __toString(): string
    {
        return 'Fallback & text';
    }
};
TextValue::setConverter(static fn(object $value): ?string => match ($value) {
    $label, $stringable, $rowValue, Random\IntervalBoundary::ClosedClosed => $converted,
    default => null,
});
try {
    $enum = Random\IntervalBoundary::ClosedClosed;
    $field = Field::select('contact_type', ['personal' => $enum], $enum)->help($enum);
    $repeater = Repeater::make('contacts', $enum)->help($enum)->labels(add: $enum)
        ->schema(Field::text('name', $enum)->placeholder($enum));
    $form = Ui::form('contact')->add(
        Section::make($enum)->id('contact-heading')->add(
            Section::fieldset($enum)->id('contact-fields')->description($enum)->add($field, $repeater),
        ),
    )->errors(['contact_type' => [$enum]]);
    $formHtml = (string) $form;
    check(str_contains($formHtml, '<legend class="caelrik-form-legend">' . $escaped . '</legend>'), 'Enum legend renders as escaped text');
    check(str_contains($formHtml, '<option value="personal">' . $escaped), 'Only the choice label is converted');
    check(substr_count($formHtml, $escaped) >= 8, 'Nested form headings, descriptions, labels and errors resolve');

    $navigation = Ui::navigation('enum-nav')->group(
        $enum,
        static fn (Navigation $group) => $group->item($enum, '/account', badge: $enum),
    );
    check(substr_count((string) $navigation, $escaped) === 3, 'Nested navigation callback uses the adapter');

    $column = Column::make('status', $enum)->filter(Filter::select(['new' => $enum]))
        ->editable(Editor::select(['new' => $enum]));
    check($column->native()->getTitle() === $converted, 'Column title resolves');
    check($column->native()->getFilter()?->getOptions() === ['new' => $converted], 'Filter option labels resolve');
    check($column->native()->getEditor()?->getOptions() === ['new' => $converted], 'Editor option labels resolve');
    $grid = Ui::grid('enum-grid')->column(
        'name',
        $enum,
        static fn (Column $column) => $column->filter(Filter::select(['new' => $enum])),
    )->addColumn(Column::make('status', $enum))->rows([['name' => 'Sample', 'status' => 'new']]);
    check(str_contains((string) $grid, $escaped), 'Grid column title resolves');
    check(
        $grid->toArray()['columns'][0]['filter']['options'] === [['value' => 'new', 'label' => $converted]],
        'Option label resolves inside column callback',
    );
    $editGrid = Ui::grid('enum-edit')->addColumn($column);
    $edit = $editGrid->cellEdit(['field' => 'status', 'value' => 'new']);
    check($edit->answer() === ['value' => 'new'], 'Editing keeps the submitted value');
    check($edit->answer(null, $enum) === ['value' => null, 'message' => $converted], 'Edit response only converts the message');
    check(
        $editGrid->newRow(['values' => ['status' => 'new']])->answer(message: $enum)
            === ['data' => ['status' => 'new'], 'message' => $converted],
        'New row response only converts the message',
    );
    $column = Column::make('example');
    check($column->format(static fn () => $stringable)->native()->cellHtml([]) === '<i>Unconverted</i>', 'Cell formatter keeps native Stringable markup');
    check($column->format(static fn () => Html::strong('Markup'))->native()->cellHtml([]) === '<strong>Markup</strong>', 'Cell formatter keeps HTML nodes');

    $entry = Entry::text('name', $enum)->help($enum)->placeholder($enum)->format(static fn () => $stringable);
    $record = Ui::recordView('enum-record')->record(['name' => 'Sample'])->section('Record', [$entry]);
    $recordHtml = (string) $record;
    check(substr_count($recordHtml, $escaped) === 2, 'Record entry label and help resolve');
    check(str_contains($recordHtml, '<i>Unconverted</i>'), 'Record formatter keeps native Stringable markup');

    $chartRows = [['date' => ['month' => new DateTimeImmutable('2026-03-19T00:00:00Z')], 'total' => 5]];
    $chartFromRows = Ui::chart('enum-chart')->fromRows($chartRows, 'date.month', ['total' => $enum]);
    $nativeFromRows = $chartFromRows->component()::make('enum-chart')->fromRows($chartRows, 'date.month', ['total' => $converted]);
    check($chartFromRows->toArray() === $nativeFromRows->toArray(), 'Chart preserves row dates and resolves explicit series labels');
    $list = Ui::listView('enum-list')->title('name')->sorts(['name' => $enum])->rows([]);
    check(str_contains((string) $list, $escaped), 'List sort label resolves');
    $notification = Ui::notification('enum-message')->success($enum);
    check($notification->toArray()['messages'] === [['type' => 'success', 'message' => $converted]], 'Explicit notification message resolves');

    $treeView = Ui::treeView('raw-tree')->fromRows([['id' => 'root', 'name' => $rowValue]], href: '/p/{name}');
    $treeNode = $treeView->component()->jsonSerialize()['data'][0];
    check($treeNode['label'] === 'stable-slug' && $treeNode['href'] === '/p/stable-slug', 'Tree row values retain native labels and link substitutions');
    $children = static function (): iterable {
        yield ['id' => 'child', 'label' => 'Child'];
    };
    $treeView->nodes([['id' => 'root', 'label' => 'Root', 'children' => $children()]]);
    check(str_contains((string) $treeView, '>Child</'), 'Tree children still accept an iterable');

    $diagram = Ui::diagram('enum-diagram')->label('Workflow')
        ->node('a', $enum)->node('b', 'End')->edge('a', 'b', $enum);
    check(substr_count((string) $diagram, $escaped) >= 2, 'Explicit diagram node and edge labels resolve');
    $org = Ui::orgChart('enum-org')->label('People')->node('a', $enum, $enum);
    check(substr_count((string) $org, $escaped) >= 2, 'Explicit org chart name and title resolve');
    $taskBoard = Ui::taskBoard('raw-tasks')->columns(['stable-slug' => $enum])
        ->cards([['id' => 'original-card', 'status' => $rowValue]], title: 'status');
    $boardHtml = (string) $taskBoard;
    check(str_contains($boardHtml, 'original-card') && str_contains($boardHtml, '>stable-slug</'), 'Task board retains a row value shared by its title and column key');
    check(str_contains($boardHtml, $escaped), 'Explicit task board column label resolves');
    check(Ui::gauge('enum-gauge')->format(new class implements Stringable {
        public function __toString(): string
        {
            return '{value} items';
        }
    })->toArray()['format'] === '{value} items', 'Gauge formatting preserves the value token');

    $event = Event::make($enum, new DateTimeImmutable('2026-03-19'));
    check($event->title === $converted, 'Explicit calendar event title resolves through its factory');
    $events = [['title' => 'Raw title', 'start' => '2026-03-19'], $event];
    $scheduler = Ui::scheduler('enum-scheduler')->events($events);
    $nativeScheduler = $scheduler->component()::make('enum-scheduler')->events($events);
    check($scheduler->toArray() === $nativeScheduler->toArray(), 'Scheduler preserves native event arrays');
    $timeline = TimelineEvent::make($enum, time: $enum, content: Html::strong('Markup'), marker: $enum);
    check($timeline->title === $converted && $timeline->time === $converted && $timeline->marker === $converted, 'Timeline text resolves');
    check(str_contains((string) Ui::timeline('enum-timeline')->add($timeline), '<strong>Markup</strong>'), 'Timeline event keeps its markup');
    check(str_contains((string) Ui::icon('pencil', $enum), $escaped), 'Icon accessibility label resolves');

    $toolbar = Ui::toolbar('tools')->label($label)->add(
        Ui::action()->link('edit', $label, '/edit'),
        Ui::action()->request('save', $label, '/save'),
    );
    check(substr_count((string) $toolbar, $escaped) === 3, 'Toolbar and action labels escape once');
    check(!str_contains((string) $toolbar, $converted), 'Converted toolbar and action labels cannot inject markup');
    check(str_contains((string) Ui::loader()->label($label), $escaped), 'Loader label is escaped');
    check(str_contains((string) Ui::tooltip()->text($label)->trigger('Help'), $escaped), 'Tooltip text is escaped');
    check(str_contains((string) Ui::loader()->label($fallback), 'Fallback &amp; text'), 'Unmapped Stringable labels fall back to text');

    foreach ($slots as [$class, $fillSlot]) {
        $shortName = substr($class, strrpos($class, '\\') + 1);
        $adapter = 'KeruyPHP\\KeruyUi\\Components\\' . $shortName;
        $native = $class::make('object-slot');
        $fillSlot($native, $converted);
        $node = Ui::make($adapter, 'object-slot', static fn(Component $node) => $fillSlot($node, $label));
        check((string) $node === (string) $native, "Object slot renders like native plain text for $class");
    }

    $modal = Ui::modal()->title(title: $label)->body(static fn(): HtmlElement => Html::span($label));
    check(str_contains((string) $modal, '<span>' . $escaped . '</span>'), 'Slot closures resolve their text through KeruyHtml');
    $modal->body(Html::strong('Markup'));
    check(str_contains((string) $modal, '<strong>Markup</strong>'), 'Explicit HTML nodes keep their markup in slots');
    check(str_contains((string) $modal, $escaped), 'Object titles are escaped as text');
    $modal->title($stringable)->body($stringable);
    check(substr_count((string) $modal, $escaped) === 2, 'Stringable title and slot use the same converter');
    $modal->body($fallback);
    check(str_contains((string) $modal, 'Fallback &amp; text'), 'Unmapped Stringable slots fall back to escaped text');
    foreach ([$rawMarkup, $bootstrapIcon, CaelrikCard::make('native-card')->body('Body'), $link] as $markup) {
        $modal->body($markup);
        check(str_contains((string) $modal, (string) $markup), 'Native markup is preserved for ' . $markup::class);
    }

    $nativeExamples = examples(false);
    $uiExamples = examples(true);
    foreach (ComponentRegistry::withDefaults()->all() as $name => $class) {
        $factory = lcfirst(substr($class, strrpos($class, '\\') + 1));
        $node = Ui::$factory('text-test');
        $native = $class::make('text-test');
        if (isset($nativeExamples[$name])) {
            $nativeExamples[$name]($native);
            $uiExamples[$name]($node);
        }
        if (method_exists($native, 'label')) {
            $node->label($label);
            $native->label($converted);
        }
        if (method_exists($native, 'labels')) {
            $key = match ($class) {
                Caelrik\Ui\Components\Chart::class => 0,
                Caelrik\Ui\Components\Progress::class => 'done',
                default => $class::LABELS[0] ?? array_key_first($class::LABELS),
            };
            $node->labels([$key => $label]);
            $native->labels([$key => $converted]);
        }
        check($node->toArray() === $native->toArray(), "Text labels match native options for $class");
    }
    $action = Ui::action()->link('edit', 'Edit', '/edit')->labels(['cancel' => $label]);
    $nativeAction = CaelrikAction::link('edit', 'Edit', '/edit')->labels(['cancel' => $converted]);
    check($action->action()->toArray() === $nativeAction->toArray(), 'Action labels resolve to text');

    $periods = Ui::chart('periods')->periods(['m' => $label], 'm', 'range', $label);
    $nativePeriods = $periods->component()::make('periods')->periods(['m' => $converted], 'm', 'range', $converted);
    check((string) $periods === (string) $nativePeriods, 'Period labels resolve and query parameters stay intact');
    $board = Ui::taskBoard('board')->columns(['todo' => $label, 'busy' => ['label' => $label, 'limit' => 3]]);
    $nativeBoard = $board->component()::make('board')->columns(['todo' => $converted, 'busy' => ['label' => $converted, 'limit' => 3]]);
    check((string) $board === (string) $nativeBoard, 'Column labels resolve and limits stay intact');

    $layout = Ui::adminLayout('ui-labels')->labels(['skip' => $label])->content('Body');
    check(str_contains((string) $layout, $escaped), 'Named entries in labels() resolve to escaped text');
    $chart = Ui::chart('chart-labels')->labels([$label, 'Second']);
    $nativeChart = $chart->component()::make('chart-labels')->labels([$converted, 'Second']);
    check($chart->toArray() === $nativeChart->toArray(), 'Indexed chart labels retain order and native options');
    check((string) Ui::badge('number')->text(7) === (string) Badge::make('number')->text(7), 'Numeric badge values retain their native type');
    check((string) Ui::card('empty')->body(null) === (string) CaelrikCard::make('empty')->body(null), 'Nullable slots retain null');

    $start = new DateTimeImmutable('2026-12-20');
    $end = new DateTimeImmutable('2026-12-21');
    $gantt = Ui::gantt('schedule')->label($label)->task('task-id', $label, $start, $end);
    $nativeGantt = $gantt->component()::make('schedule')->label($converted)->task('task-id', $converted, $start, $end);
    check((string) $gantt === (string) $nativeGantt, 'The text converter preserves task identifiers and date objects');
} finally {
    TextValue::setConverter(null);
}

check(HtmlContext::current() === null, 'No leaked context');
echo 'UI regressions passed.', PHP_EOL;
