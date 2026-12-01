<?php

namespace AnioSoftware\EVM\PHP;

enum PHPStringLiteralKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kSingleQuoted = "singleQuoted";
	case kDoubleQuoted = "doubleQuoted";
	// ... more to be added

	public function getClass(): string {
		return match ($this) {
//			self::kSingleQuoted => PHPSingleQuotedStringLiteral::class,
			self::kDoubleQuoted => PHPDoubleQuotedStringLiteral::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return NULL;
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
