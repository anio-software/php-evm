<?php

namespace AnioSoftware\EVM;

function loadXML(
	string $manualPath,
	?EVMOptions $options = NULL
): EVMLoadResult {
	return load(
		$options ?? EVMOptions::default(),
		new Loader\XML\Loader($manualPath)
	);
}
