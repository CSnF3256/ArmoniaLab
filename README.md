# ArmoníaLab — Plataforma de Teoría Musical y Core Armónico MVC

![Estado del proyecto](https://img.shields.io/badge/estado-avance%20audio%20y%20seguridad-6d3fc0?style=for-the-badge)
![Laravel](https://img.shields.io/badge/Laravel-12-ff2d20?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4?style=for-the-badge&logo=php)
![Pruebas](https://img.shields.io/badge/pruebas-97%20aprobadas-1b8a5a?style=for-the-badge)
![Despliegue](https://img.shields.io/badge/despliegue-docker%20%7C%20render-0284c7?style=for-the-badge&logo=docker)

ArmoníaLab es una plataforma web educativa orientada al aprendizaje práctico de la teoría musical, desarrollada con **PHP 8.2+ y Laravel 12** mediante el patrón arquitectónico **Modelo-Vista-Controlador (MVC)**.

El proyecto incorpora un **Core Musical de cálculo y visualización de acordes**, validaciones en Back-End, dropdowns dependientes, ejercicios con autocorrección y recomendaciones, un afinador monofónico mediante Web Audio API y despliegue con Docker, Render y PostgreSQL Neon.

---

## 👥 Integrantes del Proyecto

- **Camila Silva** — Facultad de Ingeniería y Ciencias Aplicadas (UDLA)
- **Joel Chico** — Facultad de Ingeniería y Ciencias Aplicadas (UDLA)

**Asignatura:** ITIZ-2201 - Ingeniería Web (202710)
**Institución:** Universidad de Las Américas (UDLA)

---

## 📑 Tabla de Contenidos

1. Novedades de este Avance
2. Avance: Audio y Seguridad (Reconocimiento en Tiempo Real)
3. El Core MVC: Generador y Visualizador de Acordes
4. Validación en Back-End de Datos Sensibles
5. Dropdowns Dependientes en Cascada (Cascading Selects)
6. Ejercicios con Autocorrección y Recomendaciones Adaptativas
7. Arquitectura MVC y Componentes
8. Usuarios de Demostración
9. Instalación y Ejecución Local
10. Batería de Pruebas Automáticas
11. Guía de Despliegue en un Servidor (Fuera de Localhost)
12. Control de Versiones en Git

---

## 🚀 Novedades de este Avance

En cumplimiento de las directrices académicas y la integración de las últimas funcionalidades, este incremento incorpora:

1. **Afinador Monofónico en Tiempo Real:** La Web Audio API captura el micrófono con `getUserMedia`, mide la intensidad mediante **RMS** y estima la frecuencia fundamental por autocorrelación para reconocer una nota individual con octava, por ejemplo `La4`.
2. **Validación en Back-End de Datos Sensibles:** Las reglas `ValidEcuadorianCedula` y `ValidIntervalStructure` protegen la identidad y la integridad armónica. Los ejercicios de afinación también exigen en el servidor una sola nota objetivo válida entre las octavas 2 y 6.
3. **Dropdowns Dependientes / en Cascada:** Formularios geográficos (País -> Provincia -> Ciudad) y académicos (Curso -> Lección) sin entradas de texto manuales para claves foráneas.
4. **Seguridad y Privacidad Avanzada:** Autenticación protegida con control de tasa (rate limiting) contra fuerza bruta, autorización estricta por roles (*admin*, *docente*, *estudiante*), enmascaramiento de datos sensibles en serialización y procesamiento de audio 100% local (sin almacenamiento ni transmisión de grabaciones de voz).
5. **Despliegue en la Nube:** Operatividad en producción mediante contenedores Docker sobre **PostgreSQL Neon** y **Render** bajo protocolo HTTPS (requisito indispensable para APIs de captura de micrófono).

---

## 🎙️ Avance: Audio y Seguridad (Reconocimiento en Tiempo Real)

El módulo de audio implementa un afinador de notas individuales para la práctica instrumental o vocal:

- **Captura y nivel de señal:** el navegador solicita permiso con `getUserMedia`; RMS permite descartar silencio o señales demasiado débiles.
- **Detección monofónica:** la autocorrelación estima la frecuencia fundamental de una señal estable y la convierte en una nota MIDI con nombre y octava.
- **Afinación:** la frecuencia detectada se compara con `audio_nota_objetivo` y se presenta su desviación en cents, indicando si está grave o aguda.
- **Confirmación estable:** la aplicación exige varias lecturas consecutivas de la nota correcta antes de confirmar el acierto y evita aceptar ruidos breves.
- **Compatibilidad:** los ejercicios antiguos que almacenaban `audio_notas_objetivo` siguen funcionando mediante `Ejercicio::audioTargetNote()`.
- **Procesamiento Local y Privacidad:** Todo el análisis de frecuencias y volúmenes ocurre de manera local en la memoria del navegador del cliente. **El audio nunca se graba, no se transmite ni se almacena en el servidor.** Además, el micrófono se libera automáticamente al detener la sesión o abandonar la página.
- **Seguridad en Autenticación y Back-End:**
  - Control riguroso de intentos de inicio de sesión para mitigar ataques de fuerza bruta.
  - Autorización basada en roles (*admin*, *docente*, *estudiante*) validada en middleware antes de procesar controladores.
  - Validación Back-End que exige una nota objetivo con nombre y octava válidos.
  - Ocultamiento automático de cédulas y credenciales durante la serialización JSON de modelos.

---

## 🎹 El Core MVC: Generador y Visualizador de Acordes

El núcleo funcional del proyecto permite al estudiante seleccionar una nota fundamental y un tipo de acorde, procesar los semitonos de intervalo y visualizar el resultado tanto en notación musical como en un teclado virtual interactivo.

### Entradas y Salidas Verificables

- **Entradas:**
  - Nota fundamental: Cualquiera de las 12 clases cromáticas (`Do`, `Do#`, `Re`, `Re#`, `Mi`, `Fa`, `Fa#`, `Sol`, `Sol#`, `La`, `La#`, `Si`).
  - Tipo de acorde: Modelo `TipoAcorde` (`Mayor`, `Menor`, `Séptima dominante`, `Séptima mayor`, `Disminuido`, `Aumentado`, `Sus4`, `Sus2`).
- **Proceso:** Validación en controlador, recuperación de intervalos en semitonos desde la base de datos y cálculo en `AcordeService`.
- **Salidas:**
  - Nombre completo y cifrado anglosajón (ej: `Do Mayor` / `C`, `La menor` / `Am`, `Sol 7` / `G7`).
  - Lista de notas integrantes y función interválica.
  - Teclado virtual interactivo con teclas resaltadas en la escala cromática.
  - Síntesis polifónica con frecuencias audibles reales sintetizadas por el navegador.

---

## 🛡️ Validación en Back-End de Datos Sensibles

1. **Cédula de Identidad Ecuatoriana (`ValidEcuadorianCedula`):** Validación estricta de 10 dígitos basada en el algoritmo oficial de **Módulo 10 del Registro Civil** y rangos de provincias válidos (`01` a `24`, `30`), impidiendo manipulación en el cliente.
2. **Estructura Armónica de Intervalos (`ValidIntervalStructure`):** Verifica que las fórmulas de acordes comiencen en `0`, posean al menos 3 notas, sean estrictamente ascendentes y no superen los 24 semitonos. Adicionalmente, el Back-End valida la nota individual configurada para el afinador.

---

## 🔗 Dropdowns Dependientes en Cascada (Cascading Selects)

- **Geografía:** País -> Provincia -> Ciudad con reglas `Rule::exists` en el servidor para garantizar integridad referencial.
- **Académico:** Curso -> Lección en la creación administrativa de ejercicios, asociando el contenido sin entradas de texto manuales.

---

## 🧠 Ejercicios con Autocorrección y Recomendaciones Adaptativas

- **Autocorrección en Servidor:** `EjercicioController@responder` selecciona la estrategia de evaluación y `ExerciseAttemptService` registra el intento y el progreso dentro de una transacción, evitando datos parciales si ocurre un error.
- **Recomendaciones Adaptativas (`RecomendacionService`):** Agrupa intentos por habilidad, clasifica el dominio del alumno y genera alertas dinámicas de refuerzo ante debilidades detectadas.

---

## 🏗️ Arquitectura MVC y Componentes

- `app/Models/`: modelos Eloquent, relaciones y persistencia en PostgreSQL o SQLite.
- `resources/views/`: vistas Blade para la interfaz del estudiante, docente y administrador.
- `app/Http/Controllers/`: coordinación de solicitudes, modelos, servicios y respuestas.
- `app/Http/Requests/`: autorización y validación de formularios administrativos.
- `app/Http/Middleware/`: protección por autenticación y roles.
- `app/Rules/`: reglas de Back-End para cédula ecuatoriana y fórmulas armónicas.
- `app/Contracts/` y `app/Services/`: abstracciones y lógica reutilizable del core musical, recomendaciones, evaluación y caché.

Además de MVC se aplican los siguientes patrones:

- **Strategy:** cada modalidad de ejercicio utiliza su propia estrategia de evaluación.
- **Fallback:** las recomendaciones personalizadas recurren a ejercicios generales cuando no existen coincidencias.
- **Cache-Aside:** el catálogo de tipos de acordes se conserva temporalmente y se invalida después del CRUD.
- **Dependency Injection:** los controladores dependen de contratos registrados en `AppServiceProvider`.

---

## 🔑 Usuarios de Demostración

Los usuarios de demostración se crean únicamente en los entornos local y de
pruebas mediante `php artisan db:seed`. Sus credenciales no se publican en este
README y deben compartirse por un canal privado entre los integrantes.

En producción, `docker/start.sh` ejecuta las migraciones pero omite los seeders
de demostración. Las cuentas y contraseñas del servidor se administran desde el
panel protegido y las variables sensibles se configuran en Render.

---

## 💻 Instalación y Ejecución Local

### Requisitos
- PHP 8.2+ con extensiones requeridas (`pdo_sqlite`, `pdo_pgsql`, `mbstring`, `openssl`, etc.).
- Composer 2.x
- Node.js y npm para compilar los recursos de Vite.
- Docker Desktop opcional para ejecutar el entorno en un contenedor.

### Pasos
1. Clonar el repositorio: `git clone <URL_DEL_REPOSITORIO>`
2. Ingresar al directorio: `cd ProyectoFinal`
3. Instalar dependencias: `composer install`
4. Configurar el entorno: `cp .env.example .env` y generar clave con `php artisan key:generate`
5. Crear `database/database.sqlite` (`touch database/database.sqlite` en Linux/macOS o `New-Item database/database.sqlite -ItemType File -Force` en PowerShell).
6. Migrar y cargar los datos de demostración locales: `php artisan migrate --seed`.
7. Instalar y compilar recursos: `npm install` y `npm run build`.
8. Levantar el servidor: `php artisan serve` y abrir `http://127.0.0.1:8000`.

El archivo `.env` no se versiona. Cada integrante debe generar su propia `APP_KEY` y configurar su propia conexión de base de datos.

---

## 🧪 Batería de Pruebas Automáticas

El proyecto cuenta con pruebas unitarias y de integración para autenticación, roles, CRUD, validaciones, dropdowns, estrategias de evaluación, recomendaciones, caché, audio y seguridad de producción:

- **97 pruebas y 349 aserciones aprobadas**.
- Ejecución completa: `php artisan test`.
- Ejecución de un archivo: `php artisan test tests/Feature/AudioCapturaTest.php`.
- Formato PHP sin modificar archivos: `./vendor/bin/pint --test`.

---

## 🌐 Guía de Despliegue en Servidor en la Nube (Render + Neon)

La aplicación está desplegada en producción mediante contenedores Docker conectados a una base de datos PostgreSQL alojada en **Neon**:
- **URL Pública:** https://armonialab.onrender.com (requiere conexión **HTTPS** activa para habilitar la captura de micrófono mediante `getUserMedia`).
- Render ejecuta las migraciones automáticamente, pero omite los seeders de demostración cuando `APP_ENV=production`.
- `APP_KEY`, `APP_URL` y `DB_URL` se configuran como variables privadas de Render y nunca se incluyen en Git.
- Para comprobar las tablas creadas en Neon, ejecuta en su SQL Editor:
  `SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' ORDER BY table_name;`

---

## 📜 Licencia y Uso

Proyecto académico desarrollado para la materia de **Ingeniería Web** de la Universidad de Las Américas (UDLA). Uso educativo y demostrativo.
