<?php

	$CONTEXT_BY_AUTHENTICATION_TOKEN = [
			'example-token'	=> 'example-context123',
			'another-example-token'	=> 'example-context456',
		];


	$OUT_OF_BOX_CONFIG = false;

	//When an action is performed, the parameters defined here cannot be overwritten by an end-user.
	$ROUTE_PARAMETERS_FIXED['CreateTask'] ??= [];
	$ROUTE_PARAMETERS_FIXED['CreateTask']['taskOperations'] = [
			"ValidateCredentialsFile",
			"CreateNewProject",
			"GeoOptionDefaultTrees",
			"TreesImportWFS",
			"GenerateProject",
			"KeepAlive",
			"AreaOfInterestAttributes",
			"TemplatePanelsApply",
			"HeatOverlayTreesSetting",
			"Recalculate",
			"OutputServices",
			"DeleteCredentialsFile",
			"SetTaskComplete",
			"Wait",
		];
	$ROUTE_PARAMETERS_FIXED['ExistingProjectTask']['taskOperations'] = [
			"ValidateCredentialsFile",
			"StartProject",
			"KeepAlive",
			"Recalculate",
			"ActivateMeasure",
			"OutputServices",
			"DeleteCredentialsFile",
			"SetTaskComplete",
			"Wait",
		];
	$ROUTE_PARAMETERS_FIXED['GetAvailableProjectsForTask']['taskOperations'] = ["ValidateCredentialsFile","GetAvailableProjects"];

        $ROUTE_PARAMETERS_FIXED['.*Task']['cleanupOperations'] = [
                        "DeleteCredentialsFile",
                        "DeleteTaskFile",
                ];

	//Wait times set for a longer time
	$ROUTE_PARAMETERS_DEFAULT['CreateTask']['waitTime'] = 1123200;
	$ROUTE_PARAMETERS_DEFAULT['ExistingProjectTask']['waitTime'] = 1123200;

	$ROUTE_PARAMETERS_DEFAULT['CreateTask']['template'] = 'demo_heat_stress';

	//When an action is performed, and one of these parameters has a specified value, the parameters provided are injected (overwriting fixed where applicable).
	//Note that only user-provided inputs are checked to see whether parameters should be injected.

	$ROUTE_PARAMETERS_INJECTION ??= [];
	$ROUTE_PARAMETERS_INJECTION['CreateTask'] ??= [];
	//Based on authentication token, a context was set. Based on context, a default credentials file is set
	$ROUTE_PARAMETERS_INJECTION['*'] ??= [];
	$ROUTE_PARAMETERS_INJECTION['*']['requestContext'] ??= [
			'example-context123' =>	[
					'useDefaultCredentials' => 'example-credentials-file123.json',
					'name' => 'example-taskname',
				 ],
			'example-contect456' =>	[
					'useDefaultCredentials' => 'example-credentials-file456.json',
					'name' => 'example-differenttaskname',
				 ],
		];
?>
