<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */
return [
    'title' => '进口',
    'description' => '轻松地将数据库从旧版本的 ClientXCMS V1 或 WHMCS 导入到此 ClientXCMS NextGen 实例',
    'importwhmcs' => '通过 WHMCS 导入即将推出',
    'importclientxcms' => '从旧版本的 ClientXCMS 导入',
    'db' => [
        'host' => '主机',
        'port' => '端口',
        'database' => '数据库',
        'username' => '用户名',
        'password' => '密码',
    ],
    'v1' => [
        'importables' => [
            'products' => '产品',
            'groups' => '组',
            'servers' => '服务器',
            'services' => '服务',
            'invoices' => '发票',
            'clients' => '客户',
            'pterodactyl' => '配置翼手龙',
            'proxmox' => '配置 Proxmox',
            'oses' => 'Proxmox 操作系统',
            'templates' => 'Proxmox 型号',
            'plesk' => '配置 Plesk',
            'socialauth' => '社交链接Auth+',
            'support' => '票务和支持部门',
            'wisp' => '配置小精灵',
            'proxmox_ipam' => 'Proxmox IPAM 配置',
        ],
        'fromv1' => '从旧版本的 ClientXCMS 导入',
        'title' => '客户端XCMS v1',
        'description' => '从旧版本的 ClientXCMS 导入',
    ],
    'whmcs' => [
        'importables' => [
            'products' => '产品',
            'groups' => '组',
            'servers' => '服务器',
            'services' => '服务',
            'clients' => '客户',
            'pterodactyl' => '翼手龙设置',
            'wisp' => '配置小精灵',
            'invoices' => '发票',
        ],
        'fromwhmcs' => '从 WHMCS 导入',
        'title' => '世界健康管理系统',
        'key' => '编码器键',
        'keyhelp' => '编码器密钥用于解密 WHMCS 中的数据。 它可以在 WHMCS configuration.php 文件中找到',
        'description' => '从 WHMCS 导入',
    ],
    'downloadreport' => '下载报告',
    'import' => '导入',
    'delay' => '请耐心等待，导入可能需要一些时间才能加载页面。',
    'truncate' => '导入前清空表（强烈推荐）',
];
