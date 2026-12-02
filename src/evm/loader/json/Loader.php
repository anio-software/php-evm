<?php

namespace AnioSoftware\EVM\Loader\JSON;

use AnioSoftware\EVM as EVM;

readonly class Loader extends EVM\EVMLoader {
	public function __construct(
		public string $manualPath,
		public ?int $version = NULL
	) {}

	private function getAppropriateVersion(): int {
		// version was overwritten by user
		if ($this->version !== NULL) {
			return $this->version;
		}

		// for future versions: detect version and choose appropriate version
		return 0;
	}

	private function getLoader(int $version): EVM\EVMLoader {
		return match ($version) {
			0 => new EVM\Loader\JSONv0\Loader($this->manualPath)
		};
	}

	public function createInstance(
		EVM\EVMOptions $options
	): EVM\EVMLoaderInstance {
		return $this->getLoader(
			$this->getAppropriateVersion()
		)->createInstance($options);
	}
}
