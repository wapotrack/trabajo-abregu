# TecnoArte — Academia y Taller Digital

Proyecto integrador web desarrollado durante el ciclo lectivo que reúne los cuatro ejes trabajados en clase: **manejo de archivos de texto (`.txt`)**, **base de datos relacional (`MySQL`)**, **generación de imágenes dinámicas (`PHP GD`)** y **formularios con validaciones en servidor (`HTML` + `PHP`)**.

Todo el proyecto está escrito en **HTML y PHP puro** (sin CSS externo, sin JavaScript y sin librerías de terceros), manteniendo un código simple, ordenado y fácil de explicar.

---

## Funcionalidades del sitio

### 1. Base de Datos MySQL (`mysqli`)
- **Nuevo Registro (`php/alta_alumno.php`):** formulario de inscripción con validación en servidor (`isset`, `empty`, `strlen`, `is_numeric`, `preg_match`):
  - Campos obligatorios y formato de correo.
  - DNI numérico de 8 dígitos exactos.
  - Contraseña con al menos 1 minúscula, 1 mayúscula, 1 número y 1 carácter especial (`!@#$%&*?.+_:;=-`).
  - Edad mínima según el curso (10 años general, 11 años para Python y 12 años para PHP).
  - Número correlativo de registro (`contadorR.txt`), fecha/hora automática (`date()`) y respaldo automático en `archivos/registros.txt`.
- **Tabla de Alumnos (`php/listar_alumnos.php`):** listado con `SELECT * FROM alumnos` recorrido con `while` y `mysqli_fetch_array`.
- **Buscar por ID o DNI (`php/buscar_alumno.php`):** filtro individual con botones `radio` y accesos directos a modificar, borrar o ver credencial PNG.
- **Modificar Registro (`php/modificar_alumno.php`):** edición en dos pasos utilizando sesiones PHP (`session_start()` y `$_SESSION`) y consulta `UPDATE`.
- **Borrar Registro (`php/borrar_alumno.php`):** eliminación por ID mediante `$_REQUEST['id_borrar']` y consulta `DELETE`.

### 2. Archivos de Texto (`.txt`)
- **Contador de visitas (`archivos/contadorV.txt`)** y **numeración de registros (`archivos/contadorR.txt`)** con `file_exists`, `fopen`, `fread`, `filesize`, `fwrite` y `fclose`.
- **Tablero de notas (`archivos/notas.txt`)** e **historial de inscripciones (`archivos/registros.txt`)** leídos línea por línea con `fgets` y `trim` en `php/archivos.php`.

### 3. Imágenes Dinámicas con PHP GD
- **Patrones de líneas (`php/generar_patron.php`):** recibe `X1`, `Y1`, `X2`, `Y2`, desplazamientos (`dX1`, `dY1`, `dX2`, `dY2`) y cantidad de líneas con validaciones. Incluye enlaces de ejemplo en `php/imagenes.php` para generar **Parábola**, **Abanico**, **Rejilla** y **Reloj de Arena**.
- **Círculos trigonométricos (`php/generar_circulos.php`):** usa `function circulo($PMY, $PMX, $imagen, $radio1)` con `sin()`, `cos()`, `imageline` y colores aleatorios (`ImageColorAllocate` + `rand`).
- **Credencial digital PNG (`php/generar_credencial.php`):** tarjeta del alumno con `imageCreate`, `imageline`, `imagestring` (horizontal), `imagestringup` (vertical) y círculos decorativos.

### 4. Formularios, Fechas y Cálculos
- **Fechas y Zodíaco (`php/fechas.php`):** cálculo de segundos y días hasta una fecha elegida (día, `select` de mes y año) y cálculo de edad exacta, días vividos, segundos desde nacimiento y signo del zodíaco desde `input type="date"` usando `date()` y `strtotime()`.
- **Pedidos por método GET (`php/pedidos.php` y `php/recibe_pedido.php`):** formulario con inputs `text`, `radio`, `select` y `checkbox` (envío, factura y combo *Mega Cuarto Osvaldo Ramirez*) enviados de forma visible por URL.
- **Comparador de Precios (`php/comparador.php`):** cálculo de precio promedio opcional para *Pen Drive*, *Teclado* y *Mouse* en *Tienda 1*, *Tienda 2* y *Tienda 3*.

