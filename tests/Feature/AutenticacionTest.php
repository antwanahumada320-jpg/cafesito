<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pruebas de MOD-01 (roles, login y sesión segura).
 * IMPORTANTE: usan una base MySQL de pruebas (cafesito_test), ver README-INSTALACION.md.
 */
class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    private const CLAVE_ADMIN = 'Cambiar_2026*';

    protected function setUp(): void
    {
        parent::setUp();
        // Carga roles y administrador inicial, igual que en desarrollo
        $this->seed(DatabaseSeeder::class);
    }

    public function test_existen_los_tres_roles(): void
    {
        $this->assertEqualsCanonicalizing(
            ['administrador', 'cajero', 'mesero'],
            Role::pluck('nombre')->all()
        );
    }

    public function test_se_crea_el_administrador_con_clave_cifrada(): void
    {
        $admin = User::where('email', 'admin@cafesito.test')->firstOrFail();

        $this->assertSame('administrador', $admin->role->nombre);
        $this->assertTrue($admin->activo);
        $this->assertStringStartsWith('$2y$', $admin->getRawOriginal('password'));
        $this->assertTrue(Hash::check(self::CLAVE_ADMIN, $admin->password));
    }

    public function test_el_formulario_de_login_se_muestra(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    public function test_login_correcto_entra_al_panel_y_registra_ultimo_acceso(): void
    {
        $respuesta = $this->post('/login', [
            'email'    => 'admin@cafesito.test',
            'password' => self::CLAVE_ADMIN,
        ]);

        $respuesta->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->assertNotNull(User::where('email', 'admin@cafesito.test')->first()->ultimo_acceso);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Administrador Cafesito')
            ->assertSee('administrador');
    }

    public function test_credenciales_incorrectas_dan_mensaje_generico(): void
    {
        $this->from('/login')->post('/login', [
            'email'    => 'admin@cafesito.test',
            'password' => 'clave-equivocada',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Credenciales incorrectas o usuario inactivo.']);

        $this->assertGuest();
    }

    public function test_correo_inexistente_da_el_mismo_mensaje(): void
    {
        $this->from('/login')->post('/login', [
            'email'    => 'nadie@cafesito.test',
            'password' => 'lo-que-sea',
        ])->assertSessionHasErrors(['email' => 'Credenciales incorrectas o usuario inactivo.']);

        $this->assertGuest();
    }

    public function test_campos_vacios_se_validan_en_el_servidor(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_puede_ingresar(): void
    {
        User::where('email', 'admin@cafesito.test')->update(['activo' => false]);

        $this->from('/login')->post('/login', [
            'email'    => 'admin@cafesito.test',
            'password' => self::CLAVE_ADMIN,
        ])->assertSessionHasErrors(['email' => 'Credenciales incorrectas o usuario inactivo.']);

        $this->assertGuest();
    }

    public function test_el_sexto_intento_seguido_recibe_429(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', [
                'email'    => 'admin@cafesito.test',
                'password' => 'incorrecta',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'email'    => 'admin@cafesito.test',
            'password' => 'incorrecta',
        ])->assertStatus(429);
    }

    public function test_el_dashboard_esta_protegido(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_logout_cierra_la_sesion_y_bloquea_el_dashboard(): void
    {
        $admin = User::where('email', 'admin@cafesito.test')->firstOrFail();

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_un_usuario_autenticado_no_ve_el_formulario_de_login(): void
    {
        $admin = User::where('email', 'admin@cafesito.test')->firstOrFail();

        $this->actingAs($admin)->get('/login')->assertRedirect();
    }
}
