import mysql.connector
from loguru import logger

#   Crea y devuelve una conexión a la base de datos MySQL
def get_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="geret_antenas"
    )


#   Ejecuta una consulta a la base de datos para obtener todas las antenas cuyo estado sea 'Activa'.
def get_antenas_activas(conn):
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT * FROM antenas WHERE estado='Activa'")
    result = cursor.fetchall()
    cursor.close()
    return result

