<?php

	namespace Tasks;

	class Task {

		public static string $TASKFILE_POSTFIX = '-task.json';
		public static string $CREDENTIALSFILE_POSTFIX = '-credentials.json';

		public const SYNC_MODE_ASYNC = 'async';
		public const SYNC_MODE_SYNC = 'sync';

		public const SYNC_MODES = [self::SYNC_MODE_ASYNC, self::SYNC_MODE_SYNC];

		private array $data = [];

		public static array $DEFAULT_DATA = [
				'taskName'		=>	'',
				'contextName'		=>	null,
				'syncMode'		=>	self::SYNC_MODE_ASYNC,

				'credentialsFile'	=>	'',
				'templateName'		=>	'',
				'platform'		=>	'engine',

				'apiToken'		=>	'',

				'crs'			=>	3857,
				'location'		=>	null,
				'size'			=>	[500,500],

				'creationTime'		=>	null,
				'lastOperationTime'	=>	null,
				'completionTime'	=>	null,

				'taskOperations'	=>	[],
				'cleanupOperations'	=>	[],
				'currentOperationIndex'	=>	0,
				'currentOperation'	=>	'',
				'startedOperation'	=>	'',
				'operationFeedback'	=>	null,
				'operationResult'	=>	null,

				'taskCompleted'		=>	false,
				'completed'		=>	false,

				'initialized'		=>	false,
				'output'		=>	[],
				'error'			=>	null,
				'log'			=>	[],
			];

		public static ?array $ALLOWED_PARAMETERS = null;


		public function __construct( $parameters ) {
			$this->data = self::$DEFAULT_DATA;
			$this->setData($parameters);
			$this->initialize();
		}

		public function setData( array $parameters ) {
			foreach( $parameters as $key => $value ) {
				switch ($key) {
					case 'taskName':
						$this->setTaskName($value);
						break;
					case 'contextName':
						$this->setContextName($value);
						break;
					case 'syncMode':
						$this->setSyncMode($value);
						break;
					case 'credentialsFile':
						$this->setCredentialsFile($value);
						break;
					case 'templateName':
						$this->setTemplateName($value);
						break;
					case 'platform':
						$this->setPlatform($value);
						break;
					case 'crs':
						$this->setCrs($value);
						break;
					case 'location':
						$this->setLocation($value);
						break;
					case 'size':
						$this->setSize($value);
						break;

					case 'apiToken':
						$this->setApiToken($value);
						break;

					case 'taskOperations':
						$this->setTaskOperations($value);
						break;
					case 'cleanupOperations':
						$this->setCleanupOperations($value);
						break;

					case 'currentOperationIndex':
						$this->setCurrentOperationIndex($value);
						break;
					case 'currentOperation':
						break;
					case 'startedOperation':
						$this->setStartedOperation($value);
						break;
					case 'operationFeedback':
						$this->setOperationFeedback($value);
						break;
					case 'operationResult':
						$this->setOperationResult($value);
						break;

					case 'completed':
						$this->setCompleted($value);
						break;

					case 'output':
						$this->setOutput($value);
						break;
					case 'error':
						$this->setError($value);
						break;

					case 'log':
						$this->setLog($value);
						break;

					default:
						$this->data[$key] = $value;
						break;
				}
			}
		}

		public function setTaskName( string $taskName ) {
			$this->data['taskName'] = $taskName;
		}
		public function setContextName( ?string $contextName = null ) {
			$this->data['contextName'] = $contextName;
		}
		public function setSyncMode( ?string $syncMode = null ) {
			if ( is_null($syncMode) ) {
				return;
			}
			if ( !in_array($syncMode, self::SYNC_MODES) ) {
				throw new \Exception('Invalid sync mode: '.$syncMode);
			}
			$this->data['syncMode'] = $syncMode;
		}
		public function setCredentialsFile( string $credentialsFile ) {
			$this->data['credentialsFile'] = $credentialsFile;
		}
		public function setCredentials( array|null $credentials ) {
			$this->data['credentials'] = $credentials;
		}
		public function setTemplateName( string $templateName ) {
			$this->data['templateName'] = $templateName;
		}
		public function setPlatform( string $platform ) {
			$this->data['platform'] = $platform;
		}
		public function setCrs( int|string $crs ) {
			$this->data['crs'] = $crs;
		}
		public function setLocation( ?array $location = null ) {
			if ( is_null($location) ) {
				return;
			}
			$this->data['location'] = $location;
		}
		public function setSize( array $size ) {
			$this->data['size'] = $size;
		}
		public function setApiToken( string $token ) {
			$this->data['apiToken'] = $token;
		}

		public function setCreationTime( int $creationTime ) {
			$this->data['creationTime'] = $creationTime;
		}
		public function setLastOperationTime( int $operationTime ) {
			$this->data['lastOperationTime'] = $operationTime;
		}
		public function setCompletionTime( int $completionTime) {
			$this->data['completionTime'] = $completionTime;
		}

		public function setTaskOperations( array $operations ) {
			$this->data['taskOperations'] = $operations;
		}
		public function setCleanupOperations( array $operations ) {
			$this->data['cleanupOperations'] = $operations;
		}
		public function setToNextOperation() {
			$operationIndex = $this->getCurrentOperationIndex();
			$operationIndex+=1;
			if ( $operationIndex >= count($this->getTaskOperations()) ) {
				$this->setTaskCompleted(true);
			}
			if ( $operationIndex >= count($this->getOperations()) ) {
				$this->setCompleted(true);
				return;
			}
			$this->setCurrentOperationIndex($operationIndex);
		}
		public function retryCurrentOperation(string $cause = 'retry') {
			$this->setStartedOperation( $this->getCurrentOperation() . '(retry:  ' . $cause.')');
		}
		public function startCleanup() {
			if ( count($this->getCleanupOperations()) === 0 ) {
				throw new \Exception('No cleanup operations defined');
			}
			$taskOperationsCount = count($this->getTaskOperations());
			if ( $this->getCurrentOperationIndex() < $taskOperationsCount ) {
				$this->setCurrentOperationIndex($taskOperationsCount);
			}
		}
		public function setCurrentOperationIndex( int $operationIndex ) {
			$operation = $this->getOperationByIndex( $operationIndex );
			if ( is_null($operation) ) {
				throw new \Exception('Operation index exceeds list of operations');
			}
			$this->data['currentOperationIndex'] = $operationIndex;
			$this->data['currentOperation'] = $operation;
			$this->setOperationFeedback(null);
			$this->setOperationResult(null);
		}
		public function setCurrentOperation( string $operation ) {
			throw new \Exception('Cannot set current operation by name');
		}
		public function setStartedOperation( string $operation ) {
			$this->data['startedOperation'] = $operation;
		}
		public function setOperationFeedback( $feedback ) {
			$this->data['operationFeedback'] = $feedback;
		}
		public function setOperationResult( $result ) {
			$this->data['operationResult'] = $result;
		}

		public function setTaskCompleted( string|bool $completed ) {
			if ( is_string($completed) ) {
				$completed = $completed==='false' ? false : $completed=='true';
			}
			$this->data['taskCompleted'] = $completed;
			if ($completed) {
				$this->setCompletionTime( \Utils\Time::getCurrentTimestamp() );
			}
			$this->setSyncMode(self::SYNC_MODE_ASYNC);
		}
		public function setCompleted( string|bool $completed ) {
			if ( is_string($completed) ) {
				$completed = $completed==='false' ? false : $completed=='true';
			}
			$this->data['completed'] = $completed;
		}
		public function setOutput( string|array $key, $value = null ) {
			if ( is_array($key) ) {
				$this->data['output'] = array_merge($this->data['output'], $key);
			} else if ( is_string($key) ) {
				$this->data['output'][$key] = $value;
			}
		}
		public function setError( \Throwable|array|string|null $e ) {
			if ( is_null($e) ) {
				$this->data['error'] = null;
			}else if ( is_array($e) ) {
				$this->data['error'] = $e;
			} else if ( is_string($e) ) {
				$this->data['error'] = [
					'message'=>$e,
					'file'=>'',
					'line'=>''
				];
			} else {
				$this->data['error'] = [
					'message'=>$e->getMessage(),
					'file'=>$e->getFile(),
					'line'=>$e->getLine()
				];
			}
		}
		public function setLog( string|array $value ) {
			if ( !is_array($value) ) {
				$value = [$value];
			}
			$this->data['log'] = $value;
		}

		public function initialize() {
			if ($this->data['initialized']) {
				return;
			}
			if ( empty($this->getCurrentOperation()) && count($this->getOperations())>0 ) {
				$this->setCurrentOperationIndex(0);
			}
			$this->data['initialized'] = true;
			$this->setCreationTime(\Utils\Time::getCurrentTimestamp());
		}




		public function log( string|array $value ) {
			if (!is_array($value) ) {
				$value = [$value];
			}
			$this->data['log'] = array_merge($this->data['log'], $value);
		}



		public function getData( ?string $key = null, $defaultReturn = null ) {
			if ( is_null($key) ) {
				return $this->data;
			}
			if ( array_key_exists($key,$this->data) ) {
				return $this->data[$key];
			}
			return $defaultReturn;
		}

		public function getTaskName() {
			return $this->data['taskName'];
		}
		public function getContextName() {
			return $this->data['contextName'];
		}
		public function getSyncMode() {
			return $this->data['syncMode'];
		}
		public function getTaskFileName() {
			return self::generateTaskFileName($this->getTaskName(), $this->getContextName());
		}
		public function getPlatform() {
			return $this->data['platform'];
		}
		public function getCredentialsFileName() {
			return $this->data['credentialsFile'];
		}
		public function getCredentials() {
			$taskDataCredentials = $this->data['credentials'] ?? null;
			if (!empty($taskDataCredentials)) {
				return $taskDataCredentials;
			}
			return \Tasks\TaskCredentials::loadCredentialsFile($this->getCredentialsFileName());
		}
		public function getTemplateName() {
			return $this->data['templateName'];
		}
		public function getCrs() {
			return $this->data['crs'];
		}
		public function getLocation() {
			return $this->data['location'];
		}
		public function getSize() {
			return $this->data['size'];
		}

		public function getApiToken() {
			return $this->data['apiToken'];
		}

		public function getCreationTime() {
			return $this->data['creationTime'];
		}
		public function getLastOperationTime() {
			return $this->data['creationTime'];
		}
		public function getCompletionTime() {
			return $this->data['creationTime'];
		}
		public function getOperations() {
			return array_merge($this->getTaskOperations(), $this->getCleanupOperations());
		}
		public function getTaskOperations() {
			return $this->data['taskOperations'];
		}
		public function getCleanupOperations() {
			return $this->data['cleanupOperations'];
		}
		public function getOperationByIndex( int $index = 0 ) {
			return $this->getOperations()[$index] ?? null;
		}
		public function getFirstOperation() {
			return $this->getOperationByIndex(0);
		}
		public function getCurrentOperationIndex() {
			return $this->data['currentOperationIndex'];
		}
		public function getCurrentOperation() {
			if ( $this->getCompleted() ) {
				return null;
			}
			return $this->data['currentOperation'];
		}
		public function getStartedOperation() {
			return $this->data['startedOperation'];
		}
		public function getOperationFeedback() {
			return $this->data['operationFeedback'];
		}
		public function getOperationResult() {
			return $this->data['operationResult'];
		}

		public function getTaskCompleted() {
			return $this->data['taskCompleted'];
		}
		public function getCompleted() {
			return $this->data['completed'];
		}
		public function getOutput( ?string $key = null, $defaultValue = null ) {
			if ( $key === null ) {
				return $this->data['output'];
			}
			if ( !array_key_exists($key, $this->data['output']) ) {
				return $defaultValue;
			}
			return $this->data['output'][$key];
		}
		public function getError() {
			return $this->data['error'];
		}
		public function getLog() {
			return $this->data['log'];
		}

		public function sanitize() {
			$data = $this->data;
			foreach ( $this->getUnsaveableParameters() as $index=>$key ) {
				unset($data[$key]);
			}
			$this->data = $data;
		}

		public function validate() {
			if ( is_null($this->getCredentials()) ) {
				throw new \Exception('No credentials provided');
			}
		}


		public static function getAllowedParameters() {
			if ( is_null(self::$ALLOWED_PARAMETERS) ) {
				$operationClasses = \Utils\Classes::getClassesInFolder([__DIR__,'Operations']);
				$allowedParameters = [];
				foreach ( $operationClasses as $key=>$className) {
					try {
						$allowedParameters = array_merge($allowedParameters, (new $className())->getInputParameters());
					} catch( \Throwable $e ) {
					}
				}
				self::$ALLOWED_PARAMETERS = $allowedParameters;
			}
			return self::$ALLOWED_PARAMETERS;
		}



		public static function getUnsaveableParameters() {
			return [
					'username',
					'password',
					'mfa',
					'useDefaultCredentials',
				];
		}



		private static function generateTaskFileName( string $taskName, ?string $contextName = null ) {
			if ( !is_null($contextName) ) {
				$taskName = $contextName.DIRECTORY_SEPARATOR.$taskName;
			}

			if (str_ends_with($taskName, self::$TASKFILE_POSTFIX)) {
				return $taskName;
			}
			return $taskName.self::$TASKFILE_POSTFIX;
		}


		public static function load( string $taskName, ?string $contextName = null ) {
			global $WORKSPACE_TASK_DIR;

			$fileName = self::generateTaskFileName($taskName, $contextName);
			$taskData = \Utils\Files::readJsonFile([$WORKSPACE_TASK_DIR,$fileName]);
			$task = new Task($taskData);
			if ( $task->getContextName() != $contextName ) {
				//$task->move($taskName, $contextName);
			}
			return $task;
		}
		public function save() {
			global $WORKSPACE_TASK_DIR;
			$this->saveCredentials();

			$this->sanitize();

			\Utils\Files::writeJsonFile([$WORKSPACE_TASK_DIR, $this->getTaskFileName()], $this->getData());
		}
		public function move( string $taskName, ?string $contextName = null ) {
			throw new \Exception( 'Moving tasks/jobs is not yet implemented' );
		}
		public function delete() {
			global $WORKSPACE_TASK_DIR;

			try {
				$this->deleteCredentials();
			} catch (\Throwable $e) {
				return false;
			}
			try {
				$file = $this->getTaskFileName();
				\Utils\Files::deleteFile($file, $WORKSPACE_TASK_DIR);
			} catch (\Throwable $e) {
				return false;
			}
			return true;
		}
		public static function list( ?string $context = null ) {
			global $WORKSPACE_TASK_DIR;
			$tasksDir = $WORKSPACE_TASK_DIR;

			$contextedTasksDir = \Utils\Files::makePath([$WORKSPACE_TASK_DIR, $context]);

			$fileNamesFull = glob($contextedTasksDir . DIRECTORY_SEPARATOR .'*'.self::$TASKFILE_POSTFIX);
			$fileNames = str_replace($contextedTasksDir . DIRECTORY_SEPARATOR, '', $fileNamesFull);
			$taskNames = str_replace(self::$TASKFILE_POSTFIX, '', $fileNames);

			return $taskNames;
		}

		public function saveCredentials() {
			if ( empty($this->getCredentialsFileName()) && (!empty($this->getCredentials())) ) {
				$credentials = $this->getCredentials();
				$credentialsFile = \Tasks\TaskCredentials::credentialsToFile(
						$this->getTaskName(),
						$this->getCredentials()['useDefaultCredentials']??false,
						$this->getCredentials()['platform']??null,
						$this->getCredentials()['username']??null,
						$this->getCredentials()['password']??null,
						$this->getCredentials()['mfa']??null,
					);

				$this->setCredentialsFile($credentialsFile);
				$this->setCredentials(null);
			}
		}

		public function deleteCredentials() {
			global $WORKSPACE_CREDENTIALS_DIR;

			if ( \Tasks\TaskCredentials::isDefaultCredentialsFile($this->getCredentialsFileName()) ) {
				$this->log('Will not delete default credentials file. Only remove reference.');
			} else {

				try {
					$fileName = $this->getCredentialsFileName();
					\Tasks\TaskCredentials::deleteCredentialsFile( $fileName );
				} catch ( \Throwable $e ) {
					$this->log('Could not delete '.$fileName);
					throw $e;
				}

			}
			$this->setCredentialsFile('');
		}


	}
?>
