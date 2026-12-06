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

        $nonce = Helpers::getNonce(true) ?? '';
        $assets = \dirname(__DIR__) . '/assets/dark-mode';

        // not a link: the bar stops the propagation of every click on its <a>
        // drawn: the "◐" glyph depends on the fonts of the system
        // strtr, not str_replace: it never rescans the inserted CSS/JS for placeholders
        return strtr(
            <<<'HTML'
                <span data-tracy-dark-toggle role="button" tabindex="0" title="Dark / light theme" style="cursor:pointer">
                    <svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 1.5v11a5.5 5.5 0 0 1 0-11z"/></svg>
                </span>
                <style class="tracy-debug" data-tracy-dark-css{nonce}>{style}</style>
                <script{nonce}>{jsScript}</script>
            HTML,
            [
                '{nonce}' => $nonce,
                '{style}' => file_get_contents($assets . '.css'),
                '{jsScript}' => file_get_contents($assets . '.js'),
            ],
        );
    }

    public function getPanel(): string
    {
        return '';
    }
}
