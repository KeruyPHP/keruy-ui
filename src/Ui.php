<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use Caelrik\Ui\Support\Icon;
use Caelrik\Ui\Support\RawHtml;
use Closure;
use KeruyPHP\KeruyHtml\HtmlContext;
use KeruyPHP\KeruyHtml\HtmlFragment;
use KeruyPHP\KeruyHtml\HtmlRaw;
use KeruyPHP\KeruyHtml\HtmlUtil;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Components\{
    Accordion,
    Action,
    ActionFactory,
    AdminLayout,
    Avatar,
    Badge,
    Barcode,
    Breadcrumb,
    Card,
    Carousel,
    Chart,
    Chip,
    ContextMenu,
    Diagram,
    FileManager,
    Form,
    Gantt,
    Gauge,
    Grid,
    ListView,
    Loader,
    Map,
    MediaPlayer,
    MenuButton,
    Modal,
    Navigation,
    Notification,
    OrgChart,
    PdfViewer,
    Popover,
    Progress,
    QrCode,
    RecordView,
    Scheduler,
    Skeleton,
    Sparkline,
    SplitButton,
    Splitter,
    Stat,
    Stats,
    Tabs,
    TaskBoard,
    ThemeBuilder,
    TileLayout,
    Timeline,
    Toolbar,
    Tooltip,
    TreeList,
    TreeView,
    UserMenu
};

final class Ui
{
    /**
     * @param ?string $id
     * @param (Closure(Accordion): mixed)|null $configure
     * @return Accordion
     */
    public static function accordion(?string $id = null, ?Closure $configure = null): Accordion
    {
        return self::make(Accordion::class, $id, $configure);
    }

