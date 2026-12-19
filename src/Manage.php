<?php

/**
 * @brief tidyAdmin, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\tidyAdmin;

use Dotclear\App;
use Dotclear\Helper\File\Files;
use Dotclear\Helper\File\Path;
use Dotclear\Helper\Html\Form\Checkbox;
use Dotclear\Helper\Html\Form\Color;
use Dotclear\Helper\Html\Form\Div;
use Dotclear\Helper\Html\Form\Fieldset;
use Dotclear\Helper\Html\Form\Form;
use Dotclear\Helper\Html\Form\Label;
use Dotclear\Helper\Html\Form\Legend;
use Dotclear\Helper\Html\Form\Note;
use Dotclear\Helper\Html\Form\Para;
use Dotclear\Helper\Html\Form\Single;
use Dotclear\Helper\Html\Form\Submit;
use Dotclear\Helper\Html\Form\Table;
use Dotclear\Helper\Html\Form\Tbody;
use Dotclear\Helper\Html\Form\Td;
use Dotclear\Helper\Html\Form\Text;
use Dotclear\Helper\Html\Form\Textarea;
use Dotclear\Helper\Html\Form\Tr;
use Dotclear\Helper\Html\Html;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

class Manage
{
    use TraitProcess;

    private static string $var_path = '';

    private static string $part = '';

    private static string $js_demo_content = '';

    private static string $css_demo_content = '';

    private static string $po_demo_content = '';

    private static string $html_demo_content = '';

    private static string $js_file = '';

    private static string $js_backup_file = '';

    private static string $js_content = '';

    private static bool $js_writable = false;

    private static string $css_file = '';

    private static string $css_backup_file = '';

    private static string $css_content = '';

    private static bool $css_writable = false;

    private static string $po_file = '';

    private static string $po_backup_file = '';

    private static string $po_content = '';

    private static bool $po_writable = false;

    private static string $html_file = '';

    private static string $html_backup_file = '';

    private static string $html_content = '';

    private static bool $html_writable = false;

    /**
     * Initializes the page.
     */
    public static function init(): bool
    {
        // Manageable only by super-admin
        return self::status(My::checkContext(My::MANAGE));
    }

    /**
     * Processes the request(s).
     */
    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        // Init stuff

        // Get plugin var path

        self::$var_path = Path::reduce([(string) Path::real(App::config()->varRoot()), 'plugins', My::id()]) . DIRECTORY_SEPARATOR;
        Files::makeDir(self::$var_path, true);

        self::$part = '';

        // Get demo content (js, css, po)

        self::$js_demo_content   = (string) @file_get_contents(Path::reduce([__DIR__, '..', 'demo', 'admin.js']));
        self::$css_demo_content  = (string) @file_get_contents(Path::reduce([__DIR__, '..', 'demo', 'admin.css']));
        self::$po_demo_content   = (string) @file_get_contents(Path::reduce([__DIR__, '..', 'demo', 'admin.po']));
        self::$html_demo_content = (string) @file_get_contents(Path::reduce([__DIR__, '..', 'demo', 'admin.html']));

        // Get current content of JS file

        self::$js_file        = self::$var_path . 'admin.js';
        self::$js_backup_file = self::$var_path . 'admin-backup.js';
        if (!file_exists(self::$js_file)) {
            @touch(self::$js_file);
        }

        self::$js_content  = (string) @file_get_contents(self::$js_file);
        self::$js_writable = file_exists(self::$js_file) && is_writable(self::$js_file) && is_writable(dirname(self::$js_file));

        // Get current content of CSS file

        self::$css_file        = self::$var_path . 'admin.css';
        self::$css_backup_file = self::$var_path . 'admin-backup.css';
        if (!file_exists(self::$css_file)) {
            touch(self::$css_file);
        }

        self::$css_content  = (string) @file_get_contents(self::$css_file);
        self::$css_writable = file_exists(self::$css_file) && is_writable(self::$css_file) && is_writable(dirname(self::$css_file));

        // Get current content of PO file

        self::$po_file        = self::$var_path . 'admin.po';
        self::$po_backup_file = self::$var_path . 'admin-backup.po';
        if (!file_exists(self::$po_file)) {
            touch(self::$po_file);
        }

        self::$po_content  = (string) @file_get_contents(self::$po_file);
        self::$po_writable = file_exists(self::$po_file) && is_writable(self::$po_file) && is_writable(dirname(self::$po_file));

        // Get current content of HTML file

        self::$html_file        = self::$var_path . 'admin.html';
        self::$html_backup_file = self::$var_path . 'admin-backup.html';
        if (!file_exists(self::$html_file)) {
            touch(self::$html_file);
        }

        self::$html_content  = (string) @file_get_contents(self::$html_file);
        self::$html_writable = file_exists(self::$html_file) && is_writable(self::$html_file) && is_writable(dirname(self::$html_file));

        // Save options

        if (!empty($_POST['opts'])) {
            // Get interface setting
            $interface_pref = App::auth()->prefs()->get('interface');

            $header_color_light = is_string($header_color_light = $_POST['ui_headercolor']) ? $header_color_light : '';
            $header_color_dark  = is_string($header_color_dark = $_POST['ui_headercolor_dark']) ? $header_color_dark : '';

            $interface_pref->put('minidcicon', !empty($_POST['ui_minidcicon']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('movesearchmenu', !empty($_POST['ui_movesearchmenu']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('clonesearchmedia', !empty($_POST['ui_clonesearchmedia']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('hovercollapser', !empty($_POST['ui_hovercollapser']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('pluginconfig', !empty($_POST['ui_pluginconfig']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('switchtheme', !empty($_POST['ui_switchtheme']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('switchfetch', !empty($_POST['ui_switchfetch']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('stickytoolbar', !empty($_POST['ui_stickytoolbar']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('userheadercolor', !empty($_POST['ui_userheadercolor']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('headercolor', App::backend()->themeConfig()->adjustColor($header_color_light), App::userWorkspace()::WS_STRING);
            $interface_pref->put('headercolor_dark', App::backend()->themeConfig()->adjustColor($header_color_dark), App::userWorkspace()::WS_STRING);
            $interface_pref->put('swapaltdescmedia', !empty($_POST['ui_swapaltdescmedia']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('swapaltdescmedia_submit', !empty($_POST['ui_swapaltdescmedia_submit']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('minifythemeresources', !empty($_POST['ui_minifythemeresources']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('themeeditordevmode', !empty($_POST['ui_themeeditordevmode']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('dock', !empty($_POST['ui_dock']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('dockactive', !empty($_POST['ui_dockactive']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('dockautohide', !empty($_POST['ui_dockautohide']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('menusblogprefs', !empty($_POST['ui_menusblogprefs']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('menususerprefs', !empty($_POST['ui_menususerprefs']), App::userWorkspace()::WS_BOOL);
            $interface_pref->put('stickywidgets', !empty($_POST['ui_stickywidgets']), App::userWorkspace()::WS_BOOL);

            App::backend()->notices()->addSuccessNotice(__('Options updated'));
            My::redirect([
                'part' => 'options',
            ]);
        }

        if (!empty($_POST['js'])) {
            // Try to write JS file
            try {
                # Write file
                $js_old_content   = self::$js_content;
                $content          = is_string($content = $_POST['js_content']) ? $content : '';
                self::$js_content = $content . "\n";

                $fp = @fopen(self::$js_file, 'wb');
                if ($fp === false) {
                    throw new Exception(sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$js_file));
                }

                fwrite($fp, self::$js_content);
                fclose($fp);

                $fp = @fopen(self::$js_backup_file, 'wb');
                if ($fp !== false) {
                    // Backup file
                    fwrite($fp, $js_old_content);
                    fclose($fp);
                }

                App::backend()->notices()->addSuccessNotice(__('JS supplemental script updated'));
                My::redirect([
                    'part' => 'js-editor',
                ]);
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        if (!empty($_POST['css'])) {
            // Try to write CSS rule
            try {
                # Write file
                $css_old_content   = self::$css_content;
                $content           = is_string($content = $_POST['css_content']) ? $content : '';
                self::$css_content = $content . "\n";

                $fp = @fopen(self::$css_file, 'wb');
                if ($fp === false) {
                    throw new Exception(sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$css_file));
                }

                fwrite($fp, self::$css_content);
                fclose($fp);

                $fp = @fopen(self::$css_backup_file, 'wb');
                if ($fp !== false) {
                    // Backup file
                    fwrite($fp, $css_old_content);
                    fclose($fp);
                }

                App::backend()->notices()->addSuccessNotice(__('CSS supplemental rules updated'));
                My::redirect([
                    'part' => 'css-editor',
                ]);
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        if (!empty($_POST['po'])) {
            // Try to write PO content
            try {
                # Write file
                $po_old_content   = self::$po_content;
                $content          = is_string($content = $_POST['po_content']) ? $content : '';
                self::$po_content = $content . "\n";

                $fp = @fopen(self::$po_file, 'wb');
                if ($fp === false) {
                    throw new Exception(sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$po_file));
                }

                fwrite($fp, self::$po_content);
                fclose($fp);

                $fp = @fopen(self::$po_backup_file, 'wb');
                if ($fp !== false) {
                    // Backup file
                    fwrite($fp, $po_old_content);
                    fclose($fp);
                }

                App::backend()->notices()->addSuccessNotice(__('PO supplemental l10n updated'));
                My::redirect([
                    'part' => 'po-editor',
                ]);
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        if (!empty($_POST['html'])) {
            // Try to write HTML head directives content
            try {
                # Write file
                $html_old_content   = self::$html_content;
                $content            = is_string($content = $_POST['html_content']) ? $content : '';
                self::$html_content = $content . "\n";

                $fp = @fopen(self::$html_file, 'wb');
                if ($fp === false) {
                    throw new Exception(sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$html_file));
                }

                fwrite($fp, self::$html_content);
                fclose($fp);

                $fp = fopen(self::$html_backup_file, 'wb');
                if ($fp !== false) {
                    // Backup file
                    fwrite($fp, $html_old_content);
                    fclose($fp);
                }

                App::backend()->notices()->addSuccessNotice(__('HTML head supplemental directives updated'));
                My::redirect([
                    'part' => 'html-editor',
                ]);
            } catch (Exception $e) {
                App::error()->add($e->getMessage());
            }
        }

        $part = is_string($part = $_GET['part'] ?? '') ? $part : '';
        if (in_array($part, ['options', 'css-editor', 'js-editor', 'po-editor', 'html-editor'], true)) {
            self::$part = $part;
        }

        if (self::$part === '') {
            self::$part = 'options';
        }

        return true;
    }

    /**
     * Renders the page.
     */
    public static function render(): void
    {
        if (!self::status()) {
            return;
        }

        // Get interface setting
        $interface_pref = App::auth()->prefs()->get('interface');

        $ui_colorsyntax       = $interface_pref->getBool('colorsyntax', false);
        $ui_colorsyntax_theme = '';
        if ($ui_colorsyntax) {
            $ui_colorsyntax_theme = is_string($ui_colorsyntax_theme = $interface_pref->get('colorsyntax_theme')) ?
                $ui_colorsyntax_theme :
                'default';
        }

        $ui_minidcicon = $interface_pref->getBool('minidcicon', false);

        $ui_movesearchmenu   = $interface_pref->getBool('movesearchmenu', false);
        $ui_clonesearchmedia = $interface_pref->getBool('clonesearchmedia', false);

        $ui_hovercollapser = $interface_pref->getBool('hovercollapser', false);

        $ui_pluginconfig = $interface_pref->getBool('pluginconfig', false);

        $ui_switchtheme = $interface_pref->getBool('switchtheme', false);
        $ui_switchfetch = $interface_pref->getBool('switchfetch', false);

        $ui_stickytoolbar = $interface_pref->getBool('stickytoolbar', false);

        $ui_userheadercolor = $interface_pref->getBool('userheadercolor', false);

        $ui_headercolor      = $interface_pref->getStr('headercolor', false);
        $ui_headercolor_dark = $interface_pref->getStr('headercolor_dark', false);

        $ui_swapaltdescmedia        = $interface_pref->getBool('swapaltdescmedia', false);
        $ui_swapaltdescmedia_submit = $interface_pref->getBool('swapaltdescmedia_submit', false);

        $ui_minifythemeresources = $interface_pref->getBool('minifythemeresources', false);
        $ui_themeeditordevmode   = $interface_pref->getBool('themeeditordevmode', false);

        $ui_dock         = $interface_pref->getBool('dock', false);
        $ui_dockactive   = $interface_pref->getBool('dockactive', false);
        $ui_dockautohide = $interface_pref->getBool('dockautohide', false);

        $ui_menusblogprefs = $interface_pref->getBool('menusblogprefs', false);
        $ui_menususerprefs = $interface_pref->getBool('menususerprefs', false);

        $ui_stickywidgets = $interface_pref->getBool('stickywidgets', false);

        $head = App::backend()->page()->jsModal() .
            App::backend()->page()->jsConfirmClose(
                'options-form',
                'css-form',
                'js-form',
                'po-form',
                'html-form'
            ) .
            App::backend()->page()->jsPageTabs(self::$part);
        if ($ui_colorsyntax) {
            $head .= App::backend()->page()->jsLoadCodeMirror($ui_colorsyntax_theme);
        }

        $head .= My::jsLoad('admin.js') .
        My::cssLoad('style.css') .
        App::backend()->page()->jsConfirmClose('options-form', 'css-form', 'js-form', 'po-form', 'html-form');

        App::backend()->page()->openModule(My::name(), $head);

        echo App::backend()->page()->breadcrumb(
            [
                __('System')                       => '',
                __('Tidy administration settings') => '',
            ]
        );
        echo App::backend()->notices()->getNotices();

        // First tab (options)
        echo (new Div('options'))
            ->class('multi-part')
            ->title(__('Options'))
            ->items([
                (new Text('h3', __('Options')))
                    ->class('out-of-screen-if-js'),
                (new Form('options-form'))
                    ->class('multicolumns')
                    ->action(App::backend()->getPageURL())
                    ->method('post')
                    ->fields([
                        (new Note())
                            ->class('warning')
                            ->text(__('These options will be set only for the current user')),
                        (new Fieldset())
                            ->legend(new Legend(__('Header')))
                            ->items([
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_minidcicon', $ui_minidcicon))
                                            ->value(1)
                                            ->label((new Label(__('Use mini Dotclear icon (top left) in header'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_movesearchmenu', $ui_movesearchmenu))
                                            ->value(1)
                                            ->label((new Label(__('Move the search form (main menu) in header'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_switchtheme', $ui_switchtheme))
                                            ->value(1)
                                            ->label((new Label(__('Double click on header to switch theme (not permanent)'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Note())
                                    ->class(['form-note', 'info'])
                                    ->text(sprintf(
                                        __('To permanently change theme go to <a href="%s">your preferences</a>.'),
                                        App::backend()->url()->get('admin.user.preferences') . '#user-options'
                                    )),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_switchfetch', $ui_switchfetch))
                                            ->value(1)
                                            ->label((new Label(__('Add a button in header to stop or run Javascript fetch requests (not permanent)'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_userheadercolor', $ui_userheadercolor))
                                            ->value(1)
                                            ->label((new Label(__('Use an user-defined background color for header'), Label::INSIDE_TEXT_AFTER))),
                                        (new Table())
                                            ->class(['fitcontent', 'secondlevel'])
                                            ->tbody(
                                                (new Tbody())
                                                    ->rows([
                                                        (new Tr())
                                                            ->items([
                                                                (new Td())
                                                                    ->items([
                                                                        (new Label(__('Backgound color for header:'), Label::OL_TF))
                                                                            ->for('ui_headercolor'),
                                                                    ]),
                                                                (new Td())
                                                                    ->items([
                                                                        (new Color('ui_headercolor', $ui_headercolor)),
                                                                    ]),
                                                            ]),
                                                        (new Tr())
                                                            ->items([
                                                                (new Td())
                                                                    ->items([
                                                                        (new Label(__('Backgound color for header (dark mode):'), Label::OL_TF))
                                                                            ->for('ui_headercolor_dark'),
                                                                    ]),
                                                                (new Td())
                                                                    ->items([
                                                                        (new Color('ui_headercolor_dark', $ui_headercolor_dark)),
                                                                    ]),
                                                            ]),
                                                    ])
                                            ),
                                    ]),
                            ]),
                        (new Fieldset())
                            ->legend(new Legend(__('Menu and dock')))
                            ->items([
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_hovercollapser', $ui_hovercollapser))
                                            ->value(1)
                                            ->label((new Label(__('Enabled mouse hover activation on collapser'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_dock', $ui_dock))
                                            ->value(1)
                                            ->label((new Label(__('Display dock with favorites'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Note())
                                    ->class(['form-note', 'info'])
                                    ->text(__('The dock will be hidden on small screens')),
                                (new Para())
                                    ->class('secondlevel')
                                    ->items([
                                        (new Checkbox('ui_dockactive', $ui_dockactive))
                                            ->value(1)
                                            ->label((new Label(__('Report the currently active favorite in the dock'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->class('secondlevel')
                                    ->items([
                                        (new Checkbox('ui_dockautohide', $ui_dockautohide))
                                            ->value(1)
                                            ->label((new Label(__('Automatically hide/show the dock'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Note())
                                    ->class(['form-note', 'info', 'secondlevel'])
                                    ->text(__('The dock will be hidden/shown only if hovering over it is possible')),
                            ]),
                        (new Fieldset())
                            ->legend(new Legend(__('Media manager')))
                            ->items([
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_clonesearchmedia', $ui_clonesearchmedia))
                                            ->value(1)
                                            ->label((new Label(__('Clone the media manager search input in always visible area'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_swapaltdescmedia', $ui_swapaltdescmedia))
                                            ->value(1)
                                            ->label((new Label(__('Add an exchange button between alternative text and media description'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_swapaltdescmedia_submit', $ui_swapaltdescmedia_submit))
                                            ->value(1)
                                            ->label((new Label(__('Submit the form after exchanging the alternative text and media description (only if previous option is enabled)'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                            ]),
                        (new Fieldset())
                            ->legend(new Legend(__('Theme editor')))
                            ->items([
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_minifythemeresources', $ui_minifythemeresources))
                                            ->value(1)
                                            ->label((new Label(__('Minify theme resources modified by the theme editor'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_themeeditordevmode', $ui_themeeditordevmode))
                                            ->value(1)
                                            ->label((new Label(__('Set theme editor in development mode'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Note())
                                    ->class(['form-note', 'info'])
                                    ->text(__('In development mode, custom files will be ignored and theme files will be editable')),
                            ]),
                        (new Fieldset())
                            ->legend(new Legend(__('Tools')))
                            ->items([
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_pluginconfig', $ui_pluginconfig))
                                            ->value(1)
                                            ->label((new Label(__('Move plugin settings link to top of page'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_stickytoolbar', $ui_stickytoolbar))
                                            ->value(1)
                                            ->label((new Label(__('Always display editor toolbar during edition'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_menusblogprefs', $ui_menusblogprefs))
                                            ->value(1)
                                            ->label((new Label(__('Display direct access menus on blog parameters page'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_menususerprefs', $ui_menususerprefs))
                                            ->value(1)
                                            ->label((new Label(__('Display direct access menus on preferences page'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                                (new Para())
                                    ->items([
                                        (new Checkbox('ui_stickywidgets', $ui_stickywidgets))
                                            ->value(1)
                                            ->label((new Label(__('Keep the list of defined widgets visible while scrolling (widget management page)'), Label::INSIDE_TEXT_AFTER))),
                                    ]),
                            ]),
                        (new Para())
                            ->items([
                                (new Submit(['opts'], __('Save')))
                                    ->accesskey('s'),
                                ...My::hiddenFields(),
                            ]),
                    ]),
            ])
            ->render();

        // Second tab (User-defined CSS)
        echo (new Div('css-editor'))
            ->class('multi-part')
            ->title(__('Supplemental CSS'))
            ->items([
                (new Text('h3', __('Supplemental CSS')))
                    ->class('out-of-screen-if-js'),
                (new Form('css-form'))
                    ->action(App::backend()->getPageURL())
                    ->method('post')
                    ->fields([
                        (new Para())
                            ->items([
                                (new Textarea('css_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$css_content))
                                    ->class('maximal')
                                    ->disabled(!self::$css_writable),
                            ]),
                        (new Para())
                            ->items([
                                (self::$css_writable ?
                                    (new Submit(['css'], __('Save')))
                                    ->accesskey('s') : (new Text(null, sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$css_file)))),
                                ...My::hiddenFields(),
                            ]),
                        (new Para())
                            ->items([
                                (new Text(null, __('Note: this supplemental CSS rules will surcharge the default CSS rules.'))),
                            ])
                            ->class('info'),
                        (new Para())
                            ->items([
                                (new Text(null, __('Sample CSS:'))),
                            ]),
                        (new Para())
                            ->items([
                                (new Textarea('css_demo_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$css_demo_content))
                                    ->class('maximal')
                                    ->readonly(true),
                            ]),
                    ]),
            ])
            ->render();

        // Third tab (User-defined JS)
        echo (new Div('js-editor'))
            ->class('multi-part')
            ->title(__('Supplemental JS'))
            ->items([
                (new Text('h3', __('Supplemental JS')))
                    ->class('out-of-screen-if-js'),
                (new Form('js-form'))
                    ->action(App::backend()->getPageURL())
                    ->method('post')
                    ->fields([
                        (new Para())
                            ->items([
                                (new Textarea('js_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$js_content))
                                    ->class('maximal')
                                    ->disabled(!self::$js_writable),
                            ]),
                        (new Para())
                            ->items([
                                (self::$js_writable ?
                                    (new Submit(['js'], __('Save')))
                                    ->accesskey('s') : (new Text(null, sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$js_file)))),
                                ...My::hiddenFields(),
                            ]),
                        (new Para())
                            ->items([
                                (new Text(null, __('Note: this supplemental JS script will surcharge the default JS scripts.'))),
                            ])
                            ->class('info'),
                        (new Para())
                            ->items([
                                (new Text(null, __('Sample JS:'))),
                            ]),
                        (new Para())
                            ->items([
                                (new Textarea('js_demo_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$js_demo_content))
                                    ->class('maximal')
                                    ->readonly(true),
                            ]),
                    ]),
            ])
            ->render();

        // Frouth tab (User-defined PO)
        echo (new Div('po-editor'))
            ->class('multi-part')
            ->title(__('Supplemental PO'))
            ->items([
                (new Text('h3', __('Supplemental PO')))
                    ->class('out-of-screen-if-js'),
                (new Single('hr')),
                (new Form('po-form'))
                    ->action(App::backend()->getPageURL())
                    ->method('post')
                    ->fields([
                        (new Para())
                            ->items([
                                (new Textarea('po_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$po_content))
                                    ->class('maximal')
                                    ->disabled(!self::$po_writable),
                            ]),
                        (new Para())
                            ->items([
                                (self::$po_writable ?
                                    (new Submit(['po'], __('Save')))
                                    ->accesskey('s') : (new Text(null, sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$po_file)))),
                                ...My::hiddenFields(),
                            ]),
                        (new Para())
                            ->items([
                                (new Text(null, __('Note: this supplemental PO l10n will surcharge the default l10n.'))),
                            ])
                            ->class('info'),
                        (new Para())
                            ->items([
                                (new Text(null, __('Sample PO:'))),
                            ]),
                        (new Para())
                            ->items([
                                (new Textarea('po_demo_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$po_demo_content))
                                    ->class('maximal')
                                    ->readonly(true),
                            ]),
                    ]),
            ])
            ->render();

        // Frouth tab (User-defined HTML head)
        echo (new Div('html-editor'))
            ->class('multi-part')
            ->title(__('Supplemental HTML head directives'))
            ->items([
                (new Text('h3', __('Supplemental HTML head directives')))
                    ->class('out-of-screen-if-js'),
                (new Single('hr')),
                (new Form('html-form'))
                    ->action(App::backend()->getPageURL())
                    ->method('post')
                    ->fields([
                        (new Para())
                            ->items([
                                (new Textarea('html_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$html_content))
                                    ->class('maximal')
                                    ->disabled(!self::$html_writable),
                            ]),
                        (new Para())
                            ->items([
                                (self::$html_writable ?
                                    (new Submit(['html'], __('Save')))
                                    ->accesskey('s') : (new Text(null, sprintf(__('Unable to write file %s. Please check the dotclear var folder permissions.'), self::$html_file)))),
                                ...My::hiddenFields(),
                            ]),
                        (new Para())
                            ->items([
                                (new Text(null, __('Note: this supplemental HTML head directives will added to the default HTML head.'))),
                            ])
                            ->class('info'),
                        (new Para())
                            ->items([
                                (new Text(null, __('Sample HTML head:'))),
                            ]),
                        (new Para())
                            ->items([
                                (new Textarea('html_demo_content'))
                                    ->cols(72)
                                    ->rows(25)
                                    ->value(Html::escapeHTML(self::$html_demo_content))
                                    ->class('maximal')
                                    ->readonly(true),
                            ]),
                    ]),
            ])
            ->render();

        if ($ui_colorsyntax) {
            echo
            App::backend()->page()->jsRunCodeMirror(
                [
                    [
                        'name'  => 'editor_css',
                        'id'    => 'css_content',
                        'mode'  => 'css',
                        'theme' => $ui_colorsyntax_theme,
                    ],
                    [
                        'name'  => 'editor_js',
                        'id'    => 'js_content',
                        'mode'  => 'javascript',
                        'theme' => $ui_colorsyntax_theme,
                    ],
                    [
                        'name'  => 'editor_po',
                        'id'    => 'po_content',
                        'mode'  => 'text/plain',
                        'theme' => $ui_colorsyntax_theme,
                    ],
                    [
                        'name'  => 'editor_html',
                        'id'    => 'html_content',
                        'mode'  => 'text/html',
                        'theme' => $ui_colorsyntax_theme,
                    ],
                ]
            );
        }

        App::backend()->page()->closeModule();
    }
}
