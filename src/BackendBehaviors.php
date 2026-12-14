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
use Dotclear\Core\Backend\Favorites;
use Dotclear\Core\Backend\Icon;
use Dotclear\Helper\File\Files;
use Dotclear\Helper\File\Path;
use Dotclear\Helper\Html\Form\Div;
use Dotclear\Helper\Html\Form\Link;
use Exception;
use JShrink\Minifier;

class BackendBehaviors
{
    public static function adminPreferencesHeaders(): string
    {
        if (App::auth()->prefs()->get('interface')->getBool('menususerprefs', false)) {
            return
                My::cssLoad('user_prefs.css') .
                App::backend()->page()->jsJson('tidyadmin_userprefs', [
                    'goto' => __('Goto:'),
                ]) .
                My::jsLoad('user_prefs.js');
        }

        return '';
    }

    public static function adminBlogPreferencesHeaders(): string
    {
        if (App::auth()->prefs()->get('interface')->getBool('menusblogprefs', false)) {
            return
                My::cssLoad('blog_prefs.css') .
                App::backend()->page()->jsJson('tidyadmin_blogprefs', [
                    'goto' => __('Goto:'),
                ]) .
                My::jsLoad('blog_prefs.js');
        }

        return '';
    }

    public static function adminPageHTMLHead(bool $main = false): string
    {
        // Reduce home button
        if (App::auth()->prefs()->get('interface')->getBool('minidcicon', false)) {
            echo
            My::cssLoad('dcicon.css') .
                My::jsLoad('dcicon.js');
        }

        // Load search form (menu) repositioning helper
        if (App::auth()->prefs()->get('interface')->getBool('movesearchmenu', false)) {
            echo
            My::cssLoad('search_menu.css') .
                My::jsLoad('search_menu.js');
        }

        // Load search form (media) repositioning helper
        if (App::auth()->prefs()->get('interface')->getBool('clonesearchmedia', false)) {
            $request_uri = isset($_SERVER['REQUEST_URI']) && is_string($request_uri = $_SERVER['REQUEST_URI']) ? $request_uri : '';
            if ((bool) preg_match('/' . preg_quote(App::backend()->url()->get('admin.media'), '/') . '&?/', $request_uri)) {
                echo
                My::cssLoad('search_media.css') .
                    My::jsLoad('search_media.js');
            }
        }

        // Add hover detection on collapser
        if (App::auth()->prefs()->get('interface')->getBool('hovercollapser', false)) {
            echo
            My::jsLoad('hover_collapser.js');
        }

        // Move plugin settings link to top
        if (App::auth()->prefs()->get('interface')->getBool('pluginconfig', false)) {
            echo
            My::cssLoad('plugin_config.css') .
                My::jsLoad('plugin_config.js');
        }

        // Allow double click on header to switch theme
        if (App::auth()->prefs()->get('interface')->getBool('switchtheme', false)) {
            echo
            My::jsLoad('switch_theme.js');
        }

        // Switch fetch requests
        if (App::auth()->prefs()->get('interface')->getBool('switchfetch', false)) {
            echo
            App::backend()->page()->jsJson('tidyadmin_switch_fetch', [
                'on'  => __('Enable Javascript fetch requests (not permanent)'),
                'off' => __('Disable Javascript fetch requests (not permanent)'),
            ]) .
                My::cssLoad('switch_fetch.css') .
                My::jsLoad('switch_fetch.js');
        }

        // Always display legacy editor toolbar
        if (App::auth()->prefs()->get('interface')->getBool('stickytoolbar', false)) {
            echo
            My::cssLoad('sticky_toolbar.css');
        }

        // Header color
        if (App::auth()->prefs()->get('interface')->getBool('userheadercolor', false)) {
            // Prepare header color
            $light             = App::auth()->prefs()->get('interface')->getStr('headercolor', false);
            $dark              = App::auth()->prefs()->get('interface')->getStr('headercolor_dark', false);
            $header_background = sprintf(
                'light-dark(%s, %s)',
                $light,
                $dark
            );

            $isBrightColor = function (
                string $color,  // Must be in hexadecimal form (ex: #ab65c3), with or without # prefix ; may be shorten (ex: #fff)
            ): bool {
                $color = trim($color, '#');
                if (strlen($color) === 3) {
                    $color .= $color;
                }

                // Calculate the brightness of the color
                $red   = hexdec(substr($color, 0, 2));
                $green = hexdec(substr($color, 2, 2));
                $blue  = hexdec(substr($color, 4, 2));

                $brightness = (($red * 299) + ($green * 587) + ($blue * 114)) / 1000;

                // Return true if color is light, false if dark
                return $brightness >= 128;
            };

            // We will use white or black color, depending on braightness of background
            $header_color = sprintf(
                'light-dark(%s, %s)',
                $isBrightColor($light) ? '#000' : '#fff',
                $isBrightColor($dark) ? '#000' : '#fff',
            );

            // Add theme-color (see https://www.matuzo.at/blog/html-boilerplate)
            if ($dark !== $light) {
                $format = '<meta name="theme-color" content="%s" media="(prefers-color-scheme: %s)">';
                $head   = sprintf($format, $dark, 'dark') . "\n" . sprintf($format, $light, 'light') . "\n";
            } else {
                $head = sprintf('<meta name="theme-color" content="%s">', $light);
            }

            echo
            $head .
                App::backend()->page()->jsJson('tidyadmin', [
                    'header_color'      => $header_color,
                    'header_background' => $header_background,
                ]) .
                My::cssLoad('header_color.css') .
                My::jsLoad('header_color.js');
        }

        // Swap alt/desc of media details
        if (App::auth()->prefs()->get('interface')->getBool('swapaltdescmedia', false)) {
            echo
            App::backend()->page()->jsJson('tidyadmin_alt', [
                'auto_submit' => App::auth()->prefs()->get('interface')->getBool('swapaltdescmedia_submit', false),
            ]) .
                My::cssLoad('swap_alt_desc_media.css') .
                My::jsLoad('swap_alt_desc_media.js');
        }

        if (App::auth()->prefs()->get('interface')->getBool('stickywidgets', false)) {
            echo
            My::cssLoad('widgets.css');
        }

        // User defined head directives
        if (file_exists(Path::real(App::config()->varRoot()) . '/plugins/' . My::id() . '/admin.html')) {
            echo trim((string) file_get_contents(Path::real(App::config()->varRoot()) . '/plugins/' . My::id() . '/admin.html')) . "\n";
        }

        // User defined CSS rules
        if (file_exists(Path::real(App::config()->varRoot()) . '/plugins/' . My::id() . '/admin.css')) {
            echo App::backend()->page()->cssLoad(urldecode(App::backend()->page()->getVF('plugins/' . My::id() . '/admin.css')));
        }

        // User defined Javascript
        if (file_exists(Path::real(App::config()->varRoot()) . '/plugins/' . My::id() . '/admin.js')) {
            echo App::backend()->page()->jsLoad(urldecode(App::backend()->page()->getVF('plugins/' . My::id() . '/admin.js')));
        }

        if ($main && App::auth()->prefs()->get('interface')->getBool('dock', false)) {
            // Display favorites in dock
            echo
            My::cssLoad('dock.css') .
                My::jsLoad('dock.js');
        }

        return '';
    }

