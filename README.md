# SGEI – Sistema de Gestión Educativa Integral

Sistema web para la gestión diaria de una escuela secundaria: alumnos, asistencia, notas, trámites, horarios y comunicación con las familias, con un panel distinto para cada rol.

| Ingreso | Control de alumnos | Certificados y constancias |
|---|---|---|
| ![Pantalla de ingreso](docs/capturas/login.png) | ![Control de alumnos](docs/capturas/alumnos.png) | ![Certificados y constancias](docs/capturas/constancias.png) |

> Todos los nombres, documentos, teléfonos y correos que aparecen en el sistema son ficticios.

## Qué puede hacer cada rol

| Rol | Pantallas principales |
|---|---|
| **Administrativo** | Control y alta de alumnos (matrícula), asignación de horarios, certificados y constancias, legajos, asistencia de alumnos y de docentes. |
| **Padre / Madre / Tutor** | Faltas, asistencias y notas de sus hijos, autorización de salidas educativas, aviso de retiro anticipado, avisos de la escuela, mensajes con docentes y confirmación de reuniones. |
| **Directivo** | Panel institucional, integrantes, matrícula y carreras, situación de las aulas, asistencias, desempeño docente, reportes, reuniones con familias y agenda de actividades. |
| **Docente** | Carga de notas, toma de asistencia, planificación de clases, horario propio y comunicación con padres. |
| **Preceptor** | Asistencia de sus divisiones, cobertura de docentes, control de salidas, registro de retiros, cumpleaños, materiales entregados y control de documentación. |
| **Estudiante** | Perfil académico, horarios y avisos, calendario de TP y exámenes, inscripción a mesas de final, sugerencias y reclamos. |
| **Secretario** | Panel del día con trámites pendientes, avisos y turnos. |

El menú de cada rol se arma con un solo archivo, [`config/routes.php`](config/routes.php). Para agregar o renombrar una pantalla, se edita ese archivo y se crea la vista en la ruta indicada.

## Tecnologías

- **PHP 8** sin framework, con PDO para MySQL/MariaDB
- **Bootstrap 5.3** y **Bootstrap Icons** (desde CDN)
- HTML, CSS y JavaScript sin dependencias extra
- Pensado para correr en **XAMPP** o en un hosting compartido con cPanel

## Estado del proyecto

Las pantallas están terminadas y funcionan con **datos de ejemplo**. La conexión real a la base (consultas, permisos por rol y esquema de tablas) no forma parte de este repositorio. Por eso el login trae un **modo prueba** para entrar a cualquier panel sin contraseña.

## Instalación en XAMPP

1. Instalá [XAMPP](https://www.apachefriends.org/) con PHP 8 o superior.
2. Copiá la carpeta del proyecto dentro de `C:\xampp\htdocs\` (por ejemplo `C:\xampp\htdocs\sgei`), o cloná el repositorio ahí:
   ```bash
   cd C:\xampp\htdocs
   git clone <url-del-repositorio> sgei
   ```
3. Abrí el **XAMPP Control Panel** y prendé **Apache**.
4. Entrá a <http://localhost/sgei/>.
5. En el recuadro **Modo prueba** del login, elegí un rol y apretá **Entrar**.

### Conectar una base de datos (opcional)

1. Prendé **MySQL** en XAMPP y creá una base desde phpMyAdmin.
2. Copiá `config/database.example.php` como `config/database.php` y completá los datos. Ese archivo está en `.gitignore`, así que tus claves no se suben.
3. El login valida contra una tabla `usuarios` con los campos `username`, `password_hash` (generado con `password_hash()`), `activo`, `rol_id`, `persona_id` y `tipo_persona`.

Antes de usarlo en una escuela de verdad, poné `MODO_PRUEBA` en `false` en [`views/auth/login.php`](views/auth/login.php).

## Estructura

```
config/     constantes, rutas y menú por rol, plantilla de conexión
core/       conexión (DB), login (Auth), permisos y funciones comunes
views/      una carpeta por módulo; layouts/ tiene header, menú y footer
assets/     estilos y JavaScript propios
docs/       capturas de pantalla
api/, controllers/, models/, uploads/   reservadas para la etapa con base de datos
```

## Créditos

Trabajo grupal de Algoritmos. Coordiné 2 de las áreas (administrativo y padre).

## Licencia

Distribuido bajo licencia MIT. Ver [LICENSE](LICENSE).
