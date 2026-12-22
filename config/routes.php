<?php
/**
 * =====================================================================
 * SGEI – config/routes.php
 * ---------------------------------------------------------------------
 * LISTA ÚNICA DE PANTALLAS DEL SISTEMA, por rol.
 * De acá salen tres cosas, así nunca quedan desparejas:
 *   1. El menú lateral (views/layouts/sidebar.php).
 *   2. Los accesos del panel de inicio de cada rol.
 *   3. El cartel "en construcción" de las pantallas que faltan.
 *
 * Cada pantalla:
 *   texto       → lo que se lee en el menú
 *   icono       → Bootstrap Icons (https://icons.getbootstrap.com)
 *   url         → archivo desde la raíz del proyecto
 *   permiso     → código de la tabla `permisos` (null = no existe en la base todavía)
 *   responsable → quién la hace (se muestra en el cartel de "en construcción")
 *
 * PARA AGREGAR O RENOMBRAR UNA PANTALLA: se cambia SOLO acá y se crea
 * el archivo en esa ruta. El resto del sistema se actualiza solo.
 * =====================================================================
 */

return [

    /* ===== ADMINISTRATIVO ===== */
    'administrativo' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/administrativo.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área administrativo'],
        ]],
        ['titulo' => 'Alumnos', 'items' => [
            ['texto' => 'Control de alumnos',         'icono' => 'bi-people',      'url' => 'views/alumnos/listado.php', 'permiso' => 'alumnos.ver',   'responsable' => 'Área administrativo'],
            ['texto' => 'Alta de alumno (matrícula)', 'icono' => 'bi-person-plus', 'url' => 'views/alumnos/alta.php',    'permiso' => 'alumnos.crear', 'responsable' => 'Área administrativo'],
        ]],
        ['titulo' => 'Gestión escolar', 'items' => [
            // ⚠ El rol todavía no tiene horarios.gestionar en la base (pendiente del profesor).
            ['texto' => 'Asignación de horarios',     'icono' => 'bi-calendar-week',     'url' => 'views/horarios/asignar.php', 'permiso' => 'horarios.gestionar', 'responsable' => 'Área administrativo'],
            ['texto' => 'Certificados y constancias', 'icono' => 'bi-file-earmark-text', 'url' => 'views/tramites/listado.php', 'permiso' => 'tramites.gestionar', 'responsable' => 'Área administrativo'],
            ['texto' => 'Legajos',                    'icono' => 'bi-folder2-open',      'url' => 'views/legajos/listado.php',  'permiso' => 'legajos.ver',        'responsable' => 'Área administrativo'],
        ]],
        ['titulo' => 'Asistencia', 'items' => [
            ['texto' => 'Asistencia de alumnos',  'icono' => 'bi-clipboard-check', 'url' => 'views/asistencia/alumnos.php',  'permiso' => 'asistencia.ver', 'responsable' => 'Área administrativo'],
            ['texto' => 'Asistencia de docentes', 'icono' => 'bi-person-badge',    'url' => 'views/asistencia/docentes.php', 'permiso' => 'asistencia.ver', 'responsable' => 'Área administrativo'],
        ]],
    ],

    /* ===== PADRE / MADRE / TUTOR ===== */
    'padre' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/padre.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área padre'],
        ]],
        ['titulo' => 'Mis hijos', 'items' => [
            ['texto' => 'Faltas y asistencias', 'icono' => 'bi-calendar-check', 'url' => 'views/asistencia/hijo.php',   'permiso' => 'asistencia.ver',    'responsable' => 'Área padre'],
            ['texto' => 'Notas',                'icono' => 'bi-journal-text',   'url' => 'views/notas/hijo.php',        'permiso' => 'notas.ver',         'responsable' => 'Área padre'],
            ['texto' => 'Salidas educativas',   'icono' => 'bi-bus-front',      'url' => 'views/salidas/autorizar.php', 'permiso' => 'salidas.gestionar', 'responsable' => 'Área padre'],
            // ⚠ En la base no existe un permiso de retiros para el padre (pendiente del profesor).
            ['texto' => 'Avisar retiro',        'icono' => 'bi-door-open',      'url' => 'views/retiros/avisar.php',    'permiso' => null,                'responsable' => 'Área padre'],
        ]],
        ['titulo' => 'Comunicación', 'items' => [
            ['texto' => 'Avisos de la escuela',  'icono' => 'bi-megaphone',      'url' => 'views/comunicaciones/avisos.php',   'permiso' => null,                    'responsable' => 'Sin asignar'],
            ['texto' => 'Mensajes con docentes', 'icono' => 'bi-chat-dots',      'url' => 'views/comunicaciones/mensajes.php', 'permiso' => 'comunicaciones.enviar', 'responsable' => 'Sin asignar'],
            ['texto' => 'Reuniones',             'icono' => 'bi-calendar-event', 'url' => 'views/reuniones/confirmar.php',     'permiso' => null,                    'responsable' => 'Área padre'],
        ]],
    ],

    /* ===== DIRECTIVO – en la base tiene TODOS los permisos ===== */
    'directivo' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Panel institucional', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/directivo.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área directivo'],
        ]],
        ['titulo' => 'Institución', 'items' => [
            ['texto' => 'Integrantes',            'icono' => 'bi-people',        'url' => 'views/integrantes/listado.php', 'permiso' => null,                  'responsable' => 'Área directivo'],
            ['texto' => 'Matrícula y carreras',   'icono' => 'bi-person-plus',   'url' => 'views/matricula/gestion.php',   'permiso' => 'matricula.gestionar', 'responsable' => 'Área directivo'],
            ['texto' => 'Situación de las aulas', 'icono' => 'bi-door-closed',   'url' => 'views/aulas/situacion.php',     'permiso' => null,                  'responsable' => 'Área directivo'],
            ['texto' => 'Asistencias',            'icono' => 'bi-clipboard-check','url' => 'views/asistencia/general.php', 'permiso' => 'asistencia.ver',      'responsable' => 'Área directivo'],
        ]],
        ['titulo' => 'Seguimiento', 'items' => [
            ['texto' => 'Desempeño docente',     'icono' => 'bi-graph-up',       'url' => 'views/desempeno/docentes.php',    'permiso' => 'desempeno.gestionar', 'responsable' => 'Área directivo'],
            ['texto' => 'Reportes',              'icono' => 'bi-bar-chart',      'url' => 'views/reportes/institucional.php', 'permiso' => 'reportes.ver',       'responsable' => 'Área directivo'],
            ['texto' => 'Reuniones con familias','icono' => 'bi-calendar-event', 'url' => 'views/reuniones/gestion.php',     'permiso' => 'reuniones.gestionar', 'responsable' => 'Área directivo'],
            ['texto' => 'Agenda de actividades', 'icono' => 'bi-calendar3',      'url' => 'views/agenda/actividades.php',    'permiso' => null,                  'responsable' => 'Área directivo'],
        ]],
    ],

    /* ===== ESTUDIANTE ===== */
    'estudiante' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/estudiante.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área estudiante'],
        ]],
        ['titulo' => 'Mi cursada', 'items' => [
            ['texto' => 'Perfil académico',      'icono' => 'bi-mortarboard',  'url' => 'views/academico/perfil.php',        'permiso' => 'notas.ver',             'responsable' => 'Área estudiante'],
            ['texto' => 'Horarios y avisos',     'icono' => 'bi-clock',        'url' => 'views/horarios/estudiante.php',     'permiso' => 'horarios.ver',          'responsable' => 'Área estudiante'],
            ['texto' => 'TP y exámenes',         'icono' => 'bi-calendar-check','url' => 'views/evaluaciones/calendario.php', 'permiso' => 'notas.ver',             'responsable' => 'Área estudiante'],
            ['texto' => 'Mesas de final',        'icono' => 'bi-pencil-square','url' => 'views/mesas/inscripcion.php',       'permiso' => null,                    'responsable' => 'Área estudiante'],
            ['texto' => 'Sugerencias y reclamos','icono' => 'bi-chat-left-text','url' => 'views/sugerencias/enviar.php',     'permiso' => 'sugerencias.gestionar', 'responsable' => 'Área estudiante'],
        ]],
    ],

    /* ===== DOCENTE ===== */
    'docente' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/docente.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área docente'],
        ]],
        ['titulo' => 'Mis cursos', 'items' => [
            ['texto' => 'Cargar notas',           'icono' => 'bi-journal-plus',   'url' => 'views/notas/cargar.php',          'permiso' => 'notas.cargar',          'responsable' => 'Área docente'],
            ['texto' => 'Pasar asistencia',       'icono' => 'bi-clipboard-check','url' => 'views/asistencia/pasar.php',      'permiso' => 'asistencia.cargar',     'responsable' => 'Área docente'],
            ['texto' => 'Planificación de clases','icono' => 'bi-calendar-week',  'url' => 'views/planificacion/clases.php',  'permiso' => null,                    'responsable' => 'Área docente'],
            ['texto' => 'Mi horario',             'icono' => 'bi-clock',          'url' => 'views/horarios/docente.php',      'permiso' => 'horarios.ver',          'responsable' => 'Área docente'],
            ['texto' => 'Comunicación con padres','icono' => 'bi-chat-dots',      'url' => 'views/comunicaciones/padres.php', 'permiso' => 'comunicaciones.enviar', 'responsable' => 'Área docente'],
        ]],
    ],

    /* ===== PRECEPTOR ===== */
    'preceptor' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/preceptor.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Área preceptor'],
        ]],
        ['titulo' => 'Mis divisiones', 'items' => [
            ['texto' => 'Asistencia',              'icono' => 'bi-clipboard-check', 'url' => 'views/asistencia/preceptor.php', 'permiso' => 'asistencia.cargar', 'responsable' => 'Área preceptor'],
            ['texto' => 'Cobertura de docentes',   'icono' => 'bi-person-badge',    'url' => 'views/docentes/cobertura.php',   'permiso' => 'asistencia.ver',    'responsable' => 'Área preceptor'],
            ['texto' => 'Control de salidas',      'icono' => 'bi-bus-front',       'url' => 'views/salidas/control.php',      'permiso' => 'salidas.gestionar', 'responsable' => 'Área preceptor'],
            ['texto' => 'Registrar retiro',        'icono' => 'bi-door-open',       'url' => 'views/retiros/registrar.php',    'permiso' => null,                'responsable' => 'Área preceptor'],
            ['texto' => 'Cumpleaños',              'icono' => 'bi-balloon',         'url' => 'views/cumpleanios/listado.php',  'permiso' => 'dashboard.ver',     'responsable' => 'Área preceptor'],
            ['texto' => 'Materiales entregados',   'icono' => 'bi-box-seam',        'url' => 'views/materiales/entregas.php',  'permiso' => null,                'responsable' => 'Área preceptor'],
            ['texto' => 'Documentación al día',    'icono' => 'bi-folder-check',    'url' => 'views/legajos/control.php',      'permiso' => 'legajos.ver',       'responsable' => 'Área preceptor'],
        ]],
    ],

    /* ===== SECRETARÍA ===== */
    'secretario' => [
        ['titulo' => null, 'items' => [
            ['texto' => 'Inicio', 'icono' => 'bi-house-door', 'url' => 'views/dashboard/secretario.php', 'permiso' => 'dashboard.ver', 'responsable' => 'Sin asignar'],
        ]],
    ],
];
