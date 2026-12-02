<?php

namespace AnioSoftware\EVM\Loader\JSONv0;

use AnioSoftware\EVM as EVM;

final class LoaderInstance extends EVM\EVMLoaderInstance {
	readonly public EVM\PHP\PHPNamespace $phpGlobalNamespace;
	readonly public EVM\PHP\PHPManual $phpManual;
	readonly public \stdClass $jsonDocument;
	private ?EVM\PHP\PHPManualIndex $phpManualIndex = NULL;

	public function __construct(
		readonly protected Loader $loader,
		EVM\EVMOptions $options
	) {
		parent::__construct($options);

		$globalNamespace = $options->globalNamespace ?? new EVM\PHP\PHPNamespace("", NULL);
		$this->phpGlobalNamespace = $globalNamespace;

		$this->phpManual = new EVM\PHP\PHPManual($this->phpGlobalNamespace);
		$this->jsonDocument = \json_decode(
			\file_get_contents($loader->manualPath), false
		);
	}

	public function updateIndex(): void {
		$this->phpManualIndex = $this->phpManual->buildIndex();
	}

	public function load(): EVM\EVMLoadResult {
		$context = new EVM\PHP\PHPStructuredObjectDeserializationContext(
			$this->phpManual
		);

		$extractionTiming = EVM\EVMTimingStatistics::measure(
			function() use ($context): void {
				EVM\PHP\Bits\createStructuredObjectFromJSONObject(
					$context, $this->jsonDocument
				);
			}
		);

		$updateIndexTiming = EVM\EVMTimingStatistics::measure(
			fn() => $this->updateIndex()
		);

		$timing = new EVM\EVMTimingStatistics(
			enums           : 0,
			interfaces      : 0,
			classes         : 0,
			constants       : 0,
			functions       : 0,
			functionAliases : 0,
			additional      : [
				"extraction"    => $extractionTiming,
				"index updates" => $updateIndexTiming
			]
		);

		$index = $this->phpManualIndex;

		$statistics = new EVM\EVMStatistics(
			timing                 : $timing,
			nLoadedNamespaces      : \count($index->getNamespaces()),
			nLoadedEnums           : \count($index->getEnums()),
			nLoadedInterfaces      : \count($index->getInterfaces()),
			nLoadedClasses         : \count($index->getClasses()),
			nLoadedConstants       : \count($index->getConstants()),
			nLoadedFunctions       : \count($index->getFunctions()),
			nLoadedFunctionAliases : \count($index->getFunctionAliases())
		);

		return new EVM\EVMLoadResult($statistics, $this->phpManual);
	}
}
