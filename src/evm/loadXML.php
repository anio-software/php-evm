<?php

namespace AnioSoftware\EVM;

function loadXML(
	string $manualPath,
	?EVMOptions $options = NULL,
	?int $version = NULL
): EVMLoadResult {
	return load(
		$options ?? EVMOptions::default(),
		new Loader\XML\Loader($manualPath, $version)
	);
}
