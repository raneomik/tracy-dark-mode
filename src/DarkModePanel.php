<?php

declare(strict_types=1);

namespace Raneomik\TracyDarkMode;

use Tracy\Helpers;
use Tracy\IBarPanel;

final class DarkModePanel implements IBarPanel
{
    public function getTab(): string
    {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) || isset($_SERVER['HTTP_X_TRACY_AJAX'])) {
            return '';
        }

        $nonce = Helpers::getNonce(true);
        $assets = \dirname(__DIR__) . '/assets/dark-mode';

        // not a link: the bar stops the propagation of every click on its <a>
        return '<span data-tracy-dark-toggle role="button" tabindex="0" title="Dark / light theme" style="cursor:pointer">'
            // drawn: the "◐" glyph depends on the fonts of the system
            . '<svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 1.5v11a5.5 5.5 0 0 1 0-11z"/></svg></span>'
            . '<style class="tracy-debug"' . $nonce . '>' . file_get_contents($assets . '.css') . '</style>'
            . '<script' . $nonce . '>' . file_get_contents($assets . '.js') . '</script>';
    }

    public function getPanel(): string
    {
        return '';
    }
}
