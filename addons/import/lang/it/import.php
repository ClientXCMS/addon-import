<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Importazione',
    'description' => 'Importa facilmente un database dalla vecchia versione di ClientXCMS V1 o da WHMCS a questa istanza di ClientXCMS NextGen',
    'importwhmcs' => 'L\'importazione tramite WHMCS sarà presto disponibile',
    'importclientxcms' => 'Importa da vecchia versione di ClientXCMS',
    'db' => [
        'host' => 'Host',
        'port' => 'Porto',
        'database' => 'Banca dati',
        'username' => 'Nome utente',
        'password' => 'Parola di Passo',
    ],
    'v1' => [
        'importables' => [
            'products' => 'Produrre',
            'groups' => 'Gruppi',
            'servers' => 'Server',
            'services' => 'Servizi',
            'invoices' => 'Bollette',
            'clients' => 'Clientela',
            'pterodactyl' => 'Configurazione di Pterodattilo',
            'proxmox' => 'Configurazione di Proxmox',
            'oses' => 'Sistemi operativi Proxmox',
            'templates' => 'Modelli Proxmox',
            'plesk' => 'Configurazione di Plesk',
            'socialauth' => 'Collegamento socialeAuth+',
            'support' => 'Ticket e dipartimenti di supporto',
            'wisp' => 'Configurazione di Wisp',
            'proxmox_ipam' => 'Configurazione IPAM Proxmox',
        ],
        'fromv1' => 'Importa da vecchia versione di ClientXCMS',
        'title' => 'ClientXCMS v1',
        'description' => 'Importa da vecchia versione di ClientXCMS',
    ],
    'whmcs' => [
        'importables' => [
            'products' => 'Produrre',
            'groups' => 'Gruppi',
            'servers' => 'Server',
            'services' => 'Servizi',
            'clients' => 'Clientela',
            'pterodactyl' => 'Configurazione di pterodattilo',
            'wisp' => 'Configurazione di wisp',
            'invoices' => 'Bollette',
        ],
        'fromwhmcs' => 'Importa da WHMCS',
        'title' => 'WHMCS',
        'key' => 'Tasto encoder',
        'keyhelp' => 'La chiave del codificatore viene utilizzata per decrittografare i dati WHMCS. È disponibile nel file configurazione.php di WHMCS',
        'description' => 'Importa da WHMCS',
    ],
    'downloadreport' => 'Scarica il verbale',
    'import' => 'Importatore',
    'delay' => 'Attendi prego, l\'importazione potrebbe richiedere del tempo per caricare la pagina.',
    'truncate' => 'Tabelle vuote prima dell\'importazione (fortemente consigliato)',
];
