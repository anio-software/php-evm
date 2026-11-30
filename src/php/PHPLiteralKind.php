<?php

namespace AnioSoftware\EVM\PHP;

enum PHPLiteralKind: string implements \JsonSerializable, PHPClassResolvable {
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

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
