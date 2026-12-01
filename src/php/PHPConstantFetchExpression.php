<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPConstantFetchExpression extends PHPExpression {
	private PHPLogicalPropertySet $props;

	public function __construct(
		private PHPConstant $constant,
		?string $sourceCode = NULL
	) {
		parent::__construct(
			PHPExpressionKind::kConstantFetch,
			$sourceCode
		);

		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			parent::getLogicalPropertySet(),
			PHPLogicalPropertyDomain::kConstantFetch
		)
		->withProperty(PHPLogicalProperty::kConstantFetchConstant, $this->constant)
		->finalize();
	}

	public function getConstant(): PHPConstant {
		return $this->constant;
	}

	public function renderExpression(): string {
		return $this->constant->getFullyQualifiedName();
	}

	public function isRepresentableInCode(): bool {
		return true;
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return $this->props;
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		return new self(
			PHPConstant::fromJsonDecodedObject(
				$context, $accessor->getProperty(PHPLogicalProperty::kConstantFetchConstant)
			),

			$accessor->getProperty(PHPLogicalProperty::kExpressionSourceCode)
		);
	}
}
