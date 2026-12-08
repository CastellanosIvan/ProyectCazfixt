<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\CodigoOtp;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CazFixtTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_principal_responde_correctamente(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_la_pagina_login_responde_correctamente(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_el_dashboard_requiere_autenticacion(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_un_login_incorrecto_muestra_errores(): void
    {
        $response = $this->from('/login')->post('/login', [
            'correo' => 'correo@incorrecto.com',
            'clave' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors('correo');
    }

    public function test_un_producto_se_registra_en_la_base_de_datos(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $categoria = Categoria::factory()->create();

        $this->actingAs($admin)->post('/productos', [
            'nombre' => 'Teclado mecánico de prueba',
            'descripcion' => 'Teclado mecánico usado para validar el registro automatizado del producto.',
            'precio' => 500,
            'existencia' => 10,
            'activo' => 1,
            'categorias' => [$categoria->id],
        ])->assertRedirect();

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Teclado mecánico de prueba',
        ]);
    }

    public function test_un_usuario_autenticado_puede_acceder_al_dashboard(): void
    {
        $usuario = Usuario::factory()->cliente()->create();

        $response = $this->actingAs($usuario)->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_las_paginas_publicas_responden(): void
    {
        foreach (['/', '/productos', '/categorias', '/quienes-somos', '/mision-vision', '/ubicacion', '/contacto', '/login', '/registro'] as $ruta) {
            $this->get($ruta)->assertOk();
        }

        $this->get('/diagrama-er')->assertRedirect('/login');
    }

    public function test_un_administrador_inicia_sesion_y_entra_al_panel(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        Mail::fake();

        $this->post('/login', [
            'correo' => $admin->correo,
            'clave' => 'Password123',
        ])->assertRedirect('/login/verificar');

        CodigoOtp::where('usuario_id', $admin->id)->update([
            'codigo' => Hash::make('123456'),
        ]);

        $this->post('/login/verificar', [
            'codigo' => '123456',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);
        $this->get('/dashboard')->assertOk();
        $this->get('/usuarios')->assertOk();
        $this->get('/bitacoras')->assertOk();
        $this->get('/diagrama-er')->assertOk();
    }

    public function test_un_cliente_no_puede_entrar_a_usuarios_ni_a_bitacoras(): void
    {
        $cliente = Usuario::factory()->cliente()->create();

        $this->actingAs($cliente)->get('/usuarios')->assertForbidden();
        $this->actingAs($cliente)->get('/bitacoras')->assertForbidden();
        $this->actingAs($cliente)->get('/diagrama-er')->assertForbidden();
        $this->actingAs($cliente)->get('/ventas/crear')->assertForbidden();
        $this->actingAs($cliente)->get('/ventas')->assertOk();
    }

    public function test_un_gerente_edita_clientes_pero_no_crea_usuarios_ni_ve_bitacoras(): void
    {
        $gerente = Usuario::factory()->gerente()->create();
        $cliente = Usuario::factory()->cliente()->create();
        $admin = Usuario::factory()->administrador()->create();

        $this->actingAs($gerente)->get('/usuarios')->assertOk();
        $this->actingAs($gerente)->get('/usuarios/crear')->assertForbidden();
        $this->actingAs($gerente)->get("/usuarios/{$cliente->id}/editar")->assertOk();
        $this->actingAs($gerente)->get("/usuarios/{$admin->id}/editar")->assertForbidden();
        $this->actingAs($gerente)->get('/bitacoras')->assertForbidden();
    }

    public function test_un_cliente_no_puede_publicar_ni_editar_productos(): void
    {
        $categoria = Categoria::factory()->create();
        $cliente = Usuario::factory()->cliente()->create();
        $empleado = Usuario::factory()->gerente()->create();

        $this->actingAs($cliente)->post('/productos', [
            'nombre' => 'Bomba hidráulica de prueba',
            'descripcion' => 'Producto publicado por un cliente vendedor para la prueba automatizada.',
            'precio' => 2450.50,
            'existencia' => 5,
            'activo' => 1,
            'categorias' => [$categoria->id],
        ])->assertForbidden();

        $producto = Producto::factory()->for($empleado, 'vendedor')->create();

        $this->actingAs($cliente)->get("/productos/{$producto->id}/editar")->assertForbidden();
    }

    public function test_registrar_una_venta_descuenta_existencia_y_calcula_el_total(): void
    {
        $vendedor = Usuario::factory()->cliente()->create();
        $comprador = Usuario::factory()->cliente()->create();
        $producto = Producto::factory()->for($vendedor, 'vendedor')->create([
            'precio' => 1000,
            'existencia' => 10,
        ]);

        $this->actingAs($comprador)->post('/ventas', [
            'producto_id' => $producto->id,
            'cantidad' => 3,
            'comprobante' => UploadedFile::fake()->create('comprobante.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $venta = Venta::latest('id')->firstOrFail();

        $this->assertSame($comprador->id, $venta->cliente_id);
        $this->assertSame($vendedor->id, $venta->vendedor_id);
        $this->assertSame(7, $producto->fresh()->existencia);
        $this->assertEquals(3000, (float) $venta->total);
    }

    public function test_un_cliente_no_ve_ventas_de_terceros(): void
    {
        $venta = Venta::factory()->create();
        $intruso = Usuario::factory()->cliente()->create();

        $this->actingAs($intruso)->get("/ventas/{$venta->id}")->assertForbidden();
    }

    public function test_el_listado_de_un_cliente_solo_muestra_sus_compras(): void
    {
        $cliente = Usuario::factory()->cliente()->create();
        $otroCliente = Usuario::factory()->cliente()->create();
        $compraPropia = Venta::factory()->for($cliente, 'cliente')->create();
        $compraAjena = Venta::factory()->for($otroCliente, 'cliente')->create();

        $this->actingAs($cliente)
            ->get('/ventas')
            ->assertOk()
            ->assertSee($compraPropia->folio)
            ->assertDontSee($compraAjena->folio);
    }

    public function test_las_validaciones_rechazan_datos_incorrectos(): void
    {
        $admin = Usuario::factory()->administrador()->create();
        $categoria = Categoria::factory()->create();

        $this->actingAs($admin)->post('/productos', [
            'nombre' => 'X',
            'descripcion' => 'Corto',
            'precio' => -10,
            'existencia' => 999999,
            'categorias' => [$categoria->id],
        ])->assertSessionHasErrors(['nombre', 'descripcion', 'precio', 'existencia']);

        $this->actingAs($admin)->post('/usuarios', [
            'nombre' => 'A',
            'apellidos' => 'B',
            'correo' => 'no-es-un-correo',
            'telefono' => '123',
            'clave' => 'corta',
            'clave_confirmation' => 'distinta',
            'rol' => 'cliente',
        ])->assertSessionHasErrors(['nombre', 'apellidos', 'correo', 'telefono', 'clave']);
    }
}
