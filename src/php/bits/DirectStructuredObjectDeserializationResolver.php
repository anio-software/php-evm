<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

final readonly class DirectStructuredObjectDeserializationResolver implements PHP\PHPStructuredObjectDeserializationResolver {
	private function __construct(
		private string $class
	) {}

	public function getClass(): string {
		return $this->class;
	}

	public function resolveFurther(\stdClass $object): ?PHP\PHPStructuredObjectDeserializationResolver {
		return NULL;
	}

	static public function forClass(string $class): self {
		static $instances = [];

		if (!\array_key_exists($class, $instances)) {
			$instances[$class] = new self($class);
		}

		return $instances[$class];
	}
}
