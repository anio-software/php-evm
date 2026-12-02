#!/usr/bin/env php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/../evm/index.php";

if (\sizeof($argv) !== 2) {
	\fwrite(\STDERR, "Usage: fromJSON.php <path-to-manual.json>\n");
	\exit(2);
}

$result = EVM\load(
	new EVM\EVMOptions,
	new EVM\Loader\JSONv0\Loader(
		manualPath: $argv[1]
	)
);

\fwrite(\STDERR, $result->statistics->toString());