    /**
     * @param (Closure(Action): mixed)|null $configure
     * @return ActionFactory
     */
    public static function action(?Closure $configure = null): ActionFactory
    {
        return new ActionFactory($configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(AdminLayout): mixed)|null $configure
     * @return AdminLayout
     */
    public static function adminLayout(?string $id = null, ?Closure $configure = null): AdminLayout
    {
        return self::make(AdminLayout::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Avatar): mixed)|null $configure
     * @return Avatar
     */
    public static function avatar(?string $id = null, ?Closure $configure = null): Avatar
    {
        return self::make(Avatar::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Badge): mixed)|null $configure
     * @return Badge
     */
    public static function badge(?string $id = null, ?Closure $configure = null): Badge
    {
        return self::make(Badge::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Barcode): mixed)|null $configure
     * @return Barcode
     */
    public static function barcode(?string $id = null, ?Closure $configure = null): Barcode
    {
        return self::make(Barcode::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Breadcrumb): mixed)|null $configure
     * @return Breadcrumb
     */
    public static function breadcrumb(?string $id = null, ?Closure $configure = null): Breadcrumb
    {
        return self::make(Breadcrumb::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Card): mixed)|null $configure
     * @return Card
     */
    public static function card(?string $id = null, ?Closure $configure = null): Card
    {
        return self::make(Card::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Carousel): mixed)|null $configure
     * @return Carousel
     */
    public static function carousel(?string $id = null, ?Closure $configure = null): Carousel
    {
        return self::make(Carousel::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Chart): mixed)|null $configure
     * @return Chart
     */
    public static function chart(?string $id = null, ?Closure $configure = null): Chart
    {
        return self::make(Chart::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Chip): mixed)|null $configure
     * @return Chip
     */
    public static function chip(?string $id = null, ?Closure $configure = null): Chip
    {
        return self::make(Chip::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(ContextMenu): mixed)|null $configure
     * @return ContextMenu
     */
    public static function contextMenu(?string $id = null, ?Closure $configure = null): ContextMenu
    {
        return self::make(ContextMenu::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Diagram): mixed)|null $configure
     * @return Diagram
     */
    public static function diagram(?string $id = null, ?Closure $configure = null): Diagram
    {
        return self::make(Diagram::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(FileManager): mixed)|null $configure
     * @return FileManager
     */
    public static function fileManager(?string $id = null, ?Closure $configure = null): FileManager
    {
        return self::make(FileManager::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Form): mixed)|null $configure
     * @return Form
     */
    public static function form(?string $id = null, ?Closure $configure = null): Form
    {
        return self::make(Form::class, $id, $configure);
    }

    public static function fragment(mixed ...$children): HtmlFragment
    {
        return Node::fragment(...$children);
    }

    /**
     * @param ?string $id
     * @param (Closure(Gantt): mixed)|null $configure
     * @return Gantt
     */
    public static function gantt(?string $id = null, ?Closure $configure = null): Gantt
    {
        return self::make(Gantt::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Gauge): mixed)|null $configure
     * @return Gauge
     */
    public static function gauge(?string $id = null, ?Closure $configure = null): Gauge
    {
        return self::make(Gauge::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Grid): mixed)|null $configure
     * @return Grid
     */
    public static function grid(?string $id = null, ?Closure $configure = null): Grid
    {
        return self::make(Grid::class, $id, $configure);
    }

    public static function icon(string $name, string|object|null $label = null): Icon
    {
        return Icon::make($name, DisplayText::optional($label));
    }

    /**
     * @param ?string $id
     * @param (Closure(ListView): mixed)|null $configure
     * @return ListView
     */
    public static function listView(?string $id = null, ?Closure $configure = null): ListView
    {
        return self::make(ListView::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Loader): mixed)|null $configure
     * @return Loader
     */
    public static function loader(?string $id = null, ?Closure $configure = null): Loader
    {
        return self::make(Loader::class, $id, $configure);
    }

    /**
     * @template T of Component
     * @param class-string<T> $class
     * @param ?string $id
     * @param (Closure(T): mixed)|null $configure
     * @return T
     */
    public static function make(string $class, ?string $id = null, ?Closure $configure = null): Component
    {
        return Node::mount(static fn(): Component => $class::fromId($id), $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Map): mixed)|null $configure
     * @return Map
     */
    public static function map(?string $id = null, ?Closure $configure = null): Map
    {
        return self::make(Map::class, $id, $configure);
    }

    public static function markup(Icon|RawHtml $markup): HtmlRaw
    {
        return HtmlContext::mount(static fn(): HtmlRaw => HtmlUtil::raw((string)$markup));
    }

    /**
     * @param ?string $id
     * @param (Closure(MediaPlayer): mixed)|null $configure
     * @return MediaPlayer
     */
    public static function mediaPlayer(?string $id = null, ?Closure $configure = null): MediaPlayer
    {
        return self::make(MediaPlayer::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(MenuButton): mixed)|null $configure
     * @return MenuButton
     */
    public static function menuButton(?string $id = null, ?Closure $configure = null): MenuButton
    {
        return self::make(MenuButton::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Modal): mixed)|null $configure
     * @return Modal
     */
    public static function modal(?string $id = null, ?Closure $configure = null): Modal
    {
        return self::make(Modal::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Navigation): mixed)|null $configure
     * @return Navigation
     */
    public static function navigation(?string $id = null, ?Closure $configure = null): Navigation
    {
        return self::make(Navigation::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Notification): mixed)|null $configure
     * @return Notification
     */
    public static function notification(?string $id = null, ?Closure $configure = null): Notification
    {
        return self::make(Notification::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(OrgChart): mixed)|null $configure
     * @return OrgChart
     */
    public static function orgChart(?string $id = null, ?Closure $configure = null): OrgChart
    {
        return self::make(OrgChart::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(PdfViewer): mixed)|null $configure
     * @return PdfViewer
     */
    public static function pdfViewer(?string $id = null, ?Closure $configure = null): PdfViewer
    {
        return self::make(PdfViewer::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Popover): mixed)|null $configure
     * @return Popover
     */
    public static function popover(?string $id = null, ?Closure $configure = null): Popover
    {
        return self::make(Popover::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Progress): mixed)|null $configure
     * @return Progress
     */
    public static function progress(?string $id = null, ?Closure $configure = null): Progress
    {
        return self::make(Progress::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(QrCode): mixed)|null $configure
     * @return QrCode
     */
    public static function qrCode(?string $id = null, ?Closure $configure = null): QrCode
    {
        return self::make(QrCode::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(RecordView): mixed)|null $configure
     * @return RecordView
     */
    public static function recordView(?string $id = null, ?Closure $configure = null): RecordView
    {
        return self::make(RecordView::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Scheduler): mixed)|null $configure
     * @return Scheduler
     */
    public static function scheduler(?string $id = null, ?Closure $configure = null): Scheduler
    {
        return self::make(Scheduler::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Skeleton): mixed)|null $configure
     * @return Skeleton
     */
    public static function skeleton(?string $id = null, ?Closure $configure = null): Skeleton
    {
        return self::make(Skeleton::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Sparkline): mixed)|null $configure
     * @return Sparkline
     */
    public static function sparkline(?string $id = null, ?Closure $configure = null): Sparkline
    {
        return self::make(Sparkline::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(SplitButton): mixed)|null $configure
     * @return SplitButton
     */
    public static function splitButton(?string $id = null, ?Closure $configure = null): SplitButton
    {
        return self::make(SplitButton::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Splitter): mixed)|null $configure
     * @return Splitter
     */
    public static function splitter(?string $id = null, ?Closure $configure = null): Splitter
    {
        return self::make(Splitter::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Stat): mixed)|null $configure
     * @return Stat
     */
    public static function stat(?string $id = null, ?Closure $configure = null): Stat
    {
        return self::make(Stat::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Stats): mixed)|null $configure
     * @return Stats
     */
    public static function stats(?string $id = null, ?Closure $configure = null): Stats
    {
        return self::make(Stats::class, $id, $configure);
    }

    public static function tablerIcon(TablerIconName $name): TablerIcon
    {
        return TablerIcon::make($name);
    }

    /**
     * @param ?string $id
     * @param (Closure(Tabs): mixed)|null $configure
     * @return Tabs
     */
    public static function tabs(?string $id = null, ?Closure $configure = null): Tabs
    {
        return self::make(Tabs::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(TaskBoard): mixed)|null $configure
     * @return TaskBoard
     */
    public static function taskBoard(?string $id = null, ?Closure $configure = null): TaskBoard
    {
        return self::make(TaskBoard::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(ThemeBuilder): mixed)|null $configure
     * @return ThemeBuilder
     */
    public static function themeBuilder(?string $id = null, ?Closure $configure = null): ThemeBuilder
    {
        return self::make(ThemeBuilder::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(TileLayout): mixed)|null $configure
     * @return TileLayout
     */
    public static function tileLayout(?string $id = null, ?Closure $configure = null): TileLayout
    {
        return self::make(TileLayout::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Timeline): mixed)|null $configure
     * @return Timeline
     */
    public static function timeline(?string $id = null, ?Closure $configure = null): Timeline
    {
        return self::make(Timeline::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Toolbar): mixed)|null $configure
     * @return Toolbar
     */
    public static function toolbar(?string $id = null, ?Closure $configure = null): Toolbar
    {
        return self::make(Toolbar::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(Tooltip): mixed)|null $configure
     * @return Tooltip
     */
    public static function tooltip(?string $id = null, ?Closure $configure = null): Tooltip
    {
        return self::make(Tooltip::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(TreeList): mixed)|null $configure
     * @return TreeList
     */
    public static function treeList(?string $id = null, ?Closure $configure = null): TreeList
    {
        return self::make(TreeList::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(TreeView): mixed)|null $configure
     * @return TreeView
     */
    public static function treeView(?string $id = null, ?Closure $configure = null): TreeView
    {
        return self::make(TreeView::class, $id, $configure);
    }

    /**
     * @param ?string $id
     * @param (Closure(UserMenu): mixed)|null $configure
     * @return UserMenu
     */
    public static function userMenu(?string $id = null, ?Closure $configure = null): UserMenu
    {
        return self::make(UserMenu::class, $id, $configure);
    }
}
