<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

function createStructuredObjectFromJSONObject(
	PHP\PHPStructuredObjectDeserializationContext $context,
	\stdClass $object
): PHP\PHPStructuredObject {
	$class = resolveStructuredObjectClass($object);

	if ($class === NULL) {
		throw new \LogicException("Unable to map object to a concrete class.");
	} else if (!\method_exists($class, "fromJsonDecodedObject")) {
		throw new \LogicException("Class '$class' does not implement 'fromJsonDecodedObject'.");
	}

	return $class::fromJsonDecodedObject($context, $object);
}
