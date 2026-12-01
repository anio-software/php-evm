<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPStructuredObjectJSONAccessor {
	public function __construct(
		private \stdClass $object
	) {}

	public function getObject(): \stdClass {
		return $this->object;
	}

	public function getProperty(PHPLogicalProperty $prop): mixed {
		if (!\property_exists($this->object, $prop->value)) {
			throw new \InvalidArgumentException(
				"Object does not have property '{$prop->value}'."
			);
		}

		return $this->object->{$prop->value};
	}
}
