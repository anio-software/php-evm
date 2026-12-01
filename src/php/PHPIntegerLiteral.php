<?php

namespace AnioSoftware\EVM\PHP;

final readonly class PHPIntegerLiteral extends PHPNumberLiteral {
	private PHPLogicalPropertySet $props;

	public function __construct(
		int $value,
		private PHPIntegerRadix $radix = PHPIntegerRadix::kDecimal,
		?string $sourceCode = NULL
	) {
		parent::__construct(
			PHPNumberLiteralKind::kInteger,
			$value,
			$sourceCode
		);

		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			parent::getLogicalPropertySet(),
			PHPLogicalPropertyDomain::kIntegerLiteral
		)
		->withProperty(PHPLogicalProperty::kIntegerLiteralRadix, $this->radix->getRadix())
		->finalize();
	}

	public function getNumberRadix(): PHPIntegerRadix {
		return $this->radix;
	}

	public function renderExpression(): string {
		// todo: handle PHP_INT_MIN
		$sign  = (0 > $this->value) ? "-" : "";
		$value = \abs($this->value);

		$str = match($this->radix) {
			PHPIntegerRadix::kDecimal     => (string)$value,
			PHPIntegerRadix::kHexadecimal => "0x".\dechex($value),
			PHPIntegerRadix::kOctal       => "0".\decoct($value),
			PHPIntegerRadix::kBinary      => "0b".\decbin($value)
		};

		return "$sign$str";
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return $this->props;
	}

	static public function tryParse(string $str, bool $negative = false): ?self {
		if (\str_contains($str, ".")) {
			return NULL;
		} else if (\substr($str, 0, 1) === "-") {
			return self::tryParse(\substr($str, 1), !$negative);
		}

		$normalized = \strtolower($str);
		$radix      = NULL;
		$value      = NULL;

		if (\str_starts_with($normalized, "0x")) {
			$radix = PHPIntegerRadix::kHexadecimal;
			$value = \substr($str, 2);
		} else if (\str_starts_with($normalized, "0b")) {
			$radix = PHPIntegerRadix::kBinary;
			$value = \substr($str, 2);
		} else if (\str_starts_with($normalized, "0o")) {
			$radix = PHPIntegerRadix::kOctal;
			$value = \substr($str, 2);
		} else if (\str_starts_with($normalized, "0") && \strlen($normalized) >= 2) {
			$radix = PHPIntegerRadix::kOctal;
			$value = \substr($str, 1);
		} else if (\is_numeric($str)) {
			$radix = PHPIntegerRadix::kDecimal;
			$value = $str;
		} else {
			return NULL;
		}

		return new self(
			$radix->parseWithoutPrefix($value) * ($negative ? -1 : 1),
			$radix,
			$str
		);
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);
		$radix = PHPIntegerRadix::fromRadix(
			$accessor->getProperty(PHPLogicalProperty::kIntegerLiteralRadix)
		);

		return new self(
			$accessor->getProperty(PHPLogicalProperty::kLiteralValue),
			$radix,
			$accessor->getProperty(PHPLogicalProperty::kExpressionSourceCode)
		);
	}
}
