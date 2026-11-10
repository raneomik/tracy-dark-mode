<?php

declare(strict_types=1);

namespace Raneomik\TracyDarkMode;

use Nette;
use Nette\DI\Definitions\ServiceDefinition;
use Nette\DI\Definitions\Statement;

final class DarkTracyExtension extends Nette\DI\CompilerExtension
{
    #[\Override]
    public function beforeCompile(): void
    {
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
