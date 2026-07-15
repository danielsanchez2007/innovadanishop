# 📋 GUÍA COMPLETA - Sistema de Login, Registro y Roles en DaniShop

## ✅ Lo que está completado:

### 1. **Sistema de Autenticación**
   - ✅ Login con email y contraseña
   - ✅ Registro de usuarios
   - ✅ Recuperación de contraseña
   - ✅ Autenticación con Google OAuth

### 2. **Sistema de Roles**
   - ✅ Rol de **Cliente** (por defecto al registrarse)
   - ✅ Rol de **Administrador** (asignable manualmente)
   - ✅ Middleware para proteger rutas por rol

### 3. **Vistas Separadas**
   - ✅ Dashboard de Cliente (acceso restringido)
   - ✅ Dashboard de Administrador (acceso restringido)
   - ✅ Página de Inicio (Welcome) modernizada
   - ✅ Login con diseño profesional
   - ✅ Registro con diseño profesional

### 4. **Estilos Organizados**
   - ✅ `resources/css/main.css` - Estilos globales
   - ✅ `resources/css/auth.css` - Estilos de login/registro
   - ✅ `resources/css/dashboard.css` - Estilos de dashboards
   - ✅ Diseño responsivo (mobile-friendly)

---

## 🔐 Configuración de Google OAuth

### Pasos para configurar:

1. **Lee el archivo:** `GOOGLE_OAUTH_SETUP.md` en la raíz del proyecto
2. **Obtén tus credenciales** desde Google Cloud Console
3. **Actualiza el archivo `.env`** con:
   ```env
   GOOGLE_CLIENT_ID=tu_client_id
   GOOGLE_CLIENT_SECRET=tu_client_secret
   GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
   ```

---

## 📍 URLs y Rutas

| Ruta | Descripción | Estado |
|------|-------------|--------|
| `/` | Página principal (Welcome) | ✅ Pública |
| `/login` | Iniciar sesión | ✅ Pública |
| `/register` | Crear cuenta | ✅ Pública |
| `/auth/google` | Botón iniciar con Google | ✅ Pública |
| `/auth/google/callback` | Google redirige aquí | ✅ Pública |
| `/dashboard` | Dashboard (según rol) | 🔒 Requiere autenticación |

---

## 👥 Información de Roles

### Cliente (cliente)
- **Rol por defecto** para nuevos registros
- Acceso a dashboard de cliente
- Ver pedidos personales
- Perfil de usuario
- Ver historial de compras

### Administrador (admin)
- **Acceso completo** a la tienda
- Gestión de clientes
- Gestión de productos
- Gestión de categorías
- Gestión de pedidos
- Reportes y estadísticas
- Configuración de tienda

---

## 🔑 Credenciales que Necesitas

Para que Google OAuth funcione, necesitas:

### 1. **Client ID** de Google
   - Formato: `123456789-abcdefghijklmnopqrstuvwxyz.apps.googleusercontent.com`
   - Lo obtendrás de Google Cloud Console

### 2. **Client Secret** de Google
   - Formato: `GOCSPX-abcdefghijklmnopqrstuv`
   - Mantén esto secreto, NO lo compartas

### 3. **Redirect URI**
   - **Desarrollo:** `http://localhost/auth/google/callback`
   - **Producción:** `https://tudominio.com/auth/google/callback`

---

## 📝 Pasos para Empezar

### Paso 1: Crear usuario Admin manualmente

```bash
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@danishop.com',
    'password' => Hash::make('password123'),
    'role' => 'admin'
])
exit
```

### Paso 2: Probar Login

1. Ve a `http://localhost/login`
2. Ingresa tus credenciales
3. Deberías ser redirigido a `/dashboard`

### Paso 3: Probar Registro

1. Ve a `http://localhost/register`
2. Crea una nueva cuenta
3. Automáticamente tendrá rol de **Cliente**
4. Acceso al dashboard de cliente

### Paso 4: Configurar Google OAuth

1. Lee `GOOGLE_OAUTH_SETUP.md`
2. Obtén tus credenciales de Google
3. Actualiza tu `.env`
4. Prueba el botón "Inicia sesión con Google"

---

## 🎨 Estructura de Diseño

### Colores Utilizados:
- **Primario:** #667eea (Azul)
- **Secundario:** #764ba2 (Púrpura)
- **Éxito:** #10b981 (Verde)
- **Peligro:** #ef4444 (Rojo)

### Tipografía:
- Fuente: Figtree (de Google Fonts)
- Fallback: System fonts

---

## 📂 Estructura de Archivos

```
resources/
├── css/
│   ├── main.css          # Estilos globales
│   ├── auth.css          # Estilos login/registro
│   └── dashboard.css     # Estilos dashboards
├── views/
│   ├── welcome.blade.php # Página principal
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── client/
│   │   └── dashboard.blade.php
│   └── admin/
│       └── dashboard.blade.php

app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   └── Auth/
│   │       └── SocialAuthController.php
│   └── Middleware/
│       ├── IsAdmin.php
│       └── IsClient.php
├── Models/
│   └── User.php (actualizado con role y google_id)
```

---

## 🚀 Próximos Pasos Recomendados

1. ✅ Configurar Google OAuth
2. ⬜ Crear tabla de Productos
3. ⬜ Crear tabla de Categorías
4. ⬜ Crear tabla de Pedidos
5. ⬜ Crear CRUD de Productos para Admin
6. ⬜ Crear carrito de compras
7. ⬜ Crear sistema de pagos
8. ⬜ Enviar emails automáticos

---

## 🐛 Solución de Problemas

### Error: "Route [dashboard] not defined"
- Asegúrate de que las rutas estén registradas en `routes/web.php`
- Ejecuta: `php artisan route:list`

### Error: "GOOGLE_CLIENT_ID not found"
- Revisa que tu `.env` tenga las credenciales de Google
- Verifica que no haya espacios en blanco

### Error: "Class SocialAuthController not found"
- Ejecuta: `php artisan make:controller Auth/SocialAuthController`
- Verifica el namespace en `routes/web.php`

### Usuarios no pueden acceder al dashboard
- Verifica que tengan rol de 'cliente' o 'admin'
- Ejecuta: `php artisan tinker` y revisa con `User::all()`

---

## 📧 Contacto y Soporte

Para más información sobre Laravel Socialite:
- [Documentación Oficial](https://laravel.com/docs/socialite)
- [Google OAuth Setup](https://console.cloud.google.com/)

---

**Sistema completado: ✅**
**Última actualización:** 17 de Junio, 2026
**Versión:** 1.0
