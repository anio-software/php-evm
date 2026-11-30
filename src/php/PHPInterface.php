<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPInterface extends PHPDefinition {
	private PHPLogicalPropertySet $props;

	private function __construct(
		PHPDefinitionMetadata $metadata,
		PHPNamespace $namespace,
		string $referenceId,
		string $name
	) {
		parent::__construct(
			PHPDefinitionKind::kInterface,
			$metadata,
			$namespace,
			$referenceId,
			$name
		);

		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			parent::getLogicalPropertySet(),
			PHPLogicalPropertyDomain::kInterface
		)
		->finalize();
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return $this->props;
	}

	static public function create(
		PHPDefinitionMetadata $metadata,
		PHPNamespace $namespace,
		string $referenceId,
		string $name
	): self {
		return new self($metadata, $namespace, $referenceId, $name);
	}
}
