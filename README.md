# Hotel Management System

Sistema de gestión hotelera enfocado en reglas de negocio, lógica de dominio
y buenas prácticas en Laravel.

---

## 📌 Descripción

Este proyecto simula un sistema de reservas de hotel donde el foco principal
no es el diseño visual, sino la correcta modelación de las reglas de negocio
y la separación de responsabilidades dentro de la aplicación.

Se le proporciona al usuario herramientas como la gestión de las habitaciones, la gestión de los clientes y la gestión de las reservas.

---

## ❓ Problema que aborda

Muchos sistemas de reservas comienzan como simples CRUD.
Con el tiempo aparecen reglas complejas:

- Habitaciones que no pueden reservarse en ciertas fechas
- Reservas que se superponen
- Estados de habitaciones (disponible, ocupada, mantenimiento)
- Restricciones al modificar o eliminar reservas

Este proyecto busca modelar esas reglas de forma explícita, evitando
lógica escondida en controladores o consultas complejas.

---

## 🎯 Objetivos del proyecto

- Aplicar buenas prácticas con Laravel
- Separar lógica de dominio, aplicación y presentación
- Evitar controladores sobrecargados
- Manejar errores de negocio de forma clara
- Simular escenarios reales de un sistema de gestión hotelera

---

## 🧱 Decisiones de arquitectura

- Los controladores son delgados y delegan la lógica a servicios y casos de uso
- Las reglas de negocio viven en el dominio, no en el controlador
- Se utilizan excepciones de dominio para representar estados inválidos
- Se aplican logs a nivel de dominio para trazabilidad
- Se usa Inertia.js para mantener una experiencia SPA sin separar backend y frontend

---

## 🔄 Flujo de negocio: Crear una reserva

1. El usuario envía los datos de la reserva
2. Se valida la información de entrada
3. El caso de uso `MakeReservation` orquesta el proceso
4. Se verifica la disponibilidad de la habitación
5. Se crea o actualiza el cliente
6. Se calcula el total de la reserva
7. Se guarda la reserva dentro de una transacción
8. Se registra el evento en los logs de dominio

---

## ⚠️ Manejo de errores y reglas de dominio

Cuando una operación no es válida según las reglas del negocio,
se lanza una excepción de dominio, por ejemplo:

- Reservar una habitación en mantenimiento
- Reservar fechas que se superponen
- Modificar una reserva ya finalizada
- Eliminar entidades con dependencias activas

Esto permite mantener el código claro y evitar estados inconsistentes.

---

## 🚫 Qué NO intenta ser este proyecto

- No es un sistema listo para producción
- No busca ser un microservicio
- No prioriza diseño visual avanzado
- No está optimizado para alto tráfico

El enfoque principal es el aprendizaje y la calidad del código.

---

## 🛠 Tecnologías utilizadas

- Laravel
- Inertia.js
- Vue 3
- TypeScript
- MySQL
- TailwindCSS

---

## ▶️ Instalación local

```bash
git clone https://github.com/GustavoAzabache/hotel-management-system.git
cd hotel-management-system
composer install
npm install
php artisan migrate --seed
composer run dev