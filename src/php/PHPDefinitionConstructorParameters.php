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
		return new self(
			PHPDefinitionKind::from($object->{PHPLogicalProperty::kDefinitionKind->value}),
			PHPDefinitionMetadata::fromJsonDecodedObject(
				$context,
				$object->{PHPLogicalProperty::kDefinitionMetadata->value}
			),
			PHPNamespace::fromName(
				$context->globalNamespace,
				$object->{PHPLogicalProperty::kDefinitionFullyQualifiedName->value}
			),
			$object->{PHPLogicalProperty::kReferenceId->value},
			$object->{PHPLogicalProperty::kDefinitionName->value}
		);
	}
}
