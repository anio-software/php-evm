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
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		$qualifiedName = $context->phpManual->parseQualifiedName(
			$accessor->getProperty(PHPLogicalProperty::kDefinitionFullyQualifiedName)
		);

		return new self(
			PHPDefinitionKind::from($accessor->getProperty(PHPLogicalProperty::kDefinitionKind)),
			PHPDefinitionMetadata::fromJsonDecodedObject(
				$context,
				$accessor->getProperty(PHPLogicalProperty::kDefinitionMetadata)
			),
			$context->phpManual->getOrCreateNamespace($qualifiedName->namespace),
			$accessor->getProperty(PHPLogicalProperty::kReferenceId),
			$accessor->getProperty(PHPLogicalProperty::kDefinitionName)
		);
	}
}
