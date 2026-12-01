<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPRawExpression extends PHPExpression {
	public function __construct(string $sourceCode) {
		parent::__construct(
			PHPExpressionKind::kRaw,
			$sourceCode
		);
	}

	public function renderExpression(): string {
		return $this->getSourceCode();
	}

	public function isRepresentableInCode(): bool {
		return true;
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		return new self(
			$accessor->getProperty(PHPLogicalProperty::kExpressionSourceCode)
		);
	}
}
