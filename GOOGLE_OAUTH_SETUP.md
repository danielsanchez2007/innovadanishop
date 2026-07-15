# 🔐 Guía de Configuración Google OAuth - DaniShop

## Paso 1: Crear un Proyecto en Google Cloud Console

1. Ve a [Google Cloud Console](https://console.cloud.google.com/)
2. Crea un nuevo proyecto:
   - Haz clic en el botón "Seleccionar un proyecto" en la parte superior
   - Haz clic en "NUEVO PROYECTO"
   - Asigna el nombre: **DaniShop**
   - Haz clic en "CREAR"

## Paso 2: Habilitar la API de Google+

1. En la página principal de Google Cloud Console
2. Haz clic en "APIs y servicios" en el menú izquierdo
3. Haz clic en "HABILITAR APIS Y SERVICIOS"
4. Busca **"Google+ API"** (o "Google Identity Service")
5. Haz clic en el resultado y luego en "HABILITAR"

## Paso 3: Crear Credenciales OAuth

1. En el menú izquierdo, haz clic en **"Credenciales"**
2. Haz clic en el botón **"+ CREAR CREDENCIALES"**
3. Selecciona **"ID de cliente OAuth"**
4. Puede que te pida configurar la pantalla de consentimiento primero:
   - Selecciona **"Externo"** como tipo de usuario
   - Haz clic en **"CREAR"**
   - Rellena el formulario:
     - **Nombre de la app**: DaniShop
     - **Email de contacto del usuario**: tu@email.com
     - **Email de contacto del desarrollador**: tu@email.com
   - Haz clic en "GUARDAR Y CONTINUAR"
   - En "Alcances", deja los valores por defecto y haz clic en "GUARDAR Y CONTINUAR"
   - En "Usuarios de prueba", haz clic en "GUARDAR Y CONTINUAR"
   - Revisa el resumen y haz clic en "VOLVER AL PANEL"

5. Ahora crea el ID de cliente:
   - Vuelve a "Credenciales"
   - Haz clic en **"+ CREAR CREDENCIALES"**
   - Selecciona **"ID de cliente OAuth"**
   - Selecciona **"Aplicación web"**
   - En la sección de "Orígenes de JavaScript autorizados", haz clic en **"+ AGREGAR URI"**
     - Agrega: `http://localhost`
   - En la sección de "URI de redirección autorizados", haz clic en **"+ AGREGAR URI"**
     - Agrega: `http://localhost/auth/google/callback`
   - Haz clic en **"CREAR"**

6. Se abrirá un modal con tus credenciales:
   - **Client ID**: Copia este valor
   - **Client Secret**: Copia este valor

## Paso 4: Configurar en tu aplicación Laravel

1. Abre el archivo `.env` en la raíz de tu proyecto (c:\laragon\www\DaniShop\.env)

2. Busca o agrega estas líneas al final:

```env
# Google OAuth Credentials
GOOGLE_CLIENT_ID=AQUI_VA_TU_CLIENT_ID
GOOGLE_CLIENT_SECRET=AQUI_VA_TU_CLIENT_SECRET
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

3. Reemplaza:
   - `AQUI_VA_TU_CLIENT_ID` con el Client ID que copiaste
   - `AQUI_VA_TU_CLIENT_SECRET` con el Client Secret que copiaste

## Ejemplo de valores en .env:

```env
# Google OAuth Credentials
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnopqrstuvwxyz.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abcdefghijklmnopqrstuv
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

## Paso 5: Guardar y Probar

1. Guarda el archivo `.env`
2. Ahora puedes usar el botón "Inicia sesión con Google" en la página de login
3. Se redirigirá a Google para autenticación
4. Después de autenticarse, el usuario se creará automáticamente como "Cliente"

## Nota Importante

- Cuando el usuario se registra con Google, **automáticamente obtiene el rol de "Cliente"**
- Para crear un usuario administrador, necesitarás actualizar el rol manualmente en la base de datos o crear un comando de Artisan

## Cambiar entre puerto local y producción

Si cambias el puerto o dominio más adelante:

1. Actualiza en Google Cloud Console:
   - Ve a "Credenciales"
   - Edita tu ID de cliente OAuth
   - Actualiza:
     - Orígenes de JavaScript autorizados
     - URI de redirección autorizados

2. Actualiza en tu archivo `.env`:
   - Actualiza `GOOGLE_REDIRECT_URI`

## Solución de Problemas

### Error: "Redirect URI mismatch"
- Asegúrate de que la URI en Google Cloud Console coincida exactamente con `GOOGLE_REDIRECT_URI` en `.env`

### Error: "Client ID invalid"
- Verifica que hayas copiado correctamente el Client ID en `.env`

### La API no está habilitada
- Ve a "APIs y servicios" → "Bibliotecas"
- Busca "Google+ API" o "Google Identity"
- Haz clic en ella y selecciona "HABILITAR"

## Seguridad

⚠️ **IMPORTANTE**: 
- Nunca compartas tu `GOOGLE_CLIENT_SECRET` públicamente
- No subas tu archivo `.env` a GitHub o repositorios públicos
- En producción, configura estas variables como variables de entorno del servidor

---

¿Necesitas ayuda? Contacta al equipo de soporte.
