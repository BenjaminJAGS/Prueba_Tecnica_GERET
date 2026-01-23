import sys
import os
sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from model.db import get_connection, get_antenas_activas
from loguru import logger

# Logs
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
logs_dir = os.path.join(BASE_DIR, "logs")
os.makedirs(logs_dir, exist_ok=True)
log_file = os.path.join(logs_dir, "antenas.log")

logger.add(log_file, rotation="1 week", retention="1 month", level="INFO")


def ejecutar_proceso():
    logger.info("=== Inicio del proceso ===")

    try:
        conn = get_connection()
        logger.info("Conexión a la base de datos exitosa")

        antenas = get_antenas_activas(conn)
        logger.info("Consulta ejecutada: SELECT * FROM antenas WHERE estado='Activa'")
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
