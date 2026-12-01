<?php

namespace AnioSoftware\EVM\PHP\Bits;

function logicalPropertyDomainPathMatches(
	string $domainPath, string $prefix
): bool {
	if ($domainPath === $prefix) {
		return true;
	}

	return \str_starts_with($domainPath, "$prefix/");
}
