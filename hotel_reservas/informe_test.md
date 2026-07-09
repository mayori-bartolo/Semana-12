# Informe de Pruebas Unitarias

## Fecha
22/06/2026

## Responsable
Mayori Iveth Bartolo Huaman

## Resultados

Total de pruebas: 10  
Pruebas pasadas: 10  
Pruebas fallidas: 0  

## Errores encontrados y corregidos

- Cliente: No validaba nombre vacío → Se agregó validación.
- Cliente: No validaba email → Se agregó filter_var().
- Habitación: No validaba número positivo → Se agregó validación.
- Habitación: No validaba precio positivo → Se agregó validación.
- Habitación: Permitía reservar no disponible → Se agregó verificación.
- Reserva: No validaba fechas → Se agregó validación de fechas.
- Reserva: Cálculo de días incorrecto → Se implementó DateTime::diff().

## Conclusión

Las pruebas unitarias permitieron detectar y corregir errores del sistema,
mejorando la calidad y funcionamiento del módulo de reservas.
