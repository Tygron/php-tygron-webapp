<?php

	namespace Routes\API\OGC\Processes;

	use Routes\API\OGC\Processes\Abstracts\AbstractProcess as AbstractProcess;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessParameter;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessOutput;

	class DTaCoGoExisting extends ExistingProjectTask {

		public function run( array $parameters = [] ) {
			return parent::run($parameters);
		}

		public function getTitle() {
			return 'DT-aCoGo Existing Model';
		}

		public function getDescription() {
			return 'Start and run an existing Digital Twin for the DT-aCoGo Open Urban Platform connection project';
		}

		public function getParameterDefinitions() {
			$definitions = parent::getParameterDefinitions();

			$definitions =  $this->getFixedDefinitions($definitions);

			unset($definitions['template']);
			unset($definitions['username']);
			unset($definitions['password']);
			unset($definitions['mfa']);
			unset($definitions['platform']);

			unset($definitions['joinPreferred']);
			unset($definitions['joinIfNeeded']);
			unset($definitions['stopTestRun']);

			return $definitions;
		}

		protected function getMiscInputs() {
			$inputs = parent::getMiscInputs();
			$inputs = $inputs + ['joinPreferred' => false, 'joinIfNeeded' => true, 'stopTestRun' => true];
			return $inputs;
		}
	}
?>
