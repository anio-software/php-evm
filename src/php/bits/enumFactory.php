<?php

namespace AnioSoftware\EVM\PHP\Bits;

function enumFactory(string $enum): \UnitEnum {
	$parts = \explode("::", $enum, 2);

	$classShort = $parts[0];
	$enumName   = $parts[1];

	$className = "AnioSoftware\\EVM\\PHP\\PHP$classShort";

	if (!\enum_exists($className, false)) {
		throw new \InvalidArgumentException("Unknown enum '$className'.");
	}

	$cases = $className::cases();

	foreach ($cases as $case) {
		if ($case->name === $enumName) {
			return $case;
		}
	}

	throw new \LogicException("Unknown enum name '$enumName'.");
}
