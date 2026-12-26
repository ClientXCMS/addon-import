<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */

namespace App\Addons\Import\Controllers;

use App\Models\Admin\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ImportController extends \App\Http\Controllers\Controller
{
    /** Options of `clientxcms:v1-migrate` that choose what is imported. */
    private const V1_IMPORTABLES = ['products', 'groups', 'servers', 'services', 'invoices', 'clients', 'pterodactyl', 'proxmox', 'oses', 'templates', 'plesk', 'socialauth', 'support', 'wisp', 'proxmox_ipam'];

    /** Options of `clientxcms:whmcs-migrate` that choose what is imported. */
    private const WHMCS_IMPORTABLES = ['products', 'groups', 'servers', 'services', 'clients', 'pterodactyl', 'wisp', 'invoices'];

    /**
     * An import writes into the tables of the shop (and empties them on request): only a full administrator runs it.
     */
    private function authorizeImport(): void
    {
        staff_aborts_permission(Permission::MANAGE_SETTINGS);
        abort_unless(auth('admin')->user()?->role?->isAdmin(), 403);
    }

    public function index()
    {
        staff_aborts_permission(Permission::MANAGE_SETTINGS);

        return view('import_admin::index');
    }

    public function importv1()
    {
        staff_aborts_permission(Permission::MANAGE_SETTINGS);

        return view('import_admin::import/v1', ['output' => null]);
    }

    public function importWHMCS()
    {
        staff_aborts_permission(Permission::MANAGE_SETTINGS);

        return view('import_admin::import/whmcs', ['output' => null]);
    }

    public function importDataFromWHMCS(Request $request)
    {
        $this->authorizeImport();
        $request->validate([
            'host' => ['required', 'regex:/^[\w\-.]+$/'],
            'port' => ['required', 'numeric', 'min:1', 'max:65535'],
            'database' => 'required',
            'username' => 'required',
            'password' => 'required',
            'key' => 'required',
            'importables' => ['required', 'array', 'min:1'],
            'importables.*' => ['string', Rule::in(self::WHMCS_IMPORTABLES)],
        ]);
        $options = [
            '--dbname' => $request->input('database'),
            '--host' => $request->input('host'),
            '--username' => $request->input('username'),
            '--password' => $request->input('password'),
            '--key' => $request->input('key'),
        ];
        if ($request->input('port') != 3306) {
            $options['--port'] = $request->input('port');
        }
        if ($request->input('truncate') != null) {
            $options['--force'] = 'true';
        }
        foreach ($request->input('importables') as $table) {
            $options['--'.$table] = 'true';
        }
        \Artisan::call('clientxcms:whmcs-migrate', $options);
        $output = \Artisan::output();
        \Storage::disk('local')->put('import.log', $output);

        return view('import_admin::import/v1', ['output' => $output]);
    }

    public function importDataFromv1(Request $request)
    {
        $this->authorizeImport();
        $request->validate([
            'host' => ['required', 'regex:/^[\w\-.]+$/'],
            'port' => ['required', 'numeric', 'min:1', 'max:65535'],
            'database' => 'required',
            'username' => 'required',
            'password' => 'required',
            'importables' => ['required', 'array', 'min:1'],
            'importables.*' => ['string', Rule::in(self::V1_IMPORTABLES)],
        ]);
        $options = [
            '--force' => $request->input('truncate') != null,
            '--host' => $request->input('host'),
            '--port' => $request->input('port'),
            '--dbname' => $request->input('database'),
            '--username' => $request->input('username'),
            '--password' => $request->input('password'),
        ];
        foreach ($request->input('importables') as $table) {
            $options['--'.$table] = 'true';
        }
        \Artisan::call('clientxcms:v1-migrate', $options);
        $output = \Artisan::output();
        \Storage::disk('local')->put('import.log', $output);

        return view('import_admin::import/whmcs', ['output' => $output]);
    }

    public function downloadReport()
    {
        staff_aborts_permission(Permission::MANAGE_SETTINGS);
        $path = \Storage::disk('local')->path('import.log');

        return response()->download($path);
    }
}
