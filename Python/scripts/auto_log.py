import sys
import os
import time

# Permitir imports desde la raíz del proyecto Python
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.append(BASE_DIR)

# Se importa la función que contiene la lógica principal del proceso
from app.main import ejecutar_proceso

print("Proceso iniciado (Ctrl+C para detener)")

# Loop infinito 
while True:
    ejecutar_proceso()
    time.sleep(2)  
