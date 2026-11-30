<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

function createStructuredObjectFromJSONObject(
	PHP\PHPStructuredObjectDeserializationContext $context,
	\stdClass $object
): PHP\PHPStructuredObject {
	$domainPathProperty = PHP\PHPLogicalProperty::kLogicalPropertyDomainPath->value;

	if (!\property_exists($object, $domainPathProperty)) {
		throw new \InvalidArgumentException("Object does not have '$domainPathProperty' property.");
	}

	$domainPath = $object->{$domainPathProperty};
	$domainPathParts = \explode("/", $domainPath);
	$domainName = $domainPathParts[\count($domainPathParts) - 1];
	$domain = PHP\PHPLogicalPropertyDomain::from($domainName);
	$class = $domain->getClass();

	if (!\method_exists($class, "fromJsonDecodedObject")) {
		throw new \LogicException("Class '$class' does not implement 'fromJsonDecodedObject'.");
	}

	return $class::fromJsonDecodedObject($context, $object);
}
