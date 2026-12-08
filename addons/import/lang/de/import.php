<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Import',
    'description' => 'Importieren Sie problemlos eine Datenbank aus der alten Version von ClientXCMS V1 oder von WHMCS in diese Instanz von ClientXCMS NextGen',
    'importwhmcs' => 'Der Import über WHMCS wird in Kürze verfügbar sein',
    'importclientxcms' => 'Import aus der alten Version von ClientXCMS',
    'db' => [
        'host' => 'Host',
        'port' => 'Port',
        'database' => 'Datenbank',
        'username' => 'Nutzername',
        'password' => 'Wort Pass',
    ],
    'v1' => [
        'importables' => [
            'products' => 'Produkte',
            'groups' => 'Gruppen',
            'servers' => 'Diener',
            'services' => 'Dienstleistungen',
            'invoices' => 'Rechnungen',
            'clients' => 'Kundschaft',
            'pterodactyl' => 'Konfigurieren des Pterodaktylus',
            'proxmox' => 'Proxmox konfigurieren',
            'oses' => 'Proxmox-Betriebssysteme',
            'templates' => 'Proxmox-Modelle',
            'plesk' => 'Plesk konfigurieren',
            'socialauth' => 'Sozialer LinkAuth+',
            'support' => 'Ticket- und Supportabteilungen',
            'wisp' => 'Konfigurieren von Wisp',
            'proxmox_ipam' => 'Proxmox IPAM-Konfiguration',
        ],
        'fromv1' => 'Import aus der alten Version von ClientXCMS',
        'title' => 'ClientXCMS v1',
        'description' => 'Import aus der alten Version von ClientXCMS',
    ],
    'whmcs' => [
        'importables' => [
            'products' => 'Produkte',
            'groups' => 'Gruppen',
            'servers' => 'Diener',
            'services' => 'Dienstleistungen',
            'clients' => 'Kundschaft',
            'pterodactyl' => 'Pterodaktylus-Konfiguration',
            'wisp' => 'Wisp konfigurieren',
            'invoices' => 'Rechnungen',
        ],
        'fromwhmcs' => 'Import aus WHMCS',
        'title' => 'WHMCS',
        'key' => 'Encoderschlüssel',
        'keyhelp' => 'Der Encoderschlüssel wird zum Entschlüsseln von WHMCS-Daten verwendet. Es ist in der WHMCS-Datei „configuration.php“ verfügbar',
        'description' => 'Import aus WHMCS',
    ],
    'downloadreport' => 'Laden Sie den Bericht herunter',
    'import' => 'Importeur',
    'delay' => 'Bitte warten Sie, der Import kann einige Zeit dauern, bis die Seite geladen ist.',
    'truncate' => 'Leere Tabellen vor dem Import (dringend empfohlen)',
];
