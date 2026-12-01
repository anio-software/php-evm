<?php

namespace AnioSoftware\EVM\PHP;

enum PHPExpressionKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kLiteral       = "literal";
	case kPlaceholder   = "placeholder";
	case kRaw           = "raw";
	case kConstantFetch = "constantFetch";
	// ... more to be added

	public function getClass(): string {
		return match ($this) {
			self::kLiteral       => PHPLiteral::class,
			self::kPlaceholder   => PHPPlaceholderExpression::class,
			self::kRaw           => PHPRawExpression::class,
			self::kConstantFetch => PHPConstantFetchExpression::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return match ($this) {
			self::kLiteral => PHPLiteralKind::from($object->{PHPLogicalProperty::kLiteralKind->value}),
			default        => NULL
		};
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
