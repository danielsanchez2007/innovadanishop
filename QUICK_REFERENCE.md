# 📋 REFERENCIA RÁPIDA - DANISHOP

## 🎯 LO QUE TIENES AHORA

```
✅ Login              - http://localhost/login
✅ Registro           - http://localhost/register  
✅ Dashboard Cliente  - http://localhost/dashboard (como cliente)
✅ Dashboard Admin    - http://localhost/dashboard (como admin)
✅ Página Principal   - http://localhost/
✅ Google OAuth       - Configurado (necesita credenciales)
```

---

## 🔐 CREAR USUARIO ADMIN

```bash
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@danishop.com', 
    'password' => Hash::make('12345678'),
    'role' => 'admin'
])
exit
```

---

## 🔑 CONFIGURAR GOOGLE OAUTH

### 1. Obtén credenciales:
- Ve a: https://console.cloud.google.com/
- Crea proyecto "DaniShop"
- Copia Client ID y Client Secret

### 2. Actualiza `.env`:
```env
GOOGLE_CLIENT_ID=TU_CLIENT_ID
GOOGLE_CLIENT_SECRET=TU_CLIENT_SECRET
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

### 3. Listo!
El botón de Google funcionará automáticamente

---

## 📱 ESTRUCTURA DE ROLES

```
Usuario Nuevo (Registro)
         ↓
    Rol: Cliente
         ↓
Dashboard de Cliente
(Ver pedidos, perfil, etc)

---

Usuario Especial (Manual)
         ↓
    Rol: Admin  
         ↓
Dashboard Admin
(Gestionar todo)
```

---

## 🎨 ARCHIVOS CSS

```
main.css           → Estilos globales
auth.css           → Login/Registro
dashboard.css      → Dashboards
```

Todos en: `resources/css/`

---

## 📂 ESTRUCTURA IMPORTANTE

```
app/Http/
├── Controllers/
│   ├── DashboardController.php
│   └── Auth/SocialAuthController.php
├── Middleware/
│   ├── IsAdmin.php
│   └── IsClient.php

resources/views/
├── welcome.blade.php
├── auth/login.blade.php
├── auth/register.blade.php
├── client/dashboard.blade.php
└── admin/dashboard.blade.php
```

---

## 🧪 TESTING RÁPIDO

### 1. Test Login:
- Abre: `http://localhost/login`
- Email: `admin@danishop.com`
- Contraseña: `12345678`
- ✅ Deberías ver dashboard admin

### 2. Test Registro:
- Abre: `http://localhost/register`
- Completa form
- ✅ Deberías ver dashboard cliente

### 3. Test Google:
- Abre: `http://localhost/login`
- Haz clic en "Inicia sesión con Google"
- ✅ Deberías autenticarte

---

## 🎨 COLORES DEL SISTEMA

```
Primario:   #667eea (Azul/Púrpura)
Secundario: #764ba2 (Púrpura)
Éxito:      #10b981 (Verde)
Peligro:    #ef4444 (Rojo)
Fondo:      #f9fafb (Gris claro)
Texto:      #1f2937 (Gris oscuro)
```

---

## 📚 DOCUMENTOS QUE TIENES

```
CREDENCIALES_REQUERIDAS.md    ← Lee esto primero
GOOGLE_OAUTH_SETUP.md         ← Guía detallada OAuth
SISTEMA_COMPLETO.md           ← Documentación técnica
README_SISTEMA.md             ← Guía de uso
```

---

## ⚡ COMANDOS ÚTILES

```bash
# Ver todas las rutas
php artisan route:list

# Ver usuarios en BD
php artisan tinker
User::all()
exit

# Recompilar assets
npm run build

# Ejecutar dev
npm run dev

# Crear usuario
php artisan tinker
User::create([...])
exit

# Limpiar cache
php artisan cache:clear
php artisan config:cache
```

---

## ❓ PROBLEMAS COMUNES

| Problema | Solución |
|----------|----------|
| Route not found | `php artisan route:list` |
| Class not found | `composer dump-autoload` |
| Google no funciona | Revisa `.env` |
| Assets no cargan | `npm run build` |
| BD no conecta | Revisa credentials en `.env` |

---

## 🚀 MÁS RÁPIDO

### Quiero crear un Usuario Admin YA:
```bash
cd C:\laragon\www\DaniShop
php artisan tinker
User::create(['name' => 'Admin', 'email' => 'admin@danishop.com', 'password' => Hash::make('admin123'), 'role' => 'admin'])
exit
```
Login: `admin@danishop.com` / `admin123`

### Quiero configurar Google OAuth YA:
1. https://console.cloud.google.com/ - Crea proyecto
2. Obtén Client ID y Secret
3. Edita `.env` y pega:
```env
GOOGLE_CLIENT_ID=TU_CLIENT_ID
GOOGLE_CLIENT_SECRET=TU_CLIENT_SECRET
```
4. ¡Listo!

### Quiero probar el sistema YA:
```bash
# Terminal 1
cd C:\laragon\www\DaniShop
npm run dev

# Terminal 2  
cd C:\laragon\www\DaniShop
php artisan serve
```
Abre: `http://localhost`

---

## 📞 SOPORTE RÁPIDO

- ❓ ¿Cómo agrego productos?
  → Próxima tarea: crear tabla de Productos

- ❓ ¿Cómo recibo pagos?
  → Próxima tarea: integrar Stripe

- ❓ ¿Cómo envío emails?
  → Próxima tarea: configurar Mail

- ❓ ¿Cómo hago carrito?
  → Próxima tarea: crear Cart system

---

## ✅ FINAL CHECKLIST

- [ ] Leo CREDENCIALES_REQUERIDAS.md
- [ ] Creo usuario Admin
- [ ] Configuro Google OAuth
- [ ] Pruebo Login
- [ ] Pruebo Registro
- [ ] Pruebo Google
- [ ] Veo dashboard cliente
- [ ] Veo dashboard admin
- [ ] ¡Listo!

---

**¡Tu tienda está lista para rock! 🎸**

Documentación completa en archivos .md
Sistema completamente funcional
Solo falta: ✍️ Credenciales de Google

---

Cualquier duda → Revisa los archivos .md
¡Adelante! 🚀
