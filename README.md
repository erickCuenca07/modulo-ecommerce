# Módulo Ecommerce

Módulo de comercio electrónico integrado en la aplicación Laravel. Incluye catálogo de productos, carrito, checkout con Stripe, área de usuario, autenticación (incluido login con Google y restablecimiento de contraseña), listas de deseos, reseñas y facturación en PDF.

---

## Funcionalidades principales

- **Catálogo**: categorías, productos, búsqueda, filtros por marca y precio
- **Carrito**: persistencia (Sanctum), métodos de envío, total con envío
- **Checkout**: pagos con Stripe (Checkout Session), webhooks
- **Usuario**: dashboard, datos personales, direcciones, pedidos, facturas PDF, cupones, lista de deseos
- **Autenticación**: registro, login, login con Google, restablecimiento de contraseña (email encolado)
- **Internacionalización**: español, inglés y alemán (vue-i18n + Laravel)
- **Reseñas**: valoraciones y comentarios en productos

---

## Stack tecnológico

### Frontend

| Tecnología | Uso |
|------------|-----|
| **Vue 3** | Componentes y páginas |
| **Inertia.js** | Enlace Laravel ↔ Vue (SPA híbrida) |
| **Pinia** | Estado global (auth, carrito, categorías, wishlist, notificaciones) |
| **Vue I18n** | Traducciones en el frontend (es, en, de) |
| **Vite** | Build y desarrollo (HMR, módulo Ecommerce) |
| **Tailwind CSS** | Estilos y diseño responsive |
| **Axios** | Peticiones HTTP (login, registro, forgot/reset password, etc.) |
| **Motion / GSAP** | Animaciones (modales, botones, transiciones) |
| **Swiper** | Carruseles (sliders, productos, categorías) |
| **Preline** | Componentes UI (acordeones, tabs, collapse) |
| **Vue3 Toastify** | Notificaciones toast |

### Backend (Laravel)

| Tecnología | Uso |
|------------|-----|
| **Laravel 12** | API, controladores, modelos, colas |
| **Inertia Laravel** | Servidor para Inertia (render de páginas Vue) |
| **Laravel Sanctum** | Autenticación SPA y API (sesiones + tokens) |
| **Laravel Socialite** | Login con Google |
| **Stripe (stripe-php)** | Pagos (Checkout Session, webhooks) |
| **Barryvdh DomPDF** | Generación de facturas en PDF |
| **Colas (Queue)** | Envío de emails (bienvenida, restablecer contraseña) |
| **nwidart/laravel-modules** | Estructura modular del proyecto |

### Estructura del módulo

```
Ecommerce/
├── Http/Controllers/     # Auth, Cart, Category, Order, Payment, Product, User, Wishlist, etc.
├── Jobs/                # SendWelcomeEmail, etc.
├── Listeners/           # CreateShipment, ReduceProductStock, SendOrderConfirmationEmail, etc.
├── Resources/
│   ├── js/
│   │   ├── Components/  # Navbar, ProductCard, AuthModal, Cart, Filters, etc.
│   │   ├── Composables/ # useTranslations, useProductTranslations, useCategoryTranslations, etc.
│   │   ├── Layouts/     # App.vue (Navbar + Footer + slot)
│   │   ├── Pages/       # Home, Category, Product, Cart, User/*, Payment/*, ResetPassword
│   │   ├── Stores/      # auth, cart, categories, notifications, wishlist (Pinia)
│   │   ├── lang/        # es.json, en.json, de.json (vue-i18n)
│   │   └── app.js       # Configuración Vue del módulo (i18n, etc.)
│   └── views/
├── Routes/
│   ├── web.php          # Rutas públicas y de usuario (Inertia)
│   └── api.php          # Rutas API (wishlist, cart, orders, etc.)
└── module.json
```

---

## Idiomas

El módulo utiliza **vue-i18n** en el frontend y las claves de **Laravel** (`resources/lang`) para mensajes del backend. Idiomas soportados:

- **es** – Español  
- **en** – Inglés  
- **de** – Alemán  

Los archivos de traducción del frontend están en `Resources/js/lang/` (es.json, en.json, de.json).

---

## Notas de desarrollo

- Las páginas Vue usan **Composition API** con `<script setup>`.
- La autenticación para la SPA se hace con **Sanctum** (sesión cookie).
- Los correos de restablecimiento de contraseña se envían mediante **cola** (`QueuedResetPassword`).
- La URL del enlace de restablecimiento se personaliza en `AppServiceProvider` para apuntar a la ruta SPA `/reset-password`.
