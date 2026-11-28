<?php

namespace AnioSoftware\EVM\PHP\Bits;

function jsonSerializeEnumObject(\UnitEnum $enum): string {
	$class = \get_class($enum);
	$classPrefix = "AnioSoftware\\EVM\\PHP\\PHP";

	if (!\str_starts_with($class, $classPrefix)) {
		throw new \LogicException("Attempt to serialize unknown enum class '$class'.");
	}

	$classShort = \substr($class, \strlen($classPrefix));

	return $classShort."::".$enum->name;
}
