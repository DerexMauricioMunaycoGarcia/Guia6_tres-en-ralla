import math
import time
import sys
import json
import base64

LINEAS_GANADORAS = [(0,1,2),(3,4,5),(6,7,8),(0,3,6),(1,4,7),(2,5,8),(0,4,8),(2,4,6)]

def verificar_ganador(tablero, jugador):
    for a, b, c in LINEAS_GANADORAS:
        if tablero[a] == tablero[b] == tablero[c] == jugador:
            return True
    return False

def es_empate(tablero):
    return ' ' not in tablero

def movimientos_posibles(tablero):
    return [i for i, v in enumerate(tablero) if v == ' ']

def minimax_alfabeta(tablero, es_maximizador, alfa, beta, profundidad=0):
    global llamadas_alfabeta, podas_totales
    llamadas_alfabeta += 1

    if verificar_ganador(tablero, 'O'): return 10 - profundidad, -1
    if verificar_ganador(tablero, 'X'): return profundidad - 10, -1
    if es_empate(tablero): return 0, -1

    mejor_movimiento = -1
    if es_maximizador:
        mejor_puntuacion = -math.inf
        for mov in movimientos_posibles(tablero):
            tablero[mov] = 'O'
            puntuacion, _ = minimax_alfabeta(tablero, False, alfa, beta, profundidad + 1)
            tablero[mov] = ' '
            if puntuacion > mejor_puntuacion:
                mejor_puntuacion = puntuacion
                mejor_movimiento = mov
            alfa = max(alfa, mejor_puntuacion)
            if beta <= alfa:
                podas_totales += 1
                break
        return mejor_puntuacion, mejor_movimiento
    else:
        mejor_puntuacion = math.inf
        for mov in movimientos_posibles(tablero):
            tablero[mov] = 'X'
            puntuacion, _ = minimax_alfabeta(tablero, True, alfa, beta, profundidad + 1)
            tablero[mov] = ' '
            if puntuacion < mejor_puntuacion:
                mejor_puntuacion = puntuacion
                mejor_movimiento = mov
            beta = min(beta, mejor_puntuacion)
            if beta <= alfa:
                podas_totales += 1
                break
        return mejor_puntuacion, mejor_movimiento

if __name__ == '__main__':
    if len(sys.argv) > 1:
        try:
            # DECODIFICAR BASE64 (Elimina errores de comillas en Windows)
            datos_base64 = sys.argv[1]
            json_texto = base64.b64decode(datos_base64).decode('utf-8')
            tablero_web = json.loads(json_texto)
            tablero = [str(c) if c in ['X', 'O'] else ' ' for c in tablero_web]
            
            llamadas_alfabeta = 0
            podas_totales = 0
            inicio = time.perf_counter()
            _, mejor_mov = minimax_alfabeta(tablero, True, -math.inf, math.inf)
            tiempo_ms = (time.perf_counter() - inicio) * 1000
            
            print(json.dumps({
                "mov": int(mejor_mov),
                "nodos": llamadas_alfabeta,
                "podas": podas_totales,
                "tiempo": round(tiempo_ms, 2)
            }))
        except Exception as e:
            print(json.dumps({"error": str(e)}))