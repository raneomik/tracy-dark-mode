<?php

declare(strict_types=1);

// Compiles a container with Tracy's extension and this one, then checks what the app would get.
// Run: php tests/smoke.php   (against any installed nette/di and tracy version)

use Nette\DI\Compiler;
use Nette\DI\ContainerLoader;
use Raneomik\TracyDarkMode\DarkModePanel;
use Raneomik\TracyDarkMode\DarkTracyExtension;
use Tracy\Bridges\Nette\TracyExtension;
use Tracy\Debugger;

require __DIR__ . '/../vendor/autoload.php';

// deprecations too, but not what the libraries silence with @
set_error_handler(
    static fn (int $no, string $message) => error_reporting() & $no ? throw new ErrorException($message) : false
);

$temp = sys_get_temp_dir() . '/tracy-dark-mode-' . getmypid();
// production: the extension stays registered and does nothing
$production = (new ContainerLoader($temp, true))->load(static function (Compiler $compiler): void {
    $compiler->addConfig([
        'parameters' => [
            'debugMode' => false,
        ],
    ]);
    $compiler->addExtension('tracy', new TracyExtension(false, false));
    $compiler->addExtension('tracyDarkMode', new DarkTracyExtension());
}, 'production');
$productionContainer = new $production();
$productionContainer->initialize();
assert(! isset(Debugger::$customCssFiles['darkMode']), 'no stylesheet in production');
assert(null === $productionContainer->getByType(Tracy\Bar::class)->getPanel('darkMode'), 'no toggle in production');

$class = (new ContainerLoader($temp, true))->load(static function (Compiler $compiler): void {
    $compiler->addExtension('tracy', new TracyExtension(true, true));
    $compiler->addExtension('tracyDarkMode', new DarkTracyExtension());
});

$container = new $class();
$container->initialize();

$css = Debugger::$customCssFiles['darkMode'] ?? null;
assert(is_string($css) && is_file($css), 'bluescreen stylesheet registered at startup');
assert($container->getByType(Tracy\Bar::class)->getPanel('darkMode') instanceof DarkModePanel, 'toggle in the bar');

$tab = (new DarkModePanel())->getTab();
assert(str_contains($tab, 'data-tracy-dark-toggle') && str_contains($tab, '<style') && str_contains($tab, '<script'));
assert(str_contains($tab, 'data-tracy-dark-css'), 'the stylesheet the panels opened in a window are given');
assert(str_contains($tab, "startsWith('tracy_debug_panel_')"), 'pop-out hook');

// without Nette
assert(
    Debugger::getBar()
        ->addPanel(new DarkModePanel(), 'darkMode')
        ->getPanel('darkMode') instanceof DarkModePanel
);

array_map(unlink(...), glob($temp . '/*') ?: []);
rmdir($temp);

echo 'OK nette/di ', Composer\InstalledVersions::getPrettyVersion('nette/di'),
    ', tracy ', Composer\InstalledVersions::getPrettyVersion('tracy/tracy'), "\n";
