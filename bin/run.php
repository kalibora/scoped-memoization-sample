#!/usr/bin/env php
<?php

use Symfony\Component\Console\Application;

$application = require dirname(__DIR__) . '/config/application.php';
assert($application instanceof Application);

$application->run();
