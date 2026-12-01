<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPDefinitionConstructorParameters {
	public function __construct(
		public PHPDefinitionKind $kind,
		public PHPDefinitionMetadata $metadata,
		public PHPNamespace $namespace,
		public string $referenceId,
		public string $name
	) {}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): self {
		$qualifiedName = $context->phpManual->parseQualifiedName(
			$object->{PHPLogicalProperty::kDefinitionFullyQualifiedName->value}
		);

		return new self(
			PHPDefinitionKind::from($object->{PHPLogicalProperty::kDefinitionKind->value}),
			PHPDefinitionMetadata::fromJsonDecodedObject(
				$context,
				$object->{PHPLogicalProperty::kDefinitionMetadata->value}
			),
			$context->phpManual->getOrCreateNamespace($qualifiedName->namespace),
			$object->{PHPLogicalProperty::kReferenceId->value},
			$object->{PHPLogicalProperty::kDefinitionName->value}
		);
	}
}
