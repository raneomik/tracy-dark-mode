<?php

declare(strict_types=1);

namespace Raneomik\NetteTracyDarkMode;

use Nette;
use Nette\DI\Definitions\ServiceDefinition;
use Nette\DI\Definitions\Statement;

/**
 * Dark theme for the Tracy bar, its panels and the bluescreen, with a toggle in the bar.
 */
final class DarkTracyExtension extends Nette\DI\CompilerExtension
{
    // beforeCompile() and $this->initialization: the only API shared by nette/di 3.2 and 3.3,
    // whose #[Hook] attributes and onStartup() do not exist in 3.2
    #[\Override]
    public function beforeCompile(): void
    {
        // for the bluescreen, which reads this list when it renders. Set when the container starts, not here:
        // a cached container never runs its extensions again. Keyed: a worker does not add it twice.
        // The bar gets the theme from DarkModePanel.
        $this->initialization->addBody(
            'Tracy\Debugger::$customCssFiles[?] = ?;',
            ['darkMode', \dirname(__DIR__) . '/assets/dark-mode.css'],
        );

        $builder = $this->getContainerBuilder();
        if (false === $builder->hasDefinition('tracy.bar')) {
            return;
        }

        $bar = $builder->getDefinition('tracy.bar');
        \assert($bar instanceof ServiceDefinition);

        $bar->addSetup('addPanel', [new Statement(DarkModePanel::class), 'darkMode']);
    }
}
