<?php

namespace AnioSoftware\EVM\PHP;

enum PHPLogicalPropertyDomain: string implements \JsonSerializable, PHPClassResolvable {
	case kReference          = "reference";

	case kDefinition         = "definition";
	case kDefinitionMetadata = "definitionMetadata";

	case kExpression         = "expression";

	case kLiteral            = "literal";
	case kStringLiteral      = "stringLiteral";
	case kNumberLiteral      = "numberLiteral";
	case kIntegerLiteral     = "integerLiteral";
	case kConstantFetch      = "constantFetch";

	case kNamespace          = "namespace";

	case kType               = "type";
	case kNamedType          = "namedType";
	case kBuiltinType        = "builtinType";
	case kTypeCollection     = "typeCollection";

	case kFunctionAlias      = "functionAlias";
	case kFunctionParameter  = "functionParameter";
	case kFunction           = "function";

	case kManual             = "manual";
	case kManualEnums        = "manualEnums";

	public function getClass(): string {
		return match ($this) {
			self::kReference          => PHPReference::class,

			self::kDefinition         => PHPDefinition::class,
			self::kDefinitionMetadata => PHPDefinitionMetadata::class,

			self::kExpression         => PHPExpression::class,

			self::kLiteral            => PHPLiteral::class,
			self::kStringLiteral      => PHPStringLiteral::class,
			self::kNumberLiteral      => PHPNumberLiteral::class,
			self::kIntegerLiteral     => PHPIntegerLiteral::class,
			self::kConstantFetch      => PHPConstantFetchExpression::class,

			self::kNamespace          => PHPNamespace::class,

			self::kType               => PHPType::class,
			self::kNamedType          => PHPNamedType::class,
			self::kBuiltinType        => PHPBuiltinType::class,
			self::kTypeCollection     => PHPTypeCollection::class,

			self::kFunctionAlias      => PHPFunctionAlias::class,
			self::kFunctionParameter  => PHPFunctionParameter::class,
			self::kFunction           => PHPFunction::class,

			self::kManual             => PHPManual::class,
			self::kManualEnums        => PHPManualEnums::class
		};
	}

	public function jsonSerialize(): mixed {
		return Bits\jsonSerializeEnumObject($this);
	}
}
