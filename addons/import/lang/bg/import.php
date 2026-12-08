<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Импортиране',
    'description' => 'Импортирайте база данни от старата версия на ClientXCMS V1 или от WHMCS в този екземпляр на ClientXCMS NextGen с лекота',
    'importwhmcs' => 'Импортиране чрез WHMCS ще бъде достъпно скоро',
    'importclientxcms' => 'Импортиране от стара версия на ClientXCMS',
    'db' => [
        'host' => 'Хост',
        'port' => 'Порт',
        'database' => 'База данни',
        'username' => 'Потребителско име',
        'password' => 'Парола',
    ],
    'v1' => [
        'importables' => [
            'products' => 'Продукти',
            'groups' => 'Групи',
            'servers' => 'Сървъри',
            'services' => 'Услуги',
            'invoices' => 'Фактури',
            'clients' => 'Клиенти',
            'pterodactyl' => 'Конфигуриране на Pterodactyl',
            'proxmox' => 'Конфигуриране на Proxmox',
            'oses' => 'Операционни системи Proxmox',
            'templates' => 'Шаблони Proxmox',
            'plesk' => 'Конфигуриране на Plesk',
            'socialauth' => 'Връзка SocialAuth+',
            'support' => 'Тикети и отдели за поддръжка',
            'wisp' => 'Конфигуриране на Wisp',
            'proxmox_ipam' => 'IPAM конфигурация на Proxmox',
        ],
        'fromv1' => 'Импортиране от стара версия на ClientXCMS',
        'title' => 'ClientXCMS v1',
        'description' => 'Импортиране от стара версия на ClientXCMS',
    ],
    'whmcs' => [
        'importables' => [
            'products' => 'Продукти',
            'groups' => 'Групи',
            'servers' => 'Сървъри',
            'services' => 'Услуги',
            'clients' => 'Клиенти',
            'pterodactyl' => 'Конфигурация на Pterodactyl',
            'wisp' => 'Конфигурация на Wisp',
            'invoices' => 'Фактури',
        ],
        'fromwhmcs' => 'Импортиране от WHMCS',
        'title' => 'WHMCS',
        'key' => 'Ключ на енкодер',
        'keyhelp' => 'Ключът на енкодера се използва за дешифриране на WHMCS данни. Наличен е във файла WHMCS configuration.php',
        'description' => 'Импортиране от WHMCS',
    ],
    'downloadreport' => 'Изтеглете доклада',
    'import' => 'Импортиране',
    'delay' => 'Моля, изчакайте — импортирането може да отнеме известно време при зареждането на страницата.',
    'truncate' => 'Изпразване на таблиците преди импортиране (силно препоръчително)',
];
