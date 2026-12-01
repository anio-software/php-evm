<?php

namespace AnioSoftware\EVM\PHP;

enum PHPTypeKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kBuiltin      = "builtin";
	case kNamed        = "named";
	case kUnion        = "union";
	case kIntersection = "intersection";
	case kUnspecified  = "unspecified";
	case kUnknown      = "unknown";

	public function getClass(): string {
		return match ($this) {
			self::kBuiltin      => PHPBuiltinType::class,
			self::kNamed        => PHPNamedType::class,
			self::kUnion        => PHPUnionType::class,
			self::kIntersection => PHPIntersectionType::class,
			self::kUnspecified  => PHPUnspecifiedType::class,
			self::kUnknown      => PHPUnknownType::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return NULL;
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
