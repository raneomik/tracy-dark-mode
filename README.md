Tracy dark mode
===============

🌗 Dark theme for the [Tracy](https://tracy.nette.org) bar, its panels (third-party ones too) and the bluescreen.
It follows the system (`prefers-color-scheme`); the half-moon tab of the bar switches and remembers the choice (`localStorage`).
Works with Tracy 2.11.4 to 2.13 (where the bar and the bluescreen live in shadow roots).

```shell
composer require --dev raneomik/tracy-dark-mode
```

With Nette, register the extension:

```neon
extensions:
    tracyDarkMode: Raneomik\TracyDarkMode\DarkTracyExtension
```

The extension themes the bar, its panels and the bluescreens raised once the container has started.
To also cover a panel opened in a window and an earlier bluescreen, add the stylesheet before `enableTracy()`
(Tracy serves its own assets as soon as it is enabled, before any DI extension runs):

```php
Tracy\Debugger::$customCssFiles['darkMode'] = 'vendor/raneomik/tracy-dark-mode/assets/dark-mode.css';
```

Without Nette, the stylesheet line above and the toggle are all it takes:

```php
Tracy\Debugger::getBar()->addPanel(new Raneomik\TracyDarkMode\DarkModePanel, 'darkMode');
```

How: Tracy's colours are hard-coded, so the bar, each panel and the bluescreen are inverted as a whole
(`filter: invert() hue-rotate()`), pictures and `dumpTheme: dark` dumps excepted. No panel needs to know about it.
