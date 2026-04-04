<?php

use App\Command;
use DI\Container;
use Symfony\Component\Console\Application;

require dirname(__DIR__) . '/vendor/autoload.php';

$container = require dirname(__DIR__) . '/config/container.php';
assert($container instanceof Container);

$application = new Application();
$application->setName('scoped-memoization-sample');

$command = $container->get(Command\MainCommand::class);
$application->addCommand($command);
$application->setDefaultCommand($command->getName() ?? '', isSingleCommand: true);

return $application;
