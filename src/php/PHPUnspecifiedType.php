<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPUnspecifiedType extends PHPType {
	private function __construct() {
		parent::__construct(
			PHPTypeKind::kUnspecified,
			NULL
		);
	}

	public function getTypeId(): string {
		return "unspecified";
	}

	public function isEqualTo(PHPType $t): bool {
		return $t instanceof self;
	}

	public function render(): string {
		return "";
	}

	public function isRepresentableInCode(): bool {
		return true;
	}

	public function isCompoundType(): bool {
		return false;
	}

	public function toNullable(): PHPType {
		return $this;
	}

	static public function instance(): self {
		static $instance = NULL;

		$instance ??= new self;

		return $instance;
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		return self::instance();
	}
}
