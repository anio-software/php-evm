<?php

namespace AnioSoftware\EVM\PHP;

enum PHPNumberLiteralKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kFloat   = "float";
	case kInteger = "integer";

	public function getClass(): string {
		return match ($this) {
			self::kFloat   => PHPFloatLiteral::class,
			self::kInteger => PHPIntegerLiteral::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return NULL;
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
