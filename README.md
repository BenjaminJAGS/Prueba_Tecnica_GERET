# Prueba Técnica GERET

Proyecto de prueba técnica que combina un **sistema web en PHP** con un **script automatizado en Python** para gestión de antenas.

---

## Tecnologías utilizadas

- **PHP** (mysqli)  
- **MySQL** (XAMPP recomendado para correr el proyecto fácilmente)  
- **HTML5**  
- **JavaScript**  
- **Bootstrap**  
- **Python 3**  
---

## Librerías utilizadas:

pip install mysql-connector-python
pip install loguru
pip install schedule



1. Clonar el repositorio dentro de la carpeta de XAMPP:

    **C:\xampp\htdocs**

2. Importar la base de datos usando phpMyAdmin con el archivo **schema.sql** que se encuentra al inicio del proyecto.

3. Instalar las librerías de Python necesarias en la carpeta del proyecto **xampp\htdocs\Prueba_Tecnica_GERET>**

    **pip install -r requirements.txt**

4. Abrir el navegador y acceder al proyecto:

    (http://localhost/Prueba_Tecnica_GERET/Web/)


PARA EL SCRIPT AUTOMATIZADO

1. Abrir una terminal y entrar a la carpeta de scripts "Prueba_Tecnica_GERET\Python\scripts" Y ejecutar:

    **python auto_log.py**

2. Para detener el proceso, usar  **Ctrl + C.**

    El script ejecuta periódicamente la función de logging de antenas y guarda la información en archivos de log configurados en la carpeta logs.

