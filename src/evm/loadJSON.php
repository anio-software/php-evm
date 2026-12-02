<?php

namespace AnioSoftware\EVM;

function loadJSON(
	string $manualPath,
	?EVMOptions $options = NULL
): EVMLoadResult {
	return load(
		$options ?? EVMOptions::default(),
		new Loader\JSONv0\Loader($manualPath)
	);
}
