<?php

namespace AnioSoftware\EVM\PHP;

interface PHPClassResolvable {
	public function getClass(): string;
	public function resolveFurther(\stdClass $object): ?PHPClassResolvable;
}
