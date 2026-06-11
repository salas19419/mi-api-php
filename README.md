# 🍕 Sistema de Gestión de Productos - Restaurant API

API REST completa para gestión de productos de restaurante, construida con **CodeIgniter 4** (backend) y **Vue.js 2** (frontend).

![Estado](https://img.shields.io/badge/Estado-Completo-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.3-blue)
![Vue.js](https://img.shields.io/badge/Vue.js-2.x-green)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)

---

## 📋 Tabla de Contenidos

- [Características](#características)
- [Tecnologías](#tecnologías)
- [Instalación](#instalación)
- [Uso](#uso)
- [API Endpoints](#api-endpoints)
- [Capturas de Pantalla](#capturas-de-pantalla)
- [Autor](#autor)

---

## ✨ Características

### Backend (CodeIgniter 4)
- ✅ API RESTful completa (CRUD)
- ✅ Validación de datos con `$allowedFields` (seguridad contra Mass Assignment)
- ✅ Manejo de errores HTTP (404, 400, 500)
- ✅ Conexión a MySQL con PDO

### Frontend (Vue.js 2)
- ✅ Interfaz reactiva con Vue.js 2
- ✅ Consumo de API con Axios
- ✅ Formulario dinámico (crear/editar)
- ✅ Confirmaciones antes de eliminar
- ✅ Proxy configurado para evitar CORS en desarrollo

---

## 🛠️ Tecnologías

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| **PHP** | 8.3 | Backend |
| **CodeIgniter** | 4.x | Framework PHP |
| **Vue.js** | 2.x | Frontend |
| **Axios** | Latest | Cliente HTTP |
| **MySQL** | 8.0 | Base de datos |
| **Laragon** | Latest | Entorno de desarrollo |

---

## 🚀 Instalación

### Requisitos previos
- PHP 8.3 o superior
- Composer
- Node.js 16+ y npm
- MySQL 8.0
- Laragon (recomendado)

### Backend

1. Clonar el repositorio:
```bash
git clone https://github.com/salas19419/mi-api-php.git
cd mi-api-php