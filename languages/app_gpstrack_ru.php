<?php


$dictionary=array(

'GPSTRACK_ACTION_ENTERING'=>'Вход в локацию',
'GPSTRACK_ACTION_LEAVING'=>'Выход из локации',
'GPSTRACK_ACTION_ENTERING_OR_LEAVING'=>'Вход или выход',
'GPSTRACK_OPTIONS'=>'Настройки',
'GPSTRACK_APIKEY'=>'API ключ (не обязательно):',
'GPSTRACK_MAPPROVIDER'=>'Сервис карт:',
'GPSTRACK_MAPTYPE'=>'Тип карты:',
'GPSTRACK_MAPTYPE_MAP'=>'Схема',
'GPSTRACK_MAPTYPE_SATELLITE'=>'Спутник',
'GPSTRACK_MAPTYPE_HYBRID'=>'Гибрид',
'GPSTRACK_MAX_ACCURACY'=>'Максимальное значение точности:',
'GPSTRACK_MAX_ACCURACY_DESC'=>'Если точность превышает указанную - значение не будет сохранено. Значение по-умолчанию: 0 (функция отключена).',
	'GPSTRACK_LOG_OPTIMIZE_START' => 'Запуск оптимизации GPS-данных (всего: %s)',
	'GPSTRACK_LOG_OPTIMIZE_FINISHED' => 'Оптимизация GPS-данных завершена (всего: %s)',
	'GPSTRACK_LOG_ACCURACY_SKIP' => 'Точность GPS %s > %s, выход!',
	'GPSTRACK_LOG_ERROR_ACTION_CODE' => 'Ошибка в коде GPS-действия: %s',
	'GPSTRACK_LOG_ERROR_EXCEPTION' => 'Ошибка: исключение %s, %s.',
	'GPSTRACK_NEW_DEVICE' => 'Новое GPS-устройство',
	'GPSTRACK_JS_ERROR' => 'Возникла ошибка',
/* end module names */


'GPSTRACK_ACTION_HINT'=>'В сообщении можно использовать %USER% или %LOCATION%.',
'GPSTRACK_ADDRESS_PLACEHOLDER'=>'Адрес...',
'GPSTRACK_DATE_FROM_PLACEHOLDER'=>'дата с...',
'GPSTRACK_DATE_TO_PLACEHOLDER'=>'дата по...',
'GPSTRACK_RESOLVE_ADDRESS'=>'Определить адрес',
'GPSTRACK_NO_LIMIT'=>'0 = без ограничений',
'GPSTRACK_AUTO_OPTIMIZE'=>'Ежедневная оптимизация журнала:',
'GPSTRACK_AUTO_OPTIMIZE_HINT'=>'Запускается в 3 часа ночи, если включено',
'GPSTRACK_OPTIMIZE_DISTANCE'=>'Расстояние для оптимизации:',
'GPSTRACK_OPTIMIZE_DISTANCE_HINT'=>'Работает для точек, не привязанных к конкретной локации',
'GPSTRACK_KMH'=>'км/ч',
'GPSTRACK_TESTING'=>'Проверка',
'GPSTRACK_MY_POSITION'=>'Моё местоположение',
'GPSTRACK_POSITION_ERROR'=>'Ошибка получения местоположения',
'GPSTRACK_GEOLOCATION_UNSUPPORTED'=>'Геолокация не поддерживается',


);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
