<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Importeren',
    'description' => 'Importeer eenvoudig een database uit de oude versie van ClientXCMS V1 of uit WHMCS naar dit exemplaar van ClientXCMS NextGen',
    'importwhmcs' => 'Importeren via WHMCS is binnenkort beschikbaar',
    'importclientxcms' => 'Importeren uit oude versie van ClientXCMS',
    'db' => [
        'host' => 'Host',
        'port' => 'Poort',
        'database' => 'Databank',
        'username' => 'Gebruikersnaam',
        'password' => 'Woord van paspoort',
    ],
    'v1' => [
        'importables' => [
            'products' => 'Produceren',
            'groups' => 'Groepen',
            'servers' => 'Servers',
            'services' => 'Diensten',
            'invoices' => 'Rekeningen',
            'clients' => 'Klanten',
            'pterodactyl' => 'Pterodactyl configureren',
            'proxmox' => 'Proxmox configureren',
            'oses' => 'Proxmox-besturingssystemen',
            'templates' => 'Proxmox-modellen',
            'plesk' => 'Plesk configureren',
            'socialauth' => 'Sociale linkAuth+',
            'support' => 'Tickets- en ondersteuningsafdelingen',
            'wisp' => 'Wisp configureren',
            'proxmox_ipam' => 'Proxmox IPAM-configuratie',
        ],
        'fromv1' => 'Importeren uit oude versie van ClientXCMS',
        'title' => 'ClientXCMS v1',
        'description' => 'Importeren uit oude versie van ClientXCMS',
    ],
    'whmcs' => [
        'importables' => [
            'products' => 'Produceren',
            'groups' => 'Groepen',
            'servers' => 'Servers',
            'services' => 'Diensten',
            'clients' => 'Klanten',
            'pterodactyl' => 'Pterodactyl-configuratie',
            'wisp' => 'Wisp configureren',
            'invoices' => 'Rekeningen',
        ],
        'fromwhmcs' => 'Importeren uit WHMCS',
        'title' => 'WHMCS',
        'key' => 'Encodersleutel',
        'keyhelp' => 'De encodersleutel wordt gebruikt om WHMCS-gegevens te decoderen. Het is beschikbaar in het WHMCS-configuratie.php-bestand',
        'description' => 'Importeren uit WHMCS',
    ],
    'downloadreport' => 'Download het rapport',
    'import' => 'Importeur',
    'delay' => 'Een ogenblik geduld, het importeren kan enige tijd duren voordat de pagina is geladen.',
    'truncate' => 'Lege tabellen vóór import (sterk aanbevolen)',
];
