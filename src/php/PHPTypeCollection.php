<?php

namespace AnioSoftware\EVM\PHP;

abstract readonly class PHPTypeCollection extends PHPType {
	private PHPLogicalPropertySet $props;

	final protected array $members;

	static private function flatten(
		PHPTypeKind $kind,
		PHPType $type,
		PHPType ...$types
	): array {
		$unique = [];

		foreach ([$type, ...$types] as $member) {
			if (!($member instanceof self)) {
				$unique[$member->getTypeId()] = $member;

				continue;
			} else if ($member->getTypeKind() !== $kind) {
				$unique[$member->getTypeId()] = $member;

				continue;
			}

			foreach ($member->getTypeMembers() as $nested) {
				$unique[$nested->getTypeId()] = $nested;
			}
		}

		\ksort($unique, \SORT_STRING);

		return \array_values($unique);
	}

	public function __construct(
		PHPTypeKind $kind,
		public PHPTypeOperator $operator,
		PHPType $type,
		PHPType ...$types
	) {
		parent::__construct(
			$kind,
			NULL
		);

		$this->members = self::flatten(
			$this->getTypeKind(),
			$type,
			...$types
		);

		# note: make sure to initialize this property last
		$this->props = PHPLogicalPropertySetBuilder::create(
			parent::getLogicalPropertySet(),
			PHPLogicalPropertyDomain::kTypeCollection
		)
		->withProperty(PHPLogicalProperty::kTypeCollectionMembers, $this->members)
		->finalize();
	}

	final public function getTypeId(): string {
		$types = \array_map(static function(PHPType $type) {
			return $type->getTypeId();
		}, $this->getTypeMembers());

		$key  = $this->getTypeKind()->value.":";
		$key .= "(".\implode($this->getTypeOperator()->value, $types).")";

		return $key;
	}

	final public function isEqualTo(PHPType $t): bool {
		if (!($t instanceof self)) {
			// not a type collection
			return false;
		} else if ($t->getTypeKind() !== $this->getTypeKind()) {
			// not the same kind of type collection
			return false;
		}

		$members1 = $t->getTypeMembers();
		$members2 = $this->getTypeMembers();

		if (\count($members1) !== \count($members2)) {
			// not the same count of members
			return false;
		}

		for ($i = 0; $i < \count($members1); ++$i) {
			$member1 = $members1[$i];
			$member2 = $members2[$i];

			if (!$member1->isEqualTo($member2)) {
				return false;
			}
		}

		return true;
	}

	final public function containsType(PHPType $t): bool {
		return $this->indexOf($t) !== -1;
	}

	final public function indexOf(PHPType $t): int {
		foreach ($this->getTypeMembers() as $i => $member) {
			if ($member->isEqualTo($t)) {
				return $i;
			}
		}

		return -1;
	}

	final public function getTypeMembers(): array {
		return $this->members;
	}

	final public function containsTypeCollection(): bool {
		foreach ($this->getTypeMembers() as $member) {
			if ($member instanceof self) {
				return true;
			}
		}

		return false;
	}

	final public function render(): string {
		return self::renderTypeCollection($this);
	}

	final public function getTypeOperator(): PHPTypeOperator {
		return $this->operator;
	}

	public function isRepresentableInCode(): bool {
		foreach ($this->getTypeMembers() as $member) {
			if (!$member->isRepresentableInCode()) {
				return false;
			}
		}

		return true;
	}

	final public function isCompoundType(): bool {
		return true;
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return $this->props;
	}

	static private function renderTypeCollection(self $col, bool $nested = false): string {
		$members = \array_map(static function(PHPType $type) {
			if ($type instanceof self) {
				return self::renderTypeCollection($type, true);
			}

			return $type->render();
		}, $col->getTypeMembers());

		$ret = \implode($col->getTypeOperator()->value, $members);

		return $nested ? "($ret)" : $ret;
	}

	// handles both PHPUnionType and PHPIntersectionType
	final static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		return new static(
			...\array_map(
				static function(\stdClass $objectType) use ($context): PHPType {
					return Bits\createStructuredObjectFromJSONObject($context, $objectType);
				},

				$accessor->getProperty(PHPLogicalProperty::kTypeCollectionMembers)
			)
		);
	}
}
