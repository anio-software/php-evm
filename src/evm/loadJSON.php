<?php

namespace AnioSoftware\EVM;

function loadJSON(
	string $manualPath,
	?EVMOptions $options = NULL,
	?int $version = NULL
): EVMLoadResult {
	return load(
		$options ?? EVMOptions::default(),
		new Loader\JSON\Loader($manualPath, $version)
	);
}
