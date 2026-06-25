<?php

	namespace Routes\API\OGC\Processes;

	use Routes\API\OGC\Processes\Abstracts\AbstractProcess as AbstractProcess;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessParameter;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessOutput;

	class DTaCoGoAvailableProjects extends GetAvailableProjectsForTask {

		public function run( array $parameters = [] ) {
			return parent::run($parameters);
		}

		public function getTitle() {
			return 'DT-aCoGo Available Projects';
		}

		public function getDescription() {
			return 'Obtain a list of existing Digital Twins for the DT-aCoGo Open Urban Platform connection project';
		}

		public function getParameterDefinitions() {
			$definitions = parent::getParameterDefinitions();

			$definitions =  $this->getFixedDefinitions($definitions);

			unset($definitions['username']);
			unset($definitions['password']);
			unset($definitions['mfa']);
			unset($definitions['platform']);

			return $definitions;
		}
	}
?>
