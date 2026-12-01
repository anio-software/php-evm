<?php

namespace AnioSoftware\EVM\PHP\Bits;

use AnioSoftware\EVM\PHP as PHP;

function getInitialResolverForDomainPath(
	string $domainPath,
	\stdClass $object
): ?PHP\PHPStructuredObjectDeserializationResolver {
	return match (true) {
		$domainPath === "manual" => DirectStructuredObjectDeserializationResolver::forClass(
			PHP\PHPManual::class
		),

		$domainPath === "namespace" => DirectStructuredObjectDeserializationResolver::forClass(
			PHP\PHPNamespace::class
		),

		$domainPath === "functionParameter" => DirectStructuredObjectDeserializationResolver::forClass(
			PHP\PHPFunctionParameter::class
		),

		logicalPropertyDomainPathMatches($domainPath, "reference/definition") => PHP\PHPDefinitionKind::from(
			$object->{PHP\PHPLogicalProperty::kDefinitionKind->value}
		),

		logicalPropertyDomainPathMatches($domainPath, "type") => PHP\PHPTypeKind::from(
			$object->{PHP\PHPLogicalProperty::kTypeKind->value}
		),

		logicalPropertyDomainPathMatches($domainPath, "expression") => PHP\PHPExpressionKind::from(
			$object->{PHP\PHPLogicalProperty::kExpressionKind->value}
		),

		default => NULL
	};
}
