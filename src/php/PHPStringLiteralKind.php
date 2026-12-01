<?php

namespace AnioSoftware\EVM\PHP;

enum PHPStringLiteralKind: string implements \JsonSerializable, PHPClassResolvable {
	case kSingleQuoted = "singleQuoted";
	case kDoubleQuoted = "doubleQuoted";
	// ... more to be added

	public function getClass(): string {
		return match ($this) {
//			self::kSingleQuoted => PHPSingleQuotedStringLiteral::class,
			self::kDoubleQuoted => PHPDoubleQuotedStringLiteral::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPClassResolvable {
		return NULL;
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
