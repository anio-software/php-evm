#!/usr/bin/env php
<?php

use AnioSoftware\EVM as EVM;

require_once __DIR__."/../evm/index.php";

if (\sizeof($argv) !== 2) {
	\fwrite(\STDERR, "Usage: loopback.php <path-to-manual.xml>\n");
	\exit(2);
}

$result1 = EVM\loadXML($argv[1]);

$tmpJsonOutputFilePath1 = \tempnam(\sys_get_temp_dir(), "AnioSoftware");
$tmpJsonOutputFilePath2 = \tempnam(\sys_get_temp_dir(), "AnioSoftware");

\file_put_contents($tmpJsonOutputFilePath1, $result1->phpManual->toCanonicalJson()."\n");

$result2 = EVM\loadJSON($tmpJsonOutputFilePath1);

\file_put_contents($tmpJsonOutputFilePath2, $result2->phpManual->toCanonicalJson()."\n");

$hash1 = \hash_file("sha256", $tmpJsonOutputFilePath1);
$hash2 = \hash_file("sha256", $tmpJsonOutputFilePath2);

\unlink($tmpJsonOutputFilePath1);
\unlink($tmpJsonOutputFilePath2);

if ($hash1 !== $hash2) {
	\fwrite(\STDERR, "Error\n");

	exit(2);
}

echo "OK $hash1 === $hash2\n";
