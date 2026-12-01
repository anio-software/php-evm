<?php

namespace AnioSoftware\EVM\PHP;

interface PHPStructuredObjectDeserializationResolver {
	public function getClass(): string;
	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver;
}
