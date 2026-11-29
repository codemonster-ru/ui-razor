<?php

declare(strict_types=1);

namespace Codemonster\Ui;

use Codemonster\Razor\RazorEngine;
use Codemonster\Razor\Components\Contracts\ComponentProviderInterface;
use Codemonster\Ui\Components\CmAccordion;
use Codemonster\Ui\Layouts\CmAdminLayout;
use Codemonster\Ui\Layouts\CmAdminShell;
use Codemonster\Ui\Layouts\CmAppShell;
use Codemonster\Ui\Layouts\CmDocumentLayout;
use Codemonster\Ui\Layouts\CmSetupLayout;
use Codemonster\Ui\Components\CmAlert;
use Codemonster\Ui\Components\CmAvatar;
use Codemonster\Ui\Components\CmBadge;
use Codemonster\Ui\Components\CmBreadcrumbs;
use Codemonster\Ui\Components\CmButton;
use Codemonster\Ui\Components\CmCard;
use Codemonster\Ui\Components\CmCheckbox;
use Codemonster\Ui\Components\CmColumnChooser;
use Codemonster\Ui\Components\CmCommandPalette;
use Codemonster\Ui\Components\CmContainer;
use Codemonster\Ui\Components\CmDataTable;
use Codemonster\Ui\Components\CmDatePicker;
use Codemonster\Ui\Components\CmDivider;
use Codemonster\Ui\Components\CmDialog;
use Codemonster\Ui\Components\CmDropdown;
use Codemonster\Ui\Components\CmDrawer;
use Codemonster\Ui\Components\CmField;
use Codemonster\Ui\Components\CmFieldset;
use Codemonster\Ui\Components\CmFormLayout;
use Codemonster\Ui\Components\CmGrid;
use Codemonster\Ui\Components\CmIcon;
use Codemonster\Ui\Components\CmIconButton;
use Codemonster\Ui\Components\CmInput;
use Codemonster\Ui\Components\CmInline;
use Codemonster\Ui\Components\CmLink;
use Codemonster\Ui\Components\CmMenu;
use Codemonster\Ui\Components\CmMenuBar;
use Codemonster\Ui\Components\CmNavMenu;
use Codemonster\Ui\Components\CmPopover;
use Codemonster\Ui\Components\CmProgressBar;
use Codemonster\Ui\Components\CmProgressSpinner;
use Codemonster\Ui\Components\CmRadio;
use Codemonster\Ui\Components\CmSelect;
use Codemonster\Ui\Components\CmSection;
use Codemonster\Ui\Components\CmSkeleton;
use Codemonster\Ui\Components\CmStack;
use Codemonster\Ui\Components\CmStepper;
use Codemonster\Ui\Components\CmSwitch;
use Codemonster\Ui\Components\CmTable;
use Codemonster\Ui\Components\CmTableOfContents;
use Codemonster\Ui\Components\CmTabs;
use Codemonster\Ui\Components\CmThemeSwitch;
use Codemonster\Ui\Components\CmTextarea;
use Codemonster\Ui\Components\CmTooltip;
use Codemonster\Ui\Components\CmGroupBox;
use Codemonster\Ui\Components\CmPageHeader;
use Codemonster\Ui\Components\CmSkeletonGate;
use Codemonster\Ui\Layouts\CmAuthLayout;
use Codemonster\Ui\Layouts\CmErrorLayout;
use Codemonster\Ui\Layouts\CmLayoutArea;
use Codemonster\View\EngineInterface;
use Codemonster\View\Locator\DefaultLocator;

final readonly class UiComponentProvider implements ComponentProviderInterface
{
    public function __construct(private EngineInterface $views)
    {
    }

    public static function withCache(string $privateCacheDirectory): self
    {
        $cache = realpath($privateCacheDirectory);
        $permissions = $cache !== false ? fileperms($cache) : false;
        if ($cache === false || !is_dir($cache) || !is_writable($cache)
            || (DIRECTORY_SEPARATOR === '/' && ($permissions === false || ($permissions & 0077) !== 0))) {
            throw new \InvalidArgumentException('Provide an existing, private, writable Razor cache directory.');
        }

        return new self(new RazorEngine(
            new DefaultLocator(dirname(__DIR__) . '/resources/views'),
            cachePath: $cache,
        ));
    }

    public function prefix(): string
    {
        return 'cm';
    }

    public function components(): array
    {
        return [
            'group-box' => new CmGroupBox($this->views),
            'page-header' => new CmPageHeader($this->views),
            'skeleton-gate' => new CmSkeletonGate($this->views),
            'auth-layout' => new CmAuthLayout($this->views),
            'error-layout' => new CmErrorLayout($this->views),
            'header-area' => new CmLayoutArea($this->views, 'header'),
            'sidebar-area' => new CmLayoutArea($this->views, 'sidebar'),
            'content-area' => new CmLayoutArea($this->views, 'content'),
            'aside-area' => new CmLayoutArea($this->views, 'aside'),
            'footer-area' => new CmLayoutArea($this->views, 'footer'),
            'accordion' => new CmAccordion($this->views),
            'admin-layout' => new CmAdminLayout($this->views),
            'admin-shell' => new CmAdminShell($this->views),
            'app-shell' => new CmAppShell($this->views),
            'document-layout' => new CmDocumentLayout($this->views),
            'setup-layout' => new CmSetupLayout($this->views),
            'alert' => new CmAlert($this->views),
            'avatar' => new CmAvatar($this->views),
            'badge' => new CmBadge($this->views),
            'breadcrumbs' => new CmBreadcrumbs($this->views),
            'button' => new CmButton($this->views),
            'card' => new CmCard($this->views),
            'checkbox' => new CmCheckbox($this->views),
            'column-chooser' => new CmColumnChooser($this->views),
            'command-palette' => new CmCommandPalette($this->views),
            'container' => new CmContainer($this->views),
            'data-table' => new CmDataTable($this->views),
            'date-picker' => new CmDatePicker($this->views),
            'divider' => new CmDivider($this->views),
            'dialog' => new CmDialog($this->views),
            'dropdown' => new CmDropdown($this->views),
            'drawer' => new CmDrawer($this->views),
            'field' => new CmField($this->views),
            'fieldset' => new CmFieldset($this->views),
            'form-layout' => new CmFormLayout($this->views),
            'grid' => new CmGrid($this->views),
            'icon' => new CmIcon($this->views),
            'icon-button' => new CmIconButton($this->views),
            'input' => new CmInput($this->views),
            'inline' => new CmInline($this->views),
            'link' => new CmLink($this->views),
            'menu' => new CmMenu($this->views),
            'menu-bar' => new CmMenuBar($this->views),
            'nav-menu' => new CmNavMenu($this->views),
            'popover' => new CmPopover($this->views),
            'progress-bar' => new CmProgressBar($this->views),
            'progress-spinner' => new CmProgressSpinner($this->views),
            'radio' => new CmRadio($this->views),
            'select' => new CmSelect($this->views),
            'section' => new CmSection($this->views),
            'skeleton' => new CmSkeleton($this->views),
            'stack' => new CmStack($this->views),
            'stepper' => new CmStepper($this->views),
            'switch' => new CmSwitch($this->views),
            'table' => new CmTable($this->views),
            'table-of-contents' => new CmTableOfContents($this->views),
            'tabs' => new CmTabs($this->views),
            'theme-switch' => new CmThemeSwitch($this->views),
            'textarea' => new CmTextarea($this->views),
            'tooltip' => new CmTooltip($this->views),
        ];
    }
}
