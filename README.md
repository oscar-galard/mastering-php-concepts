# 💳 Payment Clean Architecture (PHP + IoC)

Proyecto educativo que demuestra cómo estructurar un sistema de **pasarela de pagos** aplicando:
- **Clean Architecture**
- **Inyección de dependencias (DI)**
- **Contenedor IoC**
- **Interfaces, abstracción, herencia, polimorfismo y encapsulamiento**
- **Namespaces y PSR-4 autoloading**

---

## 🧱 Estructura de Capas

Domain
├── Contracts → Interfaces (contratos)
├── Entities → Entidades del dominio (modelos puros)

Application
└── Services → Casos de uso / lógica de aplicación

Infrastructure
├── Gateways → Implementaciones técnicas (PayPal, Stripe)
└── Providers → Contenedor de dependencias (IoC)

UI
└── index.php → Interfaz de usuario (HTML + PHP)

markdown
Copy code

---

## ⚙️ Flujo general

1. **index.php** recibe la solicitud del usuario.  
2. Se crea el **contenedor IoC** (`ServiceContainer::boot()`).  
3. El contenedor resuelve el `PaymentProcessor`,  
   inyectando automáticamente la pasarela seleccionada (`PayPal` o `Stripe`).  
4. El `PaymentProcessor` ejecuta la lógica:  
   `connect()` → `pay()` → `disconnect()`.  
5. La salida se muestra en la interfaz web.

---

## 💡 Conceptos implementados

| Concepto | Ejemplo |
|-----------|----------|
| **Interfaz** | `PaymentGateway` define el contrato para las pasarelas |
| **Clase abstracta** | `BaseGateway` ofrece comportamiento común |
| **Herencia** | `PayPalGateway` y `StripeGateway` heredan de `BaseGateway` |
| **Encapsulamiento** | Propiedades `protected` en `BaseGateway` |
| **Polimorfismo** | `PaymentProcessor` usa cualquier pasarela sin saber cuál |
| **Inyección de dependencias** | `PaymentProcessor` recibe `PaymentGateway` |
| **Contenedor IoC** | `ServiceContainer` crea e inyecta dependencias automáticamente |
| **Clean Architecture** | Separación clara entre dominio, aplicación, infraestructura y UI |

---

## 🚀 Ejecución local

```bash
composer dump-autoload
php -S localhost:8000 -t src/UI
Luego visita:

👉 http://localhost:8000

