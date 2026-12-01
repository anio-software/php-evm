<?php

namespace AnioSoftware\EVM\PHP;

enum PHPLiteralKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kNull    = "null";
	case kBoolean = "boolean";
	case kNumber  = "number";
	case kString  = "string";
	// ... more to be added

	public function getClass(): string {
		return match ($this) {
			self::kNull    => PHPNullLiteral::class,
			self::kBoolean => PHPBooleanLiteral::class,
			self::kNumber  => PHPNumberLiteral::class,
			self::kString  => PHPStringLiteral::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return match ($this) {
			self::kNumber => PHPNumberLiteralKind::from($object->{PHPLogicalProperty::kNumberLiteralKind->value}),
			self::kString => PHPStringLiteralKind::from($object->{PHPLogicalProperty::kStringLiteralKind->value}),
			default       => NULL
		};
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