    public static function adminPageHTMLBody(bool $main = false): string
    {
        if ($main && App::auth()->prefs()->get('interface')->getBool('dock', false)) {
            // Display favorites in dock

            $show_active = App::auth()->prefs()->get('interface')->getBool('dockactive', false);

            $url     = htmlspecialchars_decode(App::backend()->url()->get('admin.home'));
            $pattern = '@' . preg_quote($url, '@') . '(&.*)?' . '$@';

            $request_uri = is_string($request_uri = $_SERVER['REQUEST_URI']) ? $request_uri : '';

            /**
             * @var array<string, array{string, string, Icon, string}>
             *
             * List of dock icons (user favorites)
             *
             * items structure:
             * [0] = title
             * [1] = url
             * [2] = icons
             * [3] = class
             */
            $dashboardIcons = [
                'home' => [
                    __('Go to dashboard'),
                    App::backend()->url()->get('admin.home'),
                    (new Icon('style/dashboard.svg', 'style/dashboard-dark.svg', __('Go to dashboard'))),
                    $show_active ? ((bool) preg_match($pattern, $request_uri) ? 'active' : '') : '',
                ],
            ];

            // Get user favorites
            $favorites = App::backend()->favorites()->getUserFavorites();
            foreach ($favorites as $favorite_id => $favorite) {
                $url     = htmlspecialchars_decode((string) $favorite->url());
                $pattern = '@' . preg_quote($url, '@') . '(&.*)?' . '$@';
                $icon    = $favorite->dashboardIcon();
                if ($icon !== null) {
                    $dashboardIcons[$favorite_id] = [
                        (string) $favorite->title(),
                        (string) $favorite->url(),
                        $icon,
                        $show_active ? ((bool) preg_match($pattern, $request_uri) ? 'active' : '') : '',
                    ];
                }
            }

            echo (new Div('dock'))
                ->class(App::auth()->prefs()->get('interface')->getBool('dockautohide', false) ? 'autohide' : '')
                ->items(
                    array_map(
                        fn (string $id, array $info) => (new Link('icon-process-' . $id . '-dock'))
                            /*
                             * $info item structure:
                             * [0] = title
                             * [1] = url
                             * [2] = icons (usually array (light/dark))
                             * [3] = class
                             */
                            ->href($info[1])
                            ->title($info[0])
                            ->class($info[3])
                            ->items([
                                (new Div())
                                    ->items([
                                        $info[2]->getComponent(),
                                    ]),
                            ]),
                        array_keys($dashboardIcons),
                        array_values($dashboardIcons)
                    )
                )
                ->render();
        }

        return '';
    }

