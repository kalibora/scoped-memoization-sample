<?php

use App\Command;
use DI\Container;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

require dirname(__DIR__) . '/vendor/autoload.php';

$container = require dirname(__DIR__) . '/config/container.php';
assert($container instanceof Container);

$application = new Application();
$application->setName('scoped-memoization-sample');

foreach ([
    Command\Pattern1Command::class,
    Command\Pattern2Command::class,
] as $class) {
    $command = $container->get($class);
    assert($command instanceof SymfonyCommand);
    $application->addCommand($command);
}

return $application;
