<?php

require_once 'vendor/autoload.php';

use Name\Plib\BigPizzaStore;

$store = new BigPizzaStore();

$store->orderPizza('hawaiian');
echo PHP_EOL;

$store->orderPizza('pepperoni');
echo PHP_EOL;

$store->orderPizza('four_cheese');