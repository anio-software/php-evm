<?php

namespace AnioSoftware\EVM\PHP;

enum PHPDefinitionKind: string implements \JsonSerializable, PHPStructuredObjectDeserializationResolver {
	case kClass         = "class";
	case kInterface     = "interface";
	case kEnum          = "enum";
	case kConstant      = "constant";
	case kFunction      = "function";
	case kFunctionAlias = "functionAlias";

	public function getClass(): string {
		return match ($this) {
			self::kClass         => PHPClass::class,
			self::kInterface     => PHPInterface::class,
			self::kEnum          => PHPEnum::class,
			self::kConstant      => PHPConstant::class,
			self::kFunction      => PHPFunction::class,
			self::kFunctionAlias => PHPFunctionAlias::class
		};
	}

	public function resolveFurther(\stdClass $object): ?PHPStructuredObjectDeserializationResolver {
		return NULL;
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
