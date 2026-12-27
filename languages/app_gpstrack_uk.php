<?php

$dictionary=array(

'GPSTRACK_ACTION_ENTERING'=>'Вхід у локацію',
'GPSTRACK_ACTION_LEAVING'=>'Вихід із локації',
'GPSTRACK_ACTION_ENTERING_OR_LEAVING'=>'Вхід або вихід',
'GPSTRACK_OPTIONS'=>'Налаштування',
'GPSTRACK_APIKEY'=>'API-ключ (необов\'язково):',
'GPSTRACK_MAPPROVIDER'=>'Сервіс карт:',
'GPSTRACK_MAPTYPE'=>'Тип карти:',
'GPSTRACK_MAPTYPE_MAP'=>'Схема',
'GPSTRACK_MAPTYPE_SATELLITE'=>'Супутник',
'GPSTRACK_MAPTYPE_HYBRID'=>'Гібрид',
'GPSTRACK_MAX_ACCURACY'=>'Максимальне значення точності:',
'GPSTRACK_MAX_ACCURACY_DESC'=>'Якщо точність перевищує зазначену — значення не буде збережено. Значення за замовчуванням: 0 (функція вимкнена).',
'GPSTRACK_ACTION_HINT'=>'У повідомленні можна використовувати %USER% або %LOCATION%.',
'GPSTRACK_ADDRESS_PLACEHOLDER'=>'Адреса...',
'GPSTRACK_DATE_FROM_PLACEHOLDER'=>'дата з...',
'GPSTRACK_DATE_TO_PLACEHOLDER'=>'дата до...',
'GPSTRACK_RESOLVE_ADDRESS'=>'Визначити адресу',
'GPSTRACK_NO_LIMIT'=>'0 = без обмежень',
'GPSTRACK_AUTO_OPTIMIZE'=>'Щоденна оптимізація журналу:',
'GPSTRACK_AUTO_OPTIMIZE_HINT'=>'Запускається о 3 годині ночі, якщо увімкнено',
'GPSTRACK_OPTIMIZE_DISTANCE'=>'Відстань для оптимізації:',
'GPSTRACK_OPTIMIZE_DISTANCE_HINT'=>'Працює для точок, не прив’язаних до конкретної локації',
'GPSTRACK_KMH'=>'км/год',
'GPSTRACK_TESTING'=>'Перевірка',
'GPSTRACK_MY_POSITION'=>'Моє місцезнаходження',
'GPSTRACK_POSITION_ERROR'=>'Помилка отримання місцеположення',
'GPSTRACK_GEOLOCATION_UNSUPPORTED'=>'Геолокація не підтримується',
/* end module names */

);

foreach ($dictionary as $k=>$v) {
 if (!defined('LANG_'.$k)) {
  define('LANG_'.$k, $v);
 }
}
