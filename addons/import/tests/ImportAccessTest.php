<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2026
 */

use App\Addons\Import\ImportServiceProvider;
use App\Extensions\ExtensionManager;
use App\Http\Middleware\RequireAdminPassword;
use App\Models\Admin\Admin;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ImportAccessTest extends TestCase
{
    use RefreshDatabase;

    private const DATABASE = ['host' => 'old.example', 'port' => 3306, 'database' => 'old', 'username' => 'u', 'password' => 'p'];

    public function createApplication(): Application
    {
        $app = parent::createApplication();
        ExtensionManager::writeExtensionJson([
            'addons' => [[
                'uuid' => 'import',
                'version' => '1.0',
                'type' => 'addon',
                'installed' => true,
                'enabled' => true,
                'api' => ['providers' => [['provider' => ImportServiceProvider::class]]],
            ]],
        ]);
        $app['settings']->addCard('extensions', 'extensions.settings.title', 'extensions.settings.description', 3, null, true, 2, 'bi bi-plugin');
        $app['extension']->autoload($app);
        $app['router']->getRoutes()->refreshNameLookups();

        return $app;
    }

    protected function tearDown(): void
    {
        ExtensionManager::writeExtensionJson([]);
        parent::tearDown();
    }

    public static function imports(): array
    {
        return [
            'clientxcms v1' => ['/admin/import/v1', 'clientxcms:v1-migrate', []],
            'whmcs' => ['/admin/import/whmcs', 'clientxcms:whmcs-migrate', ['key' => 'k']],
        ];
    }

    private function asStaff(array $permissions): Admin
    {
        if ($permissions === ['*']) {
            $this->seed(AdminSeeder::class);
            $admin = Admin::first();
            $admin->role->update(['is_admin' => true]);
        } else {
            $admin = $this->createAdminWithPermissions($permissions);
        }
        $this->be($admin, 'admin');
        $this->withSession([RequireAdminPassword::SESSION_KEY => time()]);

        return $admin;
    }

    #[DataProvider('imports')]
    public function test_a_role_with_settings_permission_cannot_empty_the_shop(string $url, string $command, array $extra): void
    {
        $this->asStaff(['admin.manage_settings']);
        Artisan::shouldReceive('call')->never();

        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients'], 'truncate' => '1'])->assertForbidden();
        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients']])->assertForbidden();
    }

    #[DataProvider('imports')]
    public function test_a_role_without_settings_permission_is_refused(string $url, string $command, array $extra): void
    {
        $this->asStaff(['admin.manage_invoices']);
        Artisan::shouldReceive('call')->never();

        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients']])->assertForbidden();
    }

    #[DataProvider('imports')]
    public function test_an_option_that_is_not_an_import_choice_is_refused(string $url, string $command, array $extra): void
    {
        $this->asStaff(['*']);
        Artisan::shouldReceive('call')->never();

        foreach (['force', 'all', 'host', 'dbname', 'password', 'skip-pending'] as $option) {
            $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients', $option]])->assertInvalid('importables.1');
        }
        $this->json('POST', $url, self::DATABASE + $extra)->assertInvalid('importables');
        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => []])->assertInvalid('importables');
    }

    #[DataProvider('imports')]
    public function test_a_full_administrator_imports_and_empties_the_tables_on_request(string $url, string $command, array $extra): void
    {
        $this->asStaff(['*']);
        Artisan::shouldReceive('call')->once()->with($command, Mockery::on(fn ($options) => ($options['--clients'] ?? null) === 'true' && ! empty($options['--force'])))->andReturn(0);
        Artisan::shouldReceive('output')->andReturn('done');

        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients'], 'truncate' => '1'])->assertOk();
    }

    #[DataProvider('imports')]
    public function test_the_password_of_the_administrator_is_asked_again(string $url, string $command, array $extra): void
    {
        $this->asStaff(['*']);
        $this->withSession([RequireAdminPassword::SESSION_KEY => 0]);
        Artisan::shouldReceive('call')->never();

        $this->json('POST', $url, self::DATABASE + $extra + ['importables' => ['clients'], 'truncate' => '1'])->assertStatus(423);
    }
}
