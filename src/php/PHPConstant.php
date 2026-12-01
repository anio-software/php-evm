<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPConstant extends PHPDefinition {
	private function __construct(
		PHPDefinitionMetadata $metadata,
		PHPNamespace $namespace,
		string $referenceId,
		string $name
	) {
		parent::__construct(
			PHPDefinitionKind::kConstant,
			$metadata,
			$namespace,
			$referenceId,
			$name
		);
	}

	static public function create(
		PHPDefinitionMetadata $metadata,
		PHPNamespace $namespace,
		string $referenceId,
		string $name
	): self {
		return new self(
			$metadata,
			$namespace,
			$referenceId,
			$name
		);
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$args = PHPDefinitionConstructorParameters::fromJsonDecodedObject($context, $object);

		return self::create(
			metadata    : $args->metadata,
			namespace   : $args->namespace,
			referenceId : $args->referenceId,
			name        : $args->name
		);
	}
}
