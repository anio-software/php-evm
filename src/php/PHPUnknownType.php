<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPUnknownType extends PHPType {
	private function __construct() {
		parent::__construct(
			PHPTypeKind::kUnknown,
			NULL
		);
	}

	public function getTypeId(): string {
		return "unknown";
	}

	public function isEqualTo(PHPType $t): bool {
		return $t instanceof self;
	}

	public function render(): string {
		return "unknown";
	}

	public function isRepresentableInCode(): bool {
		return false;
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
