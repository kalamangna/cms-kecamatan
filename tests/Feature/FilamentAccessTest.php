<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Models\Kecamatan;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FilamentAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_admin_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    public function test_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'username' => 'kalamangna',
            'password' => Hash::make('Syazani'),
        ]);

        Role::create(['name' => 'super_admin']);
        $user->assignRole('super_admin');

        Livewire::test(Login::class)
            ->fillForm([
                'login' => 'kalamangna',
                'password' => 'Syazani',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin/sinjai-tengah');

        $this->assertAuthenticatedAs($user);
    }

    public function test_super_admin_defaults_to_current_domain_tenant_instead_of_first_alphabetical_tenant(): void
    {
        Kecamatan::create([
            'name' => 'Bulupoddo',
            'slug' => 'bulupoddo',
            'code' => 'BLP',
            'domain' => 'bulupoddo.sinjaikab.go.id',
            'is_active' => true,
        ]);

        $sinjaiTengah = Kecamatan::where('slug', 'sinjai-tengah')->firstOrFail();
        app(TenantContext::class)->set($sinjaiTengah);

        $user = User::factory()->create([
            'username' => 'superadmin_test',
            'password' => Hash::make('password123'),
        ]);
        Role::firstOrCreate(['name' => 'super_admin']);
        $user->assignRole('super_admin');

        Livewire::test(Login::class)
            ->fillForm([
                'login' => 'superadmin_test',
                'password' => 'password123',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin/sinjai-tengah');
    }

    public function test_lihat_website_button_points_to_active_tenant_domain(): void
    {
        $bulupoddo = Kecamatan::create([
            'name' => 'Bulupoddo',
            'slug' => 'bulupoddo',
            'code' => 'BLP',
            'domain' => 'bulupoddo.sinjaikab.go.id',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'username' => 'superadmin_view_site',
            'password' => Hash::make('password123'),
        ]);
        Role::firstOrCreate(['name' => 'super_admin']);
        $user->assignRole('super_admin');

        $this->actingAs($user)
            ->get('http://sinjaitengah.sinjaikab.go.id/admin/'.$bulupoddo->slug)
            ->assertOk()
            ->assertSee('href="http://bulupoddo.sinjaikab.go.id/"', false)
            ->assertSee('Lihat Website');
    }

    public function test_home_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
