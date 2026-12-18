<?php

declare(strict_types=1);

namespace Raneomik\TracyDarkMode;

use Nette\DI\Attributes\Hook;
use Nette\DI\CompilerExtension;
use Nette\DI\Definitions\ServiceDefinition;
use Nette\DI\Definitions\Statement;
use Nette\DI\Phase;

final class DarkTracyExtension extends CompilerExtension
{
    #[Hook(Phase::Register)]
    public function register(): void
    {
        $builder = $this->getContainerBuilder();
        // production: no bar, no bluescreen, nothing to theme (installed without --dev, the extension stays registered)
        if (false === ($builder->parameters['debugMode'] ?? true)) {
            return;
        }

        $this->initialization->addBody(
            'Tracy\Debugger::$customCssFiles[?] = ?;',
            ['darkMode', \dirname(__DIR__) . '/assets/dark-mode.css'],
        );

        if (false === $builder->hasDefinition('tracy.bar')) {
            return;
        }

        $bar = $builder->getDefinition('tracy.bar');
        \assert($bar instanceof ServiceDefinition);

        $bar->addSetup('addPanel', [new Statement(DarkModePanel::class), 'darkMode']);
    }
}
