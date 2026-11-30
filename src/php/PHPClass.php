<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPClass extends PHPDefinition {
	private PHPLogicalPropertySet $props;

	private function __construct(
		PHPDefinitionMetadata $metadata,
		PHPNamespace $namespace,
		string $referenceId,
		string $name
	) {
		parent::__construct(
			PHPDefinitionKind::kClass,
			$metadata,
			$namespace,
			$referenceId,
			$name
		);

		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			parent::getLogicalPropertySet(),
			PHPLogicalPropertyDomain::kClass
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
		return new self(
			$metadata,
			$namespace,
			$referenceId,
			$name
		);
	}
}
