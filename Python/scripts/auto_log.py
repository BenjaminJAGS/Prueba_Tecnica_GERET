import sys
import os
import time
import schedule

# Permitir imports desde la raíz del proyecto Python
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.append(BASE_DIR)

from app.main import ejecutar_proceso

print("Scheduler iniciado (Ctrl+C para detener)")

#schedule.every(1).minutes.do(ejecutar_proceso)
schedule.every(10).seconds.do(ejecutar_proceso)

while True:
    schedule.run_pending()
    time.sleep(1)
