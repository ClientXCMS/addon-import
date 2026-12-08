<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => 'Importar',
    'description' => 'Importe um banco de dados da versão antiga do ClientXCMS V1 ou do WHMCS para esta instância do ClientXCMS NextGen com facilidade',
    'importwhmcs' => 'A importação via WHMCS estará disponível em breve',
    'importclientxcms' => 'Importar da versão antiga do ClientXCMS',
    'db' => [
        'host' => 'Host',
        'port' => 'Porta',
        'database' => 'Base de dados',
        'username' => 'Nome de usuário',
        'password' => 'Palavra de passagem',
    ],
    'v1' => [
        'importables' => [
            'products' => 'Produzir',
            'groups' => 'Grupos',
            'servers' => 'Servidores',
            'services' => 'Serviços',
            'invoices' => 'Contas',
            'clients' => 'Clientes',
            'pterodactyl' => 'Configurando o Pterodáctilo',
            'proxmox' => 'Configurando Proxmox',
            'oses' => 'Sistemas operacionais Proxmox',
            'templates' => 'Modelos Proxmox',
            'plesk' => 'Configurando o Plesk',
            'socialauth' => 'Link socialAuth+',
            'support' => 'Tickets e Departamentos de Suporte',
            'wisp' => 'Configurando o Wisp',
            'proxmox_ipam' => 'Configuração Proxmox IPAM',
        ],
        'fromv1' => 'Importar da versão antiga do ClientXCMS',
        'title' => 'ClienteXCMS v1',
        'description' => 'Importar da versão antiga do ClientXCMS',
    ],
    'whmcs' => [
        'importables' => [
            'products' => 'Produzir',
            'groups' => 'Grupos',
            'servers' => 'Servidores',
            'services' => 'Serviços',
            'clients' => 'Clientes',
            'pterodactyl' => 'Configuração do pterodáctilo',
            'wisp' => 'Configurando o wisp',
            'invoices' => 'Contas',
        ],
        'fromwhmcs' => 'Importar do WHMCS',
        'title' => 'WHMCS',
        'key' => 'Chave do codificador',
        'keyhelp' => 'A chave do codificador é usada para descriptografar os dados WHMCS. Está disponível no arquivo WHMCS configuration.php',
        'description' => 'Importar do WHMCS',
    ],
    'downloadreport' => 'Baixe o relatório',
    'import' => 'Importador',
    'delay' => 'Aguarde, a importação pode demorar algum tempo para carregar a página.',
    'truncate' => 'Esvaziar tabelas antes da importação (altamente recomendado)',
];
