<?php


$dictionary=array(

'GPSTRACK_ACTION_ENTERING'=>'Entering location',
'GPSTRACK_ACTION_LEAVING'=>'Leaving location',
'GPSTRACK_ACTION_ENTERING_OR_LEAVING'=>'Arriving or Leaving location',
'GPSTRACK_OPTIONS'=>'Settings',
'GPSTRACK_APIKEY'=>'API key (optional):',
'GPSTRACK_MAPPROVIDER'=>'Map provider:',
'GPSTRACK_MAPTYPE'=>'Map type:',
'GPSTRACK_MAPTYPE_MAP'=>'Map',
'GPSTRACK_MAPTYPE_SATELLITE'=>'Satellite',
'GPSTRACK_MAPTYPE_HYBRID'=>'Hybrid',
'GPSTRACK_MAX_ACCURACY'=>'Maximum accuracy:',
'GPSTRACK_MAX_ACCURACY_DESC'=>'If the accuracy exceeds limit GPS value will not be saved. The default is 0 (disabled).',
	'GPSTRACK_LOG_OPTIMIZE_START' => 'Starting GPS data optimizing (total: %s)',
	'GPSTRACK_LOG_OPTIMIZE_FINISHED' => 'Finished GPS data optimizing (total: %s)',
	'GPSTRACK_LOG_ACCURACY_SKIP' => 'GPS accuracy %s > %s, exiting!',
	'GPSTRACK_LOG_ERROR_ACTION_CODE' => 'Error in GPS action code: %s',
	'GPSTRACK_LOG_ERROR_EXCEPTION' => 'Error: exception %s, %s.',
	'GPSTRACK_NEW_DEVICE' => 'New GPS Device',
	'GPSTRACK_JS_ERROR' => 'An error occurred',
/* end module names */


'GPSTRACK_ACTION_HINT'=>'You can use %USER% or %LOCATION% in the message.',
'GPSTRACK_ADDRESS_PLACEHOLDER'=>'Address...',
'GPSTRACK_DATE_FROM_PLACEHOLDER'=>'date from...',
'GPSTRACK_DATE_TO_PLACEHOLDER'=>'date to...',
'GPSTRACK_RESOLVE_ADDRESS'=>'Resolve address',
'GPSTRACK_NO_LIMIT'=>'0 = no limit',
'GPSTRACK_AUTO_OPTIMIZE'=>'Daily log optimization:',
'GPSTRACK_AUTO_OPTIMIZE_HINT'=>'Runs at 3 a.m. when turned on',
'GPSTRACK_OPTIMIZE_DISTANCE'=>'Distance for optimization:',
'GPSTRACK_OPTIMIZE_DISTANCE_HINT'=>'Works for points not associated with specific location',
'GPSTRACK_KMH'=>'Km/h',
'GPSTRACK_TESTING'=>'Testing',
'GPSTRACK_MY_POSITION'=>'My Position',
'GPSTRACK_POSITION_ERROR'=>'Error getting position',
'GPSTRACK_GEOLOCATION_UNSUPPORTED'=>'Geolocation is not supported',


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
