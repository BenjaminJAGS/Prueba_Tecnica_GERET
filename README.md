# Manual de Instalación - Prueba Técnica GERET

Este documento detalla los pasos para configurar y ejecutar el proyecto, incluyendo la aplicación web en PHP y los scripts de automatización en Python.
<<<<<<< HEAD

## 1. Requisitos Previos

*   **Servidor Web**: Apache, Nginx o PHP Built-in Server.
*   **Lenguaje**: PHP 8.0 o superior (con extensión `mysqli` habilitada).
*   **Base de Datos**: MySQL 5.7 o superior / MariaDB.
*   **Python**: 3.x (para los scripts de backend).
*   **Gestor de Paquetes**: `pip` (Python) y `composer` (opcional para PHP).

---

## 2. Configuración de Base de Datos (MySQL)

### Paso 1: Instalación de MySQL
Si aún no tienes MySQL instalado en tu sistema:

**En macOS (Homebrew):**
```bash
brew install mysql
brew services start mysql
```

**En Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install mysql-server
sudo systemctl start mysql
```

**En Windows (XAMPP):**
*   Descarga e instala [XAMPP](https://www.apachefriends.org/).
*   Inicia el módulo "MySQL" desde el panel de control.

### Paso 2: Importación del Esquema
El proyecto incluye un archivo `schema.sql` en la raíz que crea la base de datos `geret_antenas` y las tablas necesarias.

1.  Abre una terminal en la raíz del proyecto.
2.  Ejecuta el siguiente comando para importar la base de datos:

```bash
mysql -u root -p < schema.sql
```
*(Nota: Si tu usuario root no tiene contraseña configurada, simplemente presiona Enter cuando te pida el password, o usa el comando sin `-p`).*

### Paso 3: Verificación de la Instalación
Para asegurarte de que la base de datos se instaló correctamente:

1.  Ingresa a la consola de MySQL:
    ```bash
    mysql -u root -p
    ```
2.  Ejecuta las siguientes consultas SQL para verificar las tablas y datos:
    ```sql
    USE geret_antenas;
    
    -- Verificar que existen las tablas
    SHOW TABLES; 
    
    -- Verificar que existen datos de prueba
    SELECT * FROM antenas;
    ```
    *Deberías ver una tablas con antenas como 'ANT-001', 'ANT-002'.*

---

## 3. Configuración de la Aplicación Web (PHP)

=======

---

## Tecnologías utilizadas:

- **PHP** (mysqli)  
- **MySQL**   
- **HTML5**  
- **JavaScript**  
- **Bootstrap**  
- **Python** 
- **Apache**
---


## Librerías utilizadas:

- mysql-connector-python
- loguru
- schedule
---

## 1. Requisitos Previos

*   **Servidor Web**: Apache, Nginx o PHP Built-in Server.
*   **Lenguaje**: PHP 8.0 o superior (con extensión `mysqli` habilitada).
*   **Base de Datos**: MySQL 5.7 o superior / MariaDB.
*   **Python**: 3.x (para los scripts de backend).
*   **Gestor de Paquetes**: `pip` (Python) y `composer` (opcional para PHP).

---

## 2. Configuración de Base de Datos (MySQL)

### Paso 1: Instalación de MySQL
Si aún no tienes MySQL instalado en tu sistema:

**En macOS (Homebrew):**
```bash
brew install mysql
brew services start mysql
```

**En Ubuntu/Debian:**
```bash
sudo apt update
sudo apt install mysql-server
sudo systemctl start mysql
```

**En Windows (XAMPP):**
*   Descarga e instala [XAMPP](https://www.apachefriends.org/).
*   Inicia el módulo "MySQL" desde el panel de control.

### Paso 2: Importación del Esquema
El proyecto incluye un archivo `schema.sql` en la raíz que crea la base de datos `geret_antenas` y las tablas necesarias.

1.  Abre una terminal en la raíz del proyecto.
2.  Ejecuta el siguiente comando para importar la base de datos:

```bash
mysql -u root -p < schema.sql
```
*(Nota: Si tu usuario root no tiene contraseña configurada, simplemente presiona Enter cuando te pida el password, o usa el comando sin `-p`).*

### Paso 3: Verificación de la Instalación
Para asegurarte de que la base de datos se instaló correctamente:

1.  Ingresa a la consola de MySQL:
    ```bash
    mysql -u root -p
    ```
2.  Ejecuta las siguientes consultas SQL para verificar las tablas y datos:
    ```sql
    USE geret_antenas;
    
    -- Verificar que existen las tablas
    SHOW TABLES; 
    
    -- Verificar que existen datos de prueba
    SELECT * FROM antenas;
    ```
    *Deberías ver una tablas con antenas como 'ANT-001', 'ANT-002'.*

---

## 3. Configuración de la Aplicación Web (PHP)

>>>>>>> e6473cb18d9e3e7886ca8fafcb9faf4df228f340
### Opción A: Servidor Interno de PHP (Rápido y Recomendado para Desarrollo)
Esta es la forma más sencilla de probar la aplicación sin instalar Apache completo.

1.  Abre una terminal en la raíz del proyecto.
2.  Ejecuta el siguiente comando para iniciar el servidor apuntando a la carpeta `Web`:
    ```bash
    php -S localhost:8000 -t Web
    ```
3.  Abre tu navegador y ve a: [http://localhost:8000](http://localhost:8000)

### Opción B: Servidor Apache (Producción / XAMPP)
Si prefieres usar un servidor web tradicional como Apache:

1.  **Instalación de Apache**:
    *   **Linux**: `sudo apt install apache2`
    *   **Windows**: Viene incluido en XAMPP.

2.  **Despliegue**:
    *   Copia la carpeta del proyecto a tu directorio web público (ej. `/var/www/html` o `C:\xampp\htdocs`).
    
3.  **Configuración**:
    *   Asegúrate de que el servidor web tenga permisos de lectura sobre los archivos.
    *   Si accedes a través de una subcarpeta (ej. `localhost/Prueba_Tecnica_GERET/Web`), verifica que las rutas en el código sean correctas.
    *   **Recomendación**: Configura un *VirtualHost* que apunte `DocumentRoot` directamente a la carpeta `/Web` del proyecto para evitar problemas de rutas.

---

## 4. Acceso al Sistema

Una vez iniciado el servidor web:

*   **URL de Login**: `http://localhost:8000` (o la URL de tu Apache).
<<<<<<< HEAD

