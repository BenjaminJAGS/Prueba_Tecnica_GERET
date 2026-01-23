from loguru import logger
from model.antena_model import get_antenas_activas

logger.add("logs/antenas.log", rotation="1 MB")

logger.info("Inicio del proceso")
antenas = get_antenas_activas()
logger.info(f"Antenas activas encontradas: {len(antenas)}")

for antena in antenas:
    logger.info(f"{antena['codigo_antena']} - {antena['ip']} - {antena['estado']}")

logger.info("Fin del proceso")
