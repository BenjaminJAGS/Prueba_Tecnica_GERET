import mysql.connector
from loguru import logger

def get_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="geret_antenas"
    )

def get_antenas_activas():
    conn = get_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT * FROM antenas WHERE estado='Activa'")
    result = cursor.fetchall()
    cursor.close()
    conn.close()
    return result