=======
>>>>>>> e6473cb18d9e3e7886ca8fafcb9faf4df228f340
*   **Credenciales por defecto**:
    *   **Usuario**: `admin`
    *   **Contraseña**: `admin123`

<<<<<<< HEAD
    **http://localhost/Prueba_Tecnica_GERET/Web/pages/login.php**
    (ruta en caso de tener problemas con localhost)

=======
>>>>>>> e6473cb18d9e3e7886ca8fafcb9faf4df228f340
---

## 5. Configuración de Scripts Python

Para ejecutar los procesos automatizados que registran el estado de las antenas:

1.  **Preparar entorno virtual**:
    ```bash
    python3 -m venv venv
    source venv/bin/activate  # En Windows: venv\Scripts\activate
    ```

2.  **Instalar dependencias**:
    ```bash
    pip install -r requirements.txt
    ```

3.  **Ejecutar el Scheduler**:
    Este script se ejecutará en bucle registrando datos cada cierto tiempo.
    ```bash
    # Desde MAC asegúrate de estar en la raíz del proyecto 
    export PYTHONPATH=$PYTHONPATH:$(pwd)/Python
    python3 Python/scripts/auto_log.py
   
    # Si usas windows puedes ejecutar el codigo desde \Prueba_Tecnica_GERET\Python\scripts\

        python auto_log.py # Codigo de activacion de log 
    ```
    


4.  **Verificar Logs**:
    Revisa el archivo `Python/logs/antenas.log` para ver los registros generados.
