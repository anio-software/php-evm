<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/src/evm/index.php";

$result = EVM\loadXML(__DIR__."/example/manual.xml");

\fwrite(\STDERR, $result->statistics->toString());

echo \json_encode(
	$result->phpManual, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES
)."\n";
