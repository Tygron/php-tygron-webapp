<?php

	namespace Routes\API\OGC\Processes;

	use Routes\API\OGC\Processes\Abstracts\AbstractProcess as AbstractProcess;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessParameter;
	use Routes\API\OGC\Processes\Abstracts\GenericOGCProcessOutput;

	class DTaCoGoHeat extends CalculationTask {

		public function run( array $parameters = [] ) {
			return parent::run($parameters);
		}

		public function getTitle() {
			return 'DT-aCoGo Heat Calculation';
		}

		public function getDescription() {
			return 'Run a heat calculation on a provided location for the DT-aCoGo Open Urban Platform connection project';
		}

		public function getParameterDefinitions() {
			$definitions = parent::getParameterDefinitions();

			$definitions =  $this->getFixedDefinitions($definitions);

			unset($definitions['template']);
			unset($definitions['username']);
			unset($definitions['password']);
			unset($definitions['mfa']);
			unset($definitions['platform']);
			unset($definitions['crs']);

			return $definitions;
		}

		protected function getMiscInputs() {
			$inputs = parent::getMiscInputs();

			$inputs['template']	=	'demo_heat_stress';
			$inputs['crs']		=	'4326';
			return $inputs;
		}
	}
?>