    public static function adminDashboardFavorites(Favorites $favorites): string
    {
        $favorites->register(My::id(), [
            'title'          => __('Tidy Administration'),
            'url'            => My::manageUrl(),
            'menu-icon'      => My::icon(),
            'dashboard-icon' => My::icon(),
        ]);

        return '';
    }

    protected static function getMinifiedFile(string $file): string
    {
        if ($file !== '') {
            $extension     = Files::getExtension($file);
            $minified_base = substr($file, 0, strlen($file) - strlen($extension) - 1);
            if (Files::getExtension($minified_base) !== 'min') {
                return $minified_base . '.min.' . $extension;
            }
        }

        return '';
    }

    protected static function basicCSSMinify(string $css): string
    {
        // 1. Remove comments
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);

        // 2. Reduce multiple whitespaces
        $css = preg_replace('/\s+/', ' ', (string) $css);

        // 2. Remove newlines
        $css = str_replace(["\r\n", "\r", "\n", "\t"], '', (string) $css);

        return trim($css);
    }

    public static function themeEditorWriteFile(string $file, string $type): string
    {
        // List of supported extension for minification
        $types = ['js', 'css'];

        if (App::auth()->prefs()->get('interface')->getBool('minifythemeresources', false) && in_array($type, $types, true)) {
            try {
                $minified_file = self::getMinifiedFile($file);

                // First delete existing minified version
                if (
                    $minified_file !== ''
                    && file_exists($minified_file)
                    && is_writable($minified_file)
                ) {
                    unlink($minified_file);
                }

                // Then try to minify it
                $content = file_get_contents($file);
                if ($content !== false) {
                    $minified = match ($type) {
                        'js'  => (string) Minifier::minify($content, ['flaggedComments' => false]),
                        'css' => self::basicCSSMinify($content),
                    };

                    if ($content !== $minified && $minified !== '') {
                        // Write the minified script
                        if (($fp = fopen($minified_file, 'wb')) === false) {
                            throw new Exception(sprintf('Unable to open file %s', $minified_file));
                        }

                        fwrite($fp, $minified);
                        fclose($fp);
                    } else {
                        throw new Exception(sprintf('Unable to read file %s', $file));
                    }
                }
            } catch (Exception) {
                // Ignore exception, the minified version is not mandatory
            }
        }

        return '';
    }

    public static function themeEditorDeleteFile(string $file, string $type): string
    {
        if (App::auth()->prefs()->get('interface')->getBool('minifythemeresources', false) && ($type === 'js' || $type === 'css')) {
            try {
                $minified_file = self::getMinifiedFile($file);

                // First delete existing minified version
                if (
                    $minified_file !== ''
                    && file_exists($minified_file)
                    && is_writable($minified_file)
                ) {
                    unlink($minified_file);
                }
            } catch (Exception) {
                // Ignore exception, the minified version is not mandatory
            }
        }

        return '';
    }

    public static function themeEditorDevMode(): string
    {
        if (App::auth()->prefs()->get('interface')->getBool('themeeditordevmode', false)) {
            // Will put theme editor in development mode
            return 'DEV';
        }

        return '';
    }
}
