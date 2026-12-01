<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPFunctionParameter implements PHPStructuredObject {
	use PHPStructuredObjectBehavior;

	private PHPLogicalPropertySet $props;

	public const int FLAG_OPTIONAL  = 1 << 0;
	public const int FLAG_VARIADIC  = 1 << 1;
	public const int FLAG_REFERENCE = 1 << 2;

	private function __construct(
		public string $name,
		public PHPType $type,
		public ?PHPExpression $initializer,
		public int $flags
	) {
		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			NULL, PHPLogicalPropertyDomain::kFunctionParameter
		)
		->withProperty(PHPLogicalProperty::kFunctionParameterName        , $this->name)
		->withProperty(PHPLogicalProperty::kFunctionParameterType        , $this->type)
		->withProperty(PHPLogicalProperty::kFunctionParameterInitializer , $this->initializer)
		->withProperty(PHPLogicalProperty::kFunctionParameterFlags       , $this->flags)
		->finalize();
	}

	public function isReference(): bool {
		return ($this->flags & self::FLAG_REFERENCE) !== 0;
	}

	public function isOptional(): bool {
		return ($this->flags & self::FLAG_OPTIONAL) !== 0;
	}

	public function isVariadic(): bool {
		return ($this->flags & self::FLAG_VARIADIC) !== 0;
	}

	public function withFlags(int $flags): self {
		return new self(
			$this->name,
			$this->type,
			$this->initializer,
			$flags
		);
	}

	static public function create(
		string $name,
		PHPType $type,
		bool $isReference,
		?PHPExpression $initializer = NULL,
		bool $isVariadic = false
	): self {
		$isOptional = $initializer !== NULL;

		// ensure type is nullable when initializer is NULL
		if ($isOptional && $initializer instanceof PHPNullLiteral) {
			$type = $type->toNullable();
		}

		$flags = 0;

		if ($isReference) $flags |= self::FLAG_REFERENCE;
		if ($isVariadic)  $flags |= self::FLAG_VARIADIC;
		if ($isOptional)  $flags |= self::FLAG_OPTIONAL;

		return new self(
			$name,
			$type,
			$initializer,
			$flags
		);
	}

	public function render(
		bool $references = false,
		bool $types = false,
		bool $initializer = false
	): string {
		$ret = "";

		if ($types) {
			$paramTypeCode = $this->type->toCode();

			if ($paramTypeCode !== NULL) {
				if (\strlen($paramTypeCode)) {
					$ret .= "$paramTypeCode ";
				}
			} else {
				$rendered = $this->type->render();

				if (\strlen($rendered)) {
					$ret .= "/* $rendered */ ";
				}
			}
		}

		$ret .= ($references && $this->isReference() ? "&" : "");
		$ret .= ($this->isVariadic() ? "..." : "");
		$ret .= "\$".$this->name;

		if ($initializer && $this->initializer !== NULL) {
			if (!$this->initializer->isRepresentableInCode()) {
				$ret .= "/*";
			}

			$ret .= " = ".$this->initializer->render();

			if (!$this->initializer->isRepresentableInCode()) {
				$ret .= " */";
			}
		}

		return $ret;
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return $this->props;
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		$name = $accessor->getProperty(PHPLogicalProperty::kFunctionParameterName);
		$flags = $accessor->getProperty(PHPLogicalProperty::kFunctionParameterFlags);
		$initializer = $accessor->getProperty(PHPLogicalProperty::kFunctionParameterInitializer);

		if ($initializer !== NULL) {
			$initializer = Bits\createStructuredObjectFromJSONObject(
				$context,
				$initializer
			);
		}

		$type = Bits\createStructuredObjectFromJSONObject(
			$context, $accessor->getProperty(PHPLogicalProperty::kFunctionParameterType)
		);

		return self::create(
			name        : $name,
			type        : $type,
			isReference : ($flags & self::FLAG_REFERENCE) !== 0,
			initializer : $initializer,
			isVariadic  : ($flags & self::FLAG_VARIADIC) !== 0
		);
	}
}
