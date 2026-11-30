<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPStructuredObjectDeserializationContext {
	public function __construct(
		public PHPManual $phpManual
	) {}
}
