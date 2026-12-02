<?php

namespace AnioSoftware\EVM;

function loadXML(
	string $manualPath,
	?EVMOptions $options = NULL
): EVMLoadResult {
	return load(
		$options ?? EVMOptions::default(),
		new Loader\XMLv0\Loader($manualPath)
	);
}
