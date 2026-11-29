<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

$result = EVM\load(
	new EVM\EVMOptions,
	new EVM\Loader\XMLv0\Loader(
		manualPath: __DIR__."/example/manual.xml"
	)
);

\fwrite(\STDERR, $result->statistics->toString());

echo \json_encode(
	$result->phpManual, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES
)."\n";