---

## Estructura del proyecto

```text
trabajo-abregu/
├── index.html                                 Menú lateral (<nav>) e <iframe name="contenido">
├── documentacion_proyecto.pdf                 Documento entregable del proyecto (3 páginas)
├── guia_explicada_archivo_por_archivo.pdf     Guía simple explicando cada función y cada archivo (7 páginas)
├── documentacion.html                         Versión HTML editable de la documentación
├── sql/
│   └── base_datos.sql                         Script para crear la base tecnoarte y la tabla alumnos
├── archivos/
│   ├── contadorV.txt                          Contador de visitas
│   ├── contadorR.txt                          Último número de registro
│   ├── registros.txt                          Historial de inscripciones
│   └── notas.txt                              Avisos y notas de la academia
└── php/
    ├── conexion.php                           Conexión MySQL (mysqli_connect)
    ├── funciones.php                          Contadores TXT, meses y validación de alumnos
    ├── inicio.php                             Portada con visitas y fecha/hora
    ├── alta_alumno.php                        Alta de alumnos (INSERT)
    ├── listar_alumnos.php                     Tabla completa (SELECT)
    ├── buscar_alumno.php                      Búsqueda por ID o DNI
    ├── modificar_alumno.php                   Modificación con sesiones (UPDATE)
    ├── borrar_alumno.php                      Borrado por ID (DELETE)
    ├── archivos.php                           Lectura y escritura de archivos .txt
    ├── imagenes.php                           Formularios y vista previa de gráficos GD
    ├── generar_patron.php                     Generador PNG de patrones de líneas
    ├── generar_circulos.php                   Generador PNG de círculos con sin/cos
    ├── generar_credencial.php                 Generador PNG de credencial de alumno
    ├── fechas.php                             Calculadora de fechas, edad y zodíaco
    ├── pedidos.php                            Formulario de envío y combo por GET
    ├── recibe_pedido.php                      Recepción y resumen del pedido GET
    ├── comparador.php                         Promedio de precios en 3 tiendas
    └── acerca.php                             Resumen interno del proyecto
```

---

## Documentación incluida

- **[documentacion_proyecto.pdf](./documentacion_proyecto.pdf):** informe listo para entregar con portada para los 2 integrantes, arquitectura, módulos, tecnologías, desafíos e instalación.
- **[guia_explicada_archivo_por_archivo.pdf](./guia_explicada_archivo_por_archivo.pdf):** guía de estudio paso a paso pensada para la defensa oral, con diccionario simple de cada función PHP y ficha explicativa de los 24 archivos.
- **[documentacion.html](./documentacion.html):** versión editable en HTML para completar los nombres del grupo y volver a imprimir como PDF si hace falta.

---

## Cómo ejecutarlo en local (XAMPP)

1. **Clonar o copiar el repositorio** dentro de la carpeta `htdocs` de XAMPP:
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/wapotrack/trabajo-abregu.git
   ```
2. **Habilitar la extensión GD** para que se dibujen las imágenes PNG:
   - Abrir el panel de control de XAMPP.
   - En la fila de **Apache**, hacer clic en **Config → PHP (`php.ini`)**.
   - Buscar `;extension=gd` y quitar el punto y coma para que quede `extension=gd`.
   - Guardar el archivo.
3. **Iniciar servicios:** en XAMPP presionar **Start** en **Apache** y **MySQL**.
4. **Base de datos y tabla automática:**
   - Una vez configurados los datos de conexión en `php/conexion.php` (con una base creada en MySQL/phpMyAdmin), la tabla `alumnos` se crea automáticamente la primera vez que se accede a cualquier sección de Base de Datos.
   - *(Opcional)* Si querés cargar también los 3 alumnos de ejemplo, podés importar `sql/base_datos.sql`.
5. **Abrir el sitio en el navegador:**
   ```text
   http://localhost/trabajo-abregu/index.html
   ```

### Configuración de MySQL (`php/conexion.php`)

| Parámetro | Valor por defecto |
| :--- | :--- |
| Servidor | `localhost` |
| Usuario | `root` |
| Contraseña | *(vacía)* |
| Base de datos | `tecnoarte` |
