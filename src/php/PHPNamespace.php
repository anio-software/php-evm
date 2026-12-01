<?php

namespace AnioSoftware\EVM\PHP;

final class PHPNamespace implements PHPStructuredObject {
	use PHPStructuredObjectBehavior;

	private array $definitions       = [];
	private array $definitionsByKind = [];
	private array $namespaces        = [];

	public function __construct(
		private string $name,
		private ?self $parent = NULL
	) {
		foreach (PHPDefinitionKind::cases() as $case) {
			$this->definitionsByKind[$case->value] = [];
		}
	}

	public function getName(): string {
		return $this->name;
	}

	public function getFullyQualifiedName(): string {
		$pieces = [];
		$current = $this;

		while ($current && $current->getName() !== "") {
			$pieces[] = $current->getName();
			$current = $current->getParent();
		}

		$pieces = \array_reverse($pieces);
		$str = \implode("\\", $pieces);

		return \count($pieces) ? "\\$str" : $str;
	}

	public function getParent(): ?self {
		return $this->parent;
	}

	public function addNamespace(self $namespace): void {
		if ($namespace->getParent() !== $this) {
			throw new \InvalidArgumentException(
				"The namespace's parent must be this namespace."
			);
		}

		$this->namespaces[$namespace->getName()] = $namespace;
	}

	public function getNamespaces(): array {
		return $this->namespaces;
	}

	private function indexByName(array $definitions): array {
		$ret = [];

		foreach ($definitions as $id => $definition) {
			$ret[$definition->name] = $definition;
		}

		return $ret;
	}

	public function getDefinitions(?PHPDefinitionKind $kind = NULL): array {
		if (!$kind) {
			// no re-index because of potential naming collisions
			return $this->definitions;
		}

		return $this->indexByName($this->definitionsByKind[$kind->value]);
	}

	public function getClasses(): array {
		return $this->getDefinitions(PHPDefinitionKind::kClass);
	}

	public function getInterfaces(): array {
		return $this->getDefinitions(PHPDefinitionKind::kInterface);
	}

	public function getEnums(): array {
		return $this->getDefinitions(PHPDefinitionKind::kEnum);
	}

	public function getConstants(): array {
		return $this->getDefinitions(PHPDefinitionKind::kConstant);
	}

	public function getFunctions(): array {
		return $this->getDefinitions(PHPDefinitionKind::kFunction);
	}

	public function getFunctionAliases(): array {
		return $this->getDefinitions(PHPDefinitionKind::kFunctionAlias);
	}

	public function addDefinition(PHPDefinition $def): void {
		$id   = $def->getDefinitionId();
		$kind = $def->getDefinitionKind()->value;

		if (\array_key_exists($id, $this->definitions)) {
			throw new \RuntimeException(
				"A definition with this id ($id) was already added to this namespace."
			);
		}

		$this->definitions[$id] = $def;
		$this->definitionsByKind[$kind][$id] = $def;
	}

	public function getLogicalPropertySet(): PHPLogicalPropertySet {
		return PHPLogicalPropertySetBuilder::create(
			NULL, PHPLogicalPropertyDomain::kNamespace
		)
		->withProperty(PHPLogicalProperty::kNamespaceName               , $this->name)
		->withProperty(PHPLogicalProperty::kNamespaceFullyQualifiedName , $this->getFullyQualifiedName())
		->withProperty(PHPLogicalProperty::kNamespaceNamespaces         , $this->getNamespaces())
		->withProperty(PHPLogicalProperty::kNamespaceClasses            , $this->getClasses())
		->withProperty(PHPLogicalProperty::kNamespaceInterfaces         , $this->getInterfaces())
		->withProperty(PHPLogicalProperty::kNamespaceEnums              , $this->getEnums())
		->withProperty(PHPLogicalProperty::kNamespaceConstants          , $this->getConstants())
		->withProperty(PHPLogicalProperty::kNamespaceFunctions          , $this->getFunctions())
		->withProperty(PHPLogicalProperty::kNamespaceFunctionAliases    , $this->getFunctionAliases())
		->finalize();
	}

	static public function fromName(PHPNamespace $globalNamespace, string $path): self {
		$path = \ltrim($path, "\\");

		if ($path === "") {
			return $globalNamespace;
		}

		$currentNamespace = $globalNamespace;

		foreach (\explode("\\", $path) as $piece) {
			$namespaces = $currentNamespace->getNamespaces();

			if (\array_key_exists($piece, $namespaces)) {
				$currentNamespace = $namespaces[$piece];
			} else {
				$newNamespace = new self($piece, $currentNamespace);

				$currentNamespace->addNamespace($newNamespace);
				$currentNamespace = $newNamespace;
			}
		}

		return $currentNamespace;
	}

	static public function fromJsonDecodedObject(
		PHPStructuredObjectDeserializationContext $context,
		\stdClass $object
	): static {
		$accessor = new PHPStructuredObjectJSONAccessor($object);

		$namespace = $context->phpManual->getOrCreateNamespace(
			$accessor->getProperty(
				PHPLogicalProperty::kNamespaceFullyQualifiedName
			)
		);

		// create all namespaces first
		foreach ($accessor->getProperty(PHPLogicalProperty::kNamespaceNamespaces) as $value) {
			$namespace->addNamespace(
				self::fromJsonDecodedObject($context, $value)
			);
		}

		// then go through all definitions
		$properties = [
			PHPLogicalProperty::kNamespaceClasses,
			PHPLogicalProperty::kNamespaceInterfaces,
			PHPLogicalProperty::kNamespaceEnums,
			PHPLogicalProperty::kNamespaceConstants,
			PHPLogicalProperty::kNamespaceFunctions,
			PHPLogicalProperty::kNamespaceFunctionAliases,
		];

		foreach ($properties as $property) {
			foreach ($accessor->getProperty($property) as $definition) {
				$fullyQualifiedName = $definition->{PHPLogicalProperty::kDefinitionFullyQualifiedName->value};

				self::fromName(
					$context->phpManual->getGlobalNamespace(),
					$context->phpManual->parseQualifiedName($fullyQualifiedName)->namespace
				)->addDefinition(
					Bits\createStructuredObjectFromJSONObject($context, $definition)
				);
			}
		}

		return $namespace;
	}
}
