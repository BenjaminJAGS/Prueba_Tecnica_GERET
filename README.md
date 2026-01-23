# Prueba Técnica GERET

Proyecto de prueba técnica que combina un **sistema web en PHP** con un **script automatizado en Python** para gestión de antenas.

---

## Tecnologías Requeridas

- **PHP** (mysqli)  
- **MySQL**   
- **HTML5**  
- **JavaScript**  
- **Bootstrap**  
- **Python 3** 
- **Apache**
---

## Librerías utilizadas:

pip install mysql-connector-python
pip install loguru
pip install schedule



1. descarga el proyecto y Descarga el proyecto
Copia la carpeta en el htdocs o  del servidor web Apache.

2. Importar la base de datos usando phpMyAdmin con el archivo **schema.sql** que se encuentra al inicio del proyecto.

3. Instalar las librerías de Python necesarias en la carpeta del proyecto 

    **pip install -r requirements.txt**

4. Abrir el navegador y acceder al proyecto:

    CREDENCIALES: user:admin pass: admin123

    (http://localhost/Prueba_Tecnica_GERET/Web/)


PARA EL SCRIPT AUTOMATIZADO

1. Abrir una terminal y entrar a la carpeta de scripts "Prueba_Tecnica_GERET\Python\scripts" Y ejecutar:

    **python auto_log.py**

2. Para detener el proceso, usar  **Ctrl + C.**

    El script ejecuta periódicamente la función de logging de antenas y guarda la información en archivos de log configurados en la carpeta logs.

