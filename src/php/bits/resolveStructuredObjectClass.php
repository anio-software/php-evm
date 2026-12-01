<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

function resolveStructuredObjectClass(
	\stdClass $object
): ?string {
	$domainPathProperty = PHP\PHPLogicalProperty::kLogicalPropertyDomainPath->value;

	if (!\property_exists($object, $domainPathProperty)) {
		throw new \InvalidArgumentException("Object does not have '$domainPathProperty' property.");
	}

	$domainPath = $object->{$domainPathProperty};
	$resolver = getInitialResolverForDomainPath($domainPath, $object);

	if ($resolver === NULL) {
		throw new \LogicException("No initial resolver found for '$domainPath'.");
	}

	while (($next = $resolver->resolveFurther($object)) !== null) {
		$resolver = $next;
	}

	return $resolver->getClass();
}
