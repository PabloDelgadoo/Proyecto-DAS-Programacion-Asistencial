<?php

namespace Tests\Feature;

use App\Models\Actividad;
use App\Models\Agenda;
use App\Models\Establecimiento;
use App\Models\TipoActividad;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private Establecimiento $establecimiento;

    private TipoActividad $tipo;

    private Actividad $actividad;

    private Usuario $admin;

    private Usuario $profesional;

    protected function setUp(): void
    {
        parent::setUp();

        $this->establecimiento = Establecimiento::firstOrCreate(['nombre' => 'CESFAM Piloto']);

        $this->tipo = TipoActividad::firstOrCreate(
            ['codigo' => 'consulta_medica'],
            ['nombre' => 'Consulta médica', 'activo' => true]
        );

        $this->actividad = Actividad::firstOrCreate(
            ['codigo' => 'CONS-MED'],
            [
                'tipo_actividad_id' => $this->tipo->id,
                'nombre' => 'Consulta médica',
                'activo' => true,
            ]
        );

        $this->admin = Usuario::create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'rut' => '11111111-1',
            'usuario' => 'admin',
            'email' => 'admin@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Administrador',
            'estado' => true,
            'establecimiento_id' => $this->establecimiento->id,
        ]);

        $this->profesional = Usuario::create([
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'rut' => '22222222-2',
            'usuario' => 'ana',
            'email' => 'ana@test.cl',
            'password' => bcrypt('secret'),
            'rol' => 'Usuario',
            'estado' => true,
            'establecimiento_id' => $this->establecimiento->id,
            'horas_semana' => 44,
        ]);
    }

    private function bloque(array $cambios = []): array
    {
        return array_merge([
            'usuario_id' => $this->profesional->id,
            'actividad_id' => $this->actividad->id,
            'anio' => 2026,
            'mes' => 1,
            'dia_semana' => 4,
            'hora_inicio' => '08:00',
            'hora_fin' => '12:00',
            'cupos' => 6,
        ], $cambios);
    }

    /** Carga del formulario de creación: dias[] seleccionados y horario[dia] por cada uno. */
    private function nuevoBloque(array $cambios = []): array
    {
        $datos = $this->bloque($cambios);
        $dias = $datos['dias'] ?? [$datos['dia_semana']];
        $horario = $datos['horario'] ?? [];
        $base = [
            'actividad_id' => $datos['actividad_id'],
            'hora_inicio' => $datos['hora_inicio'],
            'hora_fin' => $datos['hora_fin'],
            'cupos' => $datos['cupos'],
        ];

        foreach ($dias as $dia) {
            $horario[$dia] = array_merge($base, $horario[$dia] ?? []);
        }

        unset($datos['actividad_id'], $datos['dia_semana'], $datos['hora_inicio'], $datos['hora_fin'], $datos['cupos']);

        $datos['dias'] = $dias;
        $datos['horario'] = $horario;

        return $datos;
    }

    public function test_admin_crea_bloque_y_el_profesional_lo_ve_en_su_agenda(): void
    {
        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque())
            ->assertRedirect();

        $this->assertDatabaseHas('agendas', [
            'usuario_id' => $this->profesional->id,
            'mes' => 1,
            'anio' => 2026,
            'dia_semana' => 4,
            'hora_inicio' => '08:00:00',
            'hora_fin' => '12:00:00',
            'cupos' => 6,
        ]);

        $this->assertDatabaseHas('bitacoras', [
            'modulo' => 'Agendas',
            'accion' => 'Creación',
        ]);

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Agenda de Enero 2026')
            ->assertSee('Jueves')
            ->assertSee('Consulta médica');

        $this->actingAs($this->profesional)
            ->get('/mi-agenda?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Consulta médica')
            ->assertSee('08:00 – 12:00');
    }

    public function test_profesional_no_puede_administrar_agendas(): void
    {
        $this->actingAs($this->profesional)->get('/agendas')->assertForbidden();
        $this->actingAs($this->profesional)->post('/agendas', $this->nuevoBloque())->assertForbidden();
        $this->actingAs($this->profesional)
            ->put("/agendas/profesional/{$this->profesional->id}", ['anio' => 2026, 'mes' => 1, 'bloques' => []])
            ->assertForbidden();
    }

    public function test_no_permite_bloques_superpuestos_del_mismo_profesional(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->nuevoBloque(['hora_inicio' => '11:00', 'hora_fin' => '13:00']))
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('dias');

        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_permite_bloques_contiguos_y_en_otros_dias(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque(['hora_inicio' => '12:00', 'hora_fin' => '14:00']))
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque(['dia_semana' => 5]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 3);
    }

    public function test_rechaza_actividad_inactiva(): void
    {
        $this->actividad->update(['activo' => false]);

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->nuevoBloque())
            ->assertSessionHasErrors('horario.4.actividad_id');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_cada_dia_puede_tener_su_propia_actividad(): void
    {
        $otraActividad = Actividad::create([
            'tipo_actividad_id' => $this->tipo->id,
            'codigo' => 'CONS-OTRA',
            'nombre' => 'Control de crónico',
            'activo' => true,
        ]);

        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque([
                'dias' => [1, 2],
                'horario' => [
                    1 => ['actividad_id' => $this->actividad->id],
                    2 => ['actividad_id' => $otraActividad->id],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('agendas', [
            'dia_semana' => 1,
            'actividad_id' => $this->actividad->id,
        ]);
        $this->assertDatabaseHas('agendas', [
            'dia_semana' => 2,
            'actividad_id' => $otraActividad->id,
        ]);
    }

    public function test_admin_edita_todos_los_dias_de_un_profesional(): void
    {
        $lunes = Agenda::create($this->bloque(['dia_semana' => 1, 'cupos' => 3]));
        $martes = Agenda::create($this->bloque(['dia_semana' => 2, 'hora_inicio' => '13:00', 'hora_fin' => '17:00']));

        $this->actingAs($this->admin)
            ->put("/agendas/profesional/{$this->profesional->id}", [
                'anio' => 2026,
                'mes' => 1,
                'bloques' => [
                    ['id' => $lunes->id, 'dia_semana' => 1, 'actividad_id' => $this->actividad->id, 'hora_inicio' => '09:00', 'hora_fin' => '11:00', 'cupos' => 4],
                    ['id' => null, 'dia_semana' => 3, 'actividad_id' => $this->actividad->id, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'cupos' => 6],
                ],
            ])
            ->assertSessionHasNoErrors();

        // El lunes se actualiza, el miércoles se agrega y el martes se elimina por no venir en el formulario.
        $this->assertDatabaseHas('agendas', [
            'id' => $lunes->id,
            'hora_inicio' => '09:00:00',
            'hora_fin' => '11:00:00',
            'cupos' => 4,
        ]);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 3, 'hora_inicio' => '08:00:00', 'cupos' => 6]);
        $this->assertDatabaseMissing('agendas', ['id' => $martes->id]);
        $this->assertDatabaseCount('agendas', 2);
    }

    public function test_la_edicion_por_profesional_rechaza_solapes_sin_guardar(): void
    {
        $lunes = Agenda::create($this->bloque(['dia_semana' => 1]));
        $martes = Agenda::create($this->bloque(['dia_semana' => 2]));

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->put("/agendas/profesional/{$this->profesional->id}", [
                'anio' => 2026,
                'mes' => 1,
                'bloques' => [
                    ['id' => $lunes->id, 'dia_semana' => 1, 'actividad_id' => $this->actividad->id, 'hora_inicio' => '08:00', 'hora_fin' => '12:00', 'cupos' => 6],
                    ['id' => null, 'dia_semana' => 1, 'actividad_id' => $this->actividad->id, 'hora_inicio' => '11:00', 'hora_fin' => '13:00', 'cupos' => 2],
                ],
            ])
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('bloques.0.hora_fin');

        $this->assertDatabaseHas('agendas', ['id' => $lunes->id, 'hora_inicio' => '08:00']);
        $this->assertDatabaseHas('agendas', ['id' => $martes->id]);
        $this->assertDatabaseCount('agendas', 2);
    }

    public function test_la_edicion_por_profesional_solo_afecta_ese_periodo(): void
    {
        $enero = Agenda::create($this->bloque(['mes' => 1]));
        $febrero = Agenda::create($this->bloque(['mes' => 2]));

        $this->actingAs($this->admin)
            ->put("/agendas/profesional/{$this->profesional->id}", [
                'anio' => 2026,
                'mes' => 1,
                'bloques' => [
                    ['id' => $enero->id, 'dia_semana' => 4, 'actividad_id' => $this->actividad->id, 'hora_inicio' => '09:00', 'hora_fin' => '10:00', 'cupos' => 2],
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('agendas', ['id' => $febrero->id]);
        $this->assertDatabaseCount('agendas', 2);
    }

    public function test_admin_elimina_un_bloque(): void
    {
        $agenda = Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->delete("/agendas/{$agenda->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
    }

    public function test_calcula_horas_y_cupos_del_mes(): void
    {
        // Enero de 2026 tiene 5 jueves: 1, 8, 15, 22 y 29.
        $agenda = new Agenda($this->bloque());
        $agenda->hora_inicio = '08:00:00';
        $agenda->hora_fin = '12:00:00';
        $agenda->cupos = 6;

        $this->assertCount(5, $agenda->ocurrenciasEnMes());
        $this->assertSame(4.0, $agenda->duracionHoras());
        $this->assertSame(20.0, $agenda->horasDelMes());
    }

    public function test_crea_un_bloque_por_cada_dia_seleccionado(): void
    {
        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque(['dias' => [1, 3, 5]]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Se crearon 3 bloques de agenda correctamente.');

        $this->assertDatabaseCount('agendas', 3);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 1, 'hora_inicio' => '08:00:00']);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 3]);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 5]);
    }

    public function test_dias_repetidos_se_crean_una_sola_vez(): void
    {
        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque(['dias' => [4, 4, 4]]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_cada_dia_puede_tener_su_propio_horario_y_cupos(): void
    {
        $this->actingAs($this->admin)
            ->post('/agendas', $this->nuevoBloque([
                'dias' => [1, 2],
                'horario' => [
                    1 => ['hora_inicio' => '08:00', 'hora_fin' => '10:00', 'cupos' => 3],
                    2 => ['hora_inicio' => '13:00', 'hora_fin' => '17:00', 'cupos' => 5],
                ],
            ]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('agendas', [
            'dia_semana' => 1,
            'hora_inicio' => '08:00:00',
            'hora_fin' => '10:00:00',
            'cupos' => 3,
        ]);
        $this->assertDatabaseHas('agendas', [
            'dia_semana' => 2,
            'hora_inicio' => '13:00:00',
            'hora_fin' => '17:00:00',
            'cupos' => 5,
        ]);
    }

    public function test_rechaza_horas_invalidas_de_un_dia(): void
    {
        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->nuevoBloque([
                'dias' => [1, 2],
                'horario' => [
                    1 => ['hora_inicio' => '08:00', 'hora_fin' => '10:00', 'cupos' => 3],
                    2 => ['hora_inicio' => '15:00', 'hora_fin' => '14:00', 'cupos' => 2],
                ],
            ]))
            ->assertSessionHasErrors('horario.2.hora_fin');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_si_un_dia_se_superpone_no_se_crea_ningun_bloque(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->nuevoBloque(['dias' => [4, 5]]))
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('dias');

        // Solo queda el bloque que ya existía.
        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_exige_al_menos_un_dia_al_crear(): void
    {
        $this->actingAs($this->admin)
            ->from('/agendas')
            ->post('/agendas', $this->nuevoBloque(['dias' => []]))
            ->assertSessionHasErrors('dias');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_admin_exporta_la_agenda_del_periodo_en_csv(): void
    {
        Agenda::create($this->bloque());
        Agenda::create($this->bloque(['mes' => 2]));

        $respuesta = $this->actingAs($this->admin)
            ->get('/agendas/exportar?anio=2026&mes=1')
            ->assertOk();

        $this->assertStringContainsString('agendas-2026-01.csv', (string) $respuesta->headers->get('content-disposition'));

        $csv = $respuesta->streamedContent();

        $this->assertStringContainsString('rut;profesional;actividad', $csv);
        $this->assertStringContainsString('22222222-2', $csv);
        $this->assertStringContainsString('Jueves;08:00;12:00', $csv);
        // El bloque de febrero no debe aparecer en la exportación de enero.
        $this->assertSame(2, substr_count($csv, 'Consulta médica'));

        $this->assertDatabaseHas('bitacoras', [
            'modulo' => 'Agendas',
            'accion' => 'Exportación',
        ]);
    }

    public function test_plantilla_de_importacion_solo_trae_encabezados(): void
    {
        $respuesta = $this->actingAs($this->admin)->get('/agendas/plantilla')->assertOk();

        $csv = trim($respuesta->streamedContent(), "\xEF\xBB\xBF\r\n");

        $this->assertSame('rut;profesional;actividad;tipo_actividad;dia_semana;hora_inicio;hora_fin;cupos;mes;anio;fecha', $csv);
    }

    public function test_importa_csv_y_omite_los_bloques_existentes(): void
    {
        Agenda::create($this->bloque(['hora_inicio' => '08:00:00', 'hora_fin' => '12:00:00']));

        $csv = implode("\n", [
            'rut;actividad;dia_semana;hora_inicio;hora_fin;cupos;mes;anio',
            '22222222-2;Consulta médica;Jueves;08:00;12:00;6;1;2026',
            '22222222-2;Consulta médica;Lunes;09:00;10:00;4;1;2026',
        ]);

        $this->actingAs($this->admin)
            ->post('/agendas/importar', [
                'archivo' => UploadedFile::fake()->createWithContent('agendas.csv', $csv),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Importación completada: 1 creado(s), 1 omitido(s).');

        $this->assertDatabaseCount('agendas', 2);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 1, 'hora_inicio' => '09:00:00']);

        $this->assertDatabaseHas('bitacoras', [
            'modulo' => 'Agendas',
            'accion' => 'Importación',
        ]);
    }

    public function test_importacion_informa_las_filas_invalidas(): void
    {
        $csv = implode("\n", [
            'rut;actividad;dia_semana;hora_inicio;hora_fin;mes;anio',
            '99999999-9;Consulta médica;Lunes;09:00;10:00;1;2026',
            '22222222-2;Consulta médica;Lunes;10:00;09:00;1;2026',
        ]);

        $this->actingAs($this->admin)
            ->post('/agendas/importar', [
                'archivo' => UploadedFile::fake()->createWithContent('agendas.csv', $csv),
            ])
            ->assertSessionHas('import_total', 2);

        $errores = session('import_errores');

        $this->assertStringContainsString('Línea 2', $errores[0]);
        $this->assertStringContainsString('Línea 3', $errores[1]);
        $this->assertDatabaseCount('agendas', 0);
    }

    /** Envía el formulario del calendario con un horario por fecha. */
    private function crearPorFechas(array $fechas, array $horarios, array $cambios = [])
    {
        $horario = [];

        foreach ($fechas as $fecha) {
            $horario[$fecha] = array_merge(
                ['hora_inicio' => '08:00', 'hora_fin' => '12:00', 'cupos' => 4],
                $horarios[$fecha] ?? []
            );
        }

        return $this->actingAs($this->admin)->post('/agendas', array_merge([
            'formulario' => 'agenda_nueva',
            'usuario_id' => $this->profesional->id,
            'actividad_id' => $this->actividad->id,
            'anio' => 2026,
            'mes' => 1,
            'fechas' => $fechas,
            'horario' => $horario,
        ], $cambios));
    }

    public function test_crea_bloques_en_las_fechas_marcadas_del_calendario(): void
    {
        $fechas = ['2026-01-08', '2026-01-15', '2026-01-22'];

        $this->crearPorFechas($fechas, [])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Se crearon 3 bloques de agenda correctamente.');

        $this->assertDatabaseCount('agendas', 3);

        $guardadas = Agenda::orderBy('fecha')->pluck('fecha')
            ->map(fn ($fecha) => $fecha->format('Y-m-d'))
            ->all();

        $this->assertSame($fechas, $guardadas);

        // Enero de 2026: el 8, 15 y 22 son jueves.
        $this->assertDatabaseHas('agendas', ['dia_semana' => 4, 'cupos' => 4]);

        $respuesta = $this->actingAs($this->admin)
            ->get('/agendas/exportar?anio=2026&mes=1')
            ->assertOk();

        $this->assertStringContainsString('2026-01-08', $respuesta->streamedContent());
    }

    public function test_el_formulario_de_nueva_agenda_muestra_el_calendario(): void
    {
        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Calendario de')
            ->assertSee('data-calendario-dias', false)
            ->assertSee('id="actividadNueva"', false)
            // Los días marcados comparten un único horario y se ven como chips.
            ->assertSee('data-dias-seleccionados', false)
            ->assertSee('data-horario-comun', false)
            ->assertSee('data-horarios-ocultos', false)
            ->assertSee('Días marcados');
    }

    public function test_los_dias_marcados_comparten_un_solo_horario(): void
    {
        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Un solo horario para todos los días marcados', false)
            ->assertSee('renderDias', false)
            // Los campos por fecha se generan al agregar una actividad o al guardar.
            ->assertSee('generarOcultos', false)
            // Un único juego de campos: inicio, término y cupos.
            ->assertSee('data-campo="hora_inicio"', false)
            ->assertSee('data-campo="hora_fin"', false)
            ->assertSee('data-campo="cupos"', false);
    }

    public function test_las_horas_por_semana_promedian_las_fechas_del_mes(): void
    {
        // Dos jueves distintos de 08:00 a 12:00 (4 h cada uno).
        $this->crearPorFechas(['2026-01-08', '2026-01-15'], [])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            // La carga semanal es 4 h; antes se sumaban las dos fechas y mostraba 8 h.
            ->assertSee('4,0 h por semana', false)
            ->assertSee('8,0 h', false);
    }

    public function test_un_bloque_semanal_aporta_su_carga_a_cada_semana(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('4,0 h por semana', false)
            // Enero de 2026 tiene 5 jueves.
            ->assertSee('20,0 h', false);
    }

    public function test_el_profesional_ve_la_fecha_puntual_en_su_agenda(): void
    {
        $this->crearPorFechas(['2026-01-08'], [])->assertSessionHasNoErrors();

        $this->actingAs($this->profesional)
            ->get('/mi-agenda?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('Jueves 8');
    }

    public function test_cada_fecha_tiene_su_propio_horario_y_cupos(): void
    {
        $this->crearPorFechas(
            ['2026-01-08', '2026-01-09'],
            [
                '2026-01-08' => ['hora_inicio' => '08:00', 'hora_fin' => '10:00', 'cupos' => 3],
                '2026-01-09' => ['hora_inicio' => '14:00', 'hora_fin' => '18:00', 'cupos' => 7],
            ]
        )->assertSessionHasNoErrors();

        $this->assertDatabaseHas('agendas', [
            'hora_inicio' => '08:00:00',
            'hora_fin' => '10:00:00',
            'cupos' => 3,
        ]);
        $this->assertDatabaseHas('agendas', [
            'hora_inicio' => '14:00:00',
            'hora_fin' => '18:00:00',
            'cupos' => 7,
        ]);
    }

    public function test_dos_fechas_del_mismo_dia_de_semana_pueden_crearse_a_la_misma_hora(): void
    {
        $this->crearPorFechas(['2026-01-08', '2026-01-15'], [])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 2);
        $this->assertDatabaseHas('agendas', ['dia_semana' => 4, 'hora_inicio' => '08:00:00']);
    }

    public function test_rechaza_fechas_de_otro_mes(): void
    {
        $this->from('/agendas')
            ->crearPorFechas(['2026-02-05'], [])
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('fechas');

        $this->assertDatabaseCount('agendas', 0);
    }

    public function test_una_fecha_no_puede_superponerse_con_un_bloque_semanal(): void
    {
        // Bloque semanal de los jueves de 08:00 a 12:00.
        Agenda::create($this->bloque());

        $this->from('/agendas')
            ->crearPorFechas(
                ['2026-01-15'],
                ['2026-01-15' => ['hora_inicio' => '10:00', 'hora_fin' => '11:00']]
            )
            ->assertRedirect('/agendas')
            ->assertSessionHasErrors('fechas');

        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_la_edicion_conserva_la_fecha_del_bloque(): void
    {
        $this->crearPorFechas(['2026-01-08'], [])->assertSessionHasNoErrors();

        $agenda = Agenda::firstOrFail();

        $this->actingAs($this->admin)
            ->put("/agendas/profesional/{$this->profesional->id}", [
                'anio' => 2026,
                'mes' => 1,
                'bloques' => [[
                    'id' => $agenda->id,
                    'fecha' => '2026-01-08',
                    'dia_semana' => 4,
                    'actividad_id' => $this->actividad->id,
                    'hora_inicio' => '09:00',
                    'hora_fin' => '10:00',
                    'cupos' => 2,
                ]],
            ])
            ->assertSessionHasNoErrors();

        $agenda->refresh();

        $this->assertSame('2026-01-08', $agenda->fecha->format('Y-m-d'));
        $this->assertSame(4, $agenda->dia_semana);
        $this->assertSame('09:00:00', $agenda->hora_inicio);
        $this->assertDatabaseCount('agendas', 1);
    }

    public function test_el_asistente_acumula_actividades_con_seguir_sin_guardar(): void
    {
        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('data-grupos-seccion', false)
            ->assertSee('data-grupos-lista', false)
            ->assertSee('data-grupos-contador', false)
            ->assertSee('data-seguir-agregar', false)
            ->assertSee('seguirAgregando', false)
            ->assertSee('generarOcultos', false)
            ->assertSee('var grupos = [];', false)
            ->assertSee('fechasEnGrupos', false)
            // Sin el flujo anterior de guardar y continuar.
            ->assertDontSee('name="continuar"', false)
            ->assertDontSee('agenda_continuar', false);
    }

    public function test_el_asistente_tiene_botones_seguir_y_guardar(): void
    {
        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('data-botones-guardar', false)
            ->assertSee('</i> Seguir', false)
            ->assertSee('</i> Guardar', false)
            ->assertDontSee('Guardar y seguir', false)
            ->assertDontSee('Guardar y cerrar', false);
    }

    public function test_guardar_no_deja_estado_de_continuacion(): void
    {
        $this->crearPorFechas(['2026-01-08'], [])->assertSessionHasNoErrors();

        $this->assertNull(session('agenda_continuar'));

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertDontSee('Días ya agendados', false)
            ->assertDontSee('data-aviso-guardado', false)
            ->assertDontSee('data-acumulados', false);
    }

    public function test_un_envio_guarda_fechas_con_actividades_distintas(): void
    {
        $otra = Actividad::create([
            'codigo' => 'TALLER',
            'tipo_actividad_id' => $this->tipo->id,
            'nombre' => 'Taller grupal',
            'activo' => true,
        ]);

        $this->crearPorFechas(
            ['2026-01-08', '2026-01-09'],
            [
                '2026-01-08' => ['actividad_id' => $this->actividad->id, 'hora_inicio' => '08:00', 'hora_fin' => '10:00'],
                '2026-01-09' => ['actividad_id' => $otra->id, 'hora_inicio' => '11:00', 'hora_fin' => '13:00'],
            ]
        )->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 2);
        $this->assertDatabaseHas('agendas', [
            'fecha' => '2026-01-08 00:00:00',
            'actividad_id' => $this->actividad->id,
        ]);
        $this->assertDatabaseHas('agendas', [
            'fecha' => '2026-01-09 00:00:00',
            'actividad_id' => $otra->id,
        ]);
    }

    public function test_profesional_no_puede_exportar_ni_importar_agendas(): void
    {
        $this->actingAs($this->profesional)->get('/agendas/exportar')->assertForbidden();
        $this->actingAs($this->profesional)->get('/agendas/plantilla')->assertForbidden();
        $this->actingAs($this->profesional)->post('/agendas/importar')->assertForbidden();
    }

    public function test_el_asistente_avisa_si_el_profesional_ya_tiene_bloques_en_el_mes(): void
    {
        Agenda::create($this->bloque());

        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            // El aviso existe en los dos pasos y se calcula con los bloques por período.
            ->assertSee('data-agenda-existente', false)
            ->assertSee('data-agenda-existente-texto', false)
            ->assertSee('actualizarAvisoExistente', false)
            ->assertSee('var conteosAgenda', false)
            ->assertSee('"' . $this->profesional->id . '-2026-1":1', false);
    }

    public function test_el_asistente_no_avisa_si_el_profesional_no_tiene_bloques_en_el_mes(): void
    {
        $this->actingAs($this->admin)
            ->get('/agendas?anio=2026&mes=1')
            ->assertOk()
            ->assertSee('var conteosAgenda = [];', false)
            ->assertDontSee('"' . $this->profesional->id . '-2026-1"', false);
    }

    public function test_permite_crear_otra_agenda_en_el_mes_siguiente_aunque_ya_tenga_bloques(): void
    {
        Agenda::create($this->bloque());

        $this->crearPorFechas(['2026-02-05'], [], ['mes' => 2])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('agendas', 2);
        $this->assertDatabaseHas('agendas', [
            'usuario_id' => $this->profesional->id,
            'anio' => 2026,
            'mes' => 2,
            'fecha' => '2026-02-05 00:00:00',
        ]);
    }
}
