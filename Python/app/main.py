import sys
import os
sys.path.append(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))

from model.db import get_connection, get_antenas_activas
from loguru import logger

# Carpeta y archivo de log
logs_dir = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "logs")
os.makedirs(logs_dir, exist_ok=True)
log_file = os.path.join(logs_dir, "antenas.log")

# Configuración Loguru: rotación semanal, retención 1 mes
logger.add(log_file, rotation="1 week", retention="1 month", level="INFO")

logger.info("=== Inicio del proceso ===")

try:
    # Conexión
    conn = get_connection()
    if conn:
        logger.info("Conexión a la base de datos exitosa")
    else:
        logger.error("No se pudo conectar a la base de datos")
        raise Exception("Error en la conexión")

    # Consulta
    antenas = get_antenas_activas()
    logger.info("Consulta ejecutada: SELECT * FROM antenas WHERE estado='Activa'")
    
    # Cantidad de antenas activas
    logger.info(f"Se encontraron {len(antenas)} antenas activas")
    for a in antenas:
        logger.info(f"Antena: {a['codigo_antena']} - IP: {a['ip']} - Estado: {a['estado']}")

except Exception as e:
    logger.error(f"Error durante el proceso: {e}")

finally:
    if 'conn' in locals() and conn.is_connected():
        conn.close()
        logger.info("Conexión cerrada")

logger.info(f"=== Fin del proceso ===. Log escrito en {log_file}")
