<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

final readonly class DirectStructuredObjectDeserializationResolver implements PHP\PHPStructuredObjectDeserializationResolver {
	public function __construct(
		private string $class
	) {}

	public function getClass(): string {
		return $this->class;
	}

	public function resolveFurther(\stdClass $object): ?PHP\PHPStructuredObjectDeserializationResolver {
		return NULL;
	}
}
