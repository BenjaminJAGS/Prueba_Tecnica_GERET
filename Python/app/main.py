import os
from loguru import logger
from model.db import get_connection, get_antenas_activas

# -----------------------------------------------------------
# Configuración de logs
# -----------------------------------------------------------
# Se define la carpeta base del proyecto y la carpeta de logs.
# Se asegura que exista la carpeta "logs" y se configura loguru
# para rotar los logs cada semana y mantenerlos por un mes.
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
logs_dir = os.path.join(BASE_DIR, "logs")
os.makedirs(logs_dir, exist_ok=True)
logger.add(os.path.join(logs_dir, "antenas.log"), rotation="1 week", retention="1 month", level="INFO")

# Función principal: ejecutar_proceso
def ejecutar_proceso():
    logger.info("=== Inicio del proceso ===")

    try:
        # Conexión a la base de datos
        conn = get_connection()
        logger.info("Conexión a la base de datos exitosa")

        # Consulta de antenas activas
        antenas = get_antenas_activas(conn)
        logger.info("Consulta ejecutada: SELECT FROM antenas WHERE estado='Activa'")
        logger.info(f"Se encontraron {len(antenas)} antenas activas")

        for a in antenas:
            logger.info(
                f"Antena: {a['codigo_antena']} - IP: {a['ip']} - Estado: {a['estado']}"
            )

    except Exception as e:
        logger.error(f"Error durante el proceso: {e}")

    finally:
        if 'conn' in locals() and conn.is_connected():
            conn.close()
            logger.info("Conexión cerrada")

    logger.info("=== Fin del proceso ===")


if __name__ == "__main__":
    ejecutar_proceso()
