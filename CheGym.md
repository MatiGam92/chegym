# CheGym

## Sistema de gestión y control para gimnasios y boxes de CrossFit

CheGym es una aplicación web orientada a la **gestión integral de gimnasios y boxes de CrossFit**, diseñada bajo un modelo SaaS multi-tenant.

El objetivo es centralizar la administración de gimnasios, socios, membresías, suscripciones y pagos, proporcionando diferentes niveles de acceso según el rol del usuario.

Actualmente el proyecto se encuentra en una **etapa de construcción de la arquitectura backend, modelo de datos, autenticación, roles, relaciones y lógica de dominio**. La construcción de las interfaces y paneles administrativos será la siguiente etapa.

---

# 1. Stack tecnológico

El proyecto está construido con:

- **Laravel**
- **PHP**
- **Livewire**
- **Tailwind CSS**
- **MySQL**
- **Blade**
- **Vite**
- **Laravel Eloquent ORM**
- **Laravel Factories & Seeders**
- **Enums nativos de PHP**

La aplicación será inicialmente una **aplicación web**.

---

# 2. Identidad del producto

### Nombre

**CheGym**

### Concepto

Plataforma de gestión y control para:

- Gimnasios
- Boxes de CrossFit
- Centros de entrenamiento

### Identidad visual definida

La interfaz utilizará principalmente:

- Gris
- Naranja

Se busca una estética moderna, limpia y profesional, orientada al sector fitness.

---

# 3. Modelo de negocio

CheGym funciona conceptualmente como un **SaaS multi-tenant**.

Esto significa que CheGym es la plataforma central y diferentes gimnasios/boxes utilizan la misma aplicación, pero cada gimnasio posee su propio espacio aislado.

La estructura general es:

```text
CheGym
│
├── Super Admin
│
├── Gimnasio A
│   ├── Admin Gimnasio
│   ├── Socios
│   ├── Membresías
│   └── Pagos
│
├── Gimnasio B
│   ├── Admin Gimnasio
│   ├── Socios
│   ├── Membresías
│   └── Pagos
│
└── Gimnasio C
    ├── Admin Gimnasio
    ├── Socios
    ├── Membresías
    └── Pagos
```

Un gimnasio **no puede acceder ni visualizar la información administrativa de otro gimnasio**.

El aislamiento se basa principalmente en la relación:

```text
User
 └── gimnasio_id
       ↓
    Gimnasio
```

Por lo tanto, las operaciones del panel de un gimnasio deberán estar limitadas al `gimnasio_id` asociado al usuario autenticado.

---

# 4. Jerarquía de roles

La jerarquía definitiva establecida es:

```text
CheGym
└── super_admin
      │
      └── admin_gimnasio
             │
             └── socio
```

Se definieron tres roles:

```text
super_admin
admin_gimnasio
socio
```

## Super Admin

Pertenece a CheGym y administra la plataforma completa.

Entre sus responsabilidades estarán:

- Administrar gimnasios/boxes registrados.
- Ver gimnasios suscritos a CheGym.
- Ver estado de las suscripciones de los gimnasios.
- Gestionar planes comerciales de CheGym.
- Gestionar leads/consultas realizadas por gimnasios.
- Supervisar la plataforma.

El Super Admin **no pertenece a ningún gimnasio**, por lo que su `gimnasio_id` debe ser `null`.

---

## Admin Gimnasio

Es el administrador/recepcionista de un gimnasio o box.

No existe un rol separado de "recepcionista".

El rol definitivo es:

```text
admin_gimnasio
```

Este usuario pertenece a un único gimnasio mediante:

```text
users.gimnasio_id
```

Será responsable de administrar:

- Socios.
- Membresías.
- Suscripciones de socios.
- Pagos.
- Información del gimnasio.
- Operaciones propias del gimnasio.

Un `admin_gimnasio` no debe poder acceder a información perteneciente a otros gimnasios.

---

## Socio

Los socios **sí tienen autenticación**.

Inicialmente se había considerado eliminar la autenticación de socios, pero esta decisión fue descartada porque el socio necesita acceder a funcionalidades propias.

El socio tendrá un panel independiente desde el cual podrá:

- Ver su membresía actual.
- Ver el tiempo restante de su membresía.
- Consultar su fecha de vencimiento.
- Recibir notificaciones cuando su membresía esté próxima a vencer.
- Consultar información relacionada con sus pagos.
- Renovar/comprar una nueva membresía.
- Realizar eventualmente el pago online.

El socio no tendrá acceso al panel administrativo del gimnasio.

---

# 5. Modelo de usuarios

La tabla `users` contiene la información de autenticación.

Su estructura conceptual es:

```text
users
├── id
├── role_id
├── gimnasio_id
├── name
├── email
├── password
├── email_verified_at
├── remember_token
└── timestamps
```

Las relaciones principales son:

```text
User
 ├── Role
 ├── Gimnasio
 └── Socio
```

El usuario determina el acceso mediante su rol.

---

# 6. Enum `RoleSlug`

Se creó:

```text
app/Enums/RoleSlug.php
```

Con los siguientes valores:

```php
enum RoleSlug: string
{
    case Super_Admin = 'super_admin';
    case Admin_Gimnasio = 'admin_gimnasio';
    case Socio = 'socio';
}
```

El Enum permite centralizar los identificadores de roles y evitar utilizar strings arbitrarios en toda la aplicación.

También posee un método `label()` para obtener la representación legible del rol.

---

# 7. Modelo `Role`

Modelo:

```text
app/Models/Role.php
```

Representa los roles disponibles en el sistema.

Relación:

```text
Role
 └── hasMany(User)
```

Los roles son creados mediante `RoleSeeder`.

Actualmente los roles esperados son:

```text
super_admin
admin_gimnasio
socio
```

---

# 8. Modelo `Gimnasio`

Modelo:

```text
app/Models/Gimnasio.php
```

Representa cada gimnasio o box registrado dentro de CheGym.

Actualmente contiene información como:

```text
nombre
slug
descripcion
logo
direccion
telefono
email_contacto
redes_sociales
estado
```

También posee relaciones con:

```text
Gimnasio
├── suscripciones
├── suscripcionActiva
├── configuracionPago
└── membresias
```

Además posee:

```php
puedeOperar()
```

que permite determinar si el gimnasio se encuentra habilitado para operar.

---

# 9. Estado de los gimnasios

Se creó:

```text
app/Enums/EstadoGimnasio.php
```

Estados definidos:

```text
pendiente
aprobado
rechazado
suspendido
```

Labels:

```text
Pendiente de aprobación
Aprobado
Rechazado
Suspendido
```

La factory utiliza actualmente:

```text
EstadoGimnasio::Aprobado
```

como estado por defecto para los datos de demostración.

---

# 10. Modelo `Socio`

Modelo:

```text
app/Models/Socio.php
```

Representa al cliente de un gimnasio.

El socio mantiene una relación con un usuario autenticado:

```text
Socio
 └── belongsTo(User)
```

Esto permite que cada socio tenga credenciales propias para ingresar a CheGym.

Información actualmente contemplada:

```text
user_id
foto
documento
fecha_nacimiento
telefono
direccion
estado
fecha_alta
```

Relaciones:

```text
Socio
├── User
└── Suscripciones
```

---

# 11. Membresías

Modelo:

```text
app/Models/Membresia.php
```

Las membresías son creadas y administradas por cada gimnasio.

Una membresía pertenece a un gimnasio:

```text
Gimnasio
 └── hasMany(Membresia)
```

Una membresía puede tener múltiples suscripciones de socios:

```text
Membresia
 └── hasMany(SuscripcionSocio)
```

Datos definidos:

```text
gimnasio_id
nombre
precio
duracion_dias
beneficios
activo
```

Ejemplos contemplados en los datos de prueba:

```text
Mensual
Trimestral
Anual
```

---

# 12. Suscripciones de socios

Modelo:

```text
app/Models/SuscripcionSocio.php
```

Representa la contratación de una membresía por parte de un socio.

Relaciones:

```text
SuscripcionSocio
├── belongsTo(Socio)
├── belongsTo(Membresia)
└── hasMany(Pago)
```

Datos principales:

```text
socio_id
membresia_id
estado
fecha_inicio
fecha_vencimiento
```

También existe el método:

```php
porcentajeRestante()
```

para calcular el porcentaje de tiempo restante de la suscripción.

La lógica futura del dashboard del socio podrá utilizar este porcentaje para mostrar visualmente el estado de su membresía.

---

# 13. Estado de suscripciones

Se creó:

```text
app/Enums/EstadoSuscripcion.php
```

Estados definidos:

```text
pendiente_pago
activa
vencida
cancelada
```

También existe:

```php
estaVigente()
```

para determinar si la suscripción se encuentra en estado activo.

La lógica de `suscripcionActiva()` deberá considerar no solamente el estado, sino también las fechas de vigencia.

Conceptualmente:

```text
estado = activa
AND
fecha_inicio <= hoy
AND
fecha_vencimiento >= hoy
```

Esto evita considerar activa una suscripción cuyo período ya terminó.

---

# 14. Pagos de socios

Modelo:

```text
app/Models/Pago.php
```

Cada pago pertenece a una suscripción de socio.

Relación:

```text
Pago
 └── belongsTo(SuscripcionSocio)
```

La tabla contiene:

```text
suscripcion_socio_id
monto
estado
proveedor
referencia_pago
fecha_pago
```

El diseño contempla proveedores de pago como:

```text
Mercado Pago
Stripe
```

aunque la integración real con estos proveedores todavía no forma parte de lo implementado.

---

# 15. Planes comerciales de CheGym

Modelo:

```text
app/Models/PlanChegym.php
```

Representa los planes que CheGym comercializa a los gimnasios.

No debe confundirse con las membresías de los socios.

Existen dos conceptos independientes:

```text
PLAN CHEGYM
    ↓
Gimnasio paga a CheGym

MEMBRESÍA
    ↓
Socio paga al Gimnasio
```

Los planes contienen:

```text
nombre
slug
precio
duracion_dias
beneficios
activo
```

Relación:

```text
PlanChegym
 └── hasMany(SuscripcionGimnasio)
```

---

# 16. Suscripciones de gimnasios

Modelo:

```text
app/Models/SuscripcionGimnasio.php
```

Representa la suscripción de un gimnasio a CheGym.

Relaciones:

```text
SuscripcionGimnasio
├── belongsTo(Gimnasio)
└── belongsTo(PlanChegym)
```

Información:

```text
gimnasio_id
plan_chegym_id
estado
fecha_inicio
fecha_vencimiento
proveedor_pago
referencia_pago
```

Esto permite diferenciar claramente:

```text
Gimnasio → paga a CheGym
Socio → paga al Gimnasio
```

---

# 17. Configuración de pagos del gimnasio

Existe el modelo:

```text
ConfiguracionPagoGimnasio
```

y su correspondiente migración.

La relación definida en `Gimnasio` es:

```text
Gimnasio
 └── hasOne(ConfiguracionPagoGimnasio)
```

Esta estructura está pensada para almacenar la configuración necesaria para que cada gimnasio pueda gestionar sus pagos.

La implementación completa de la integración de pagos todavía queda pendiente.

---

# 18. Relaciones principales

El modelo de datos actual puede resumirse así:

```text
Role
 │
 └── Users
      │
      ├── Gimnasio
      │    │
      │    ├── Membresias
      │    │      │
      │    │      └── SuscripcionesSocio
      │    │             │
      │    │             └── Pagos
      │    │
      │    ├── SuscripcionesGimnasio
      │    │      │
      │    │      └── PlanChegym
      │    │
      │    └── ConfiguracionPago
      │
      └── Socio
           │
           └── SuscripcionesSocio
```

---

# 19. Migraciones existentes

Actualmente las migraciones relacionadas con el dominio están organizadas en este orden:

```text
create_roles_table
create_gimnasios_table
add_role_and_gimnasio_to_users_table
create_socios_table
create_planes_chegym_table
create_suscripciones_gimnasio_table
create_configuracion_pago_gimnasios_table
create_membresias_table
create_suscripciones_socios_table
create_pagos_table
```

El orden respeta las dependencias principales entre las tablas.

---

# 20. Factories

Se crearon factories para generar datos de prueba:

```text
GimnasioFactory
MembresiaFactory
PagoFactory
PlanChegymFactory
SocioFactory
SuscripcionGimnasioFactory
SuscripcionSocioFactory
UserFactory
```

La intención es poder construir escenarios de demostración y testing sin introducir manualmente los datos.

---

# 21. Seeders

Actualmente existen:

```text
DatabaseSeeder
RoleSeeder
DemoSeeder
```

### `RoleSeeder`

Genera los roles utilizando directamente:

```text
RoleSlug::cases()
```

Esto evita duplicar manualmente los valores de los roles.

### `DemoSeeder`

Está planteado para generar un escenario completo de demostración compuesto por:

```text
Super Admin
Plan CheGym
Gimnasios
Administradores de gimnasios
Suscripciones de gimnasios
Membresías
Socios
Suscripciones de socios
Pagos
```

El seeder todavía requiere una última limpieza/adaptación para reflejar completamente la arquitectura definitiva de roles.

---

# 22. Autenticación

La aplicación contempla tres tipos de usuarios autenticados:

```text
Super Admin
Admin Gimnasio
Socio
```

Cada uno tendrá un área diferente de la aplicación.

La autorización deberá impedir que:

- Un socio acceda al panel administrativo.
- Un admin de gimnasio acceda al panel de otro gimnasio.
- Un admin de gimnasio acceda al panel del Super Admin.
- Un usuario pueda manipular manualmente el `gimnasio_id` para acceder a información de otro tenant.

La seguridad del aislamiento por gimnasio es un requisito fundamental del sistema.

---

# 23. Portal del socio

El portal del socio tendrá como objetivo ofrecer una experiencia sencilla.

Funcionalidades previstas:

- Inicio/dashboard.
- Datos personales.
- Membresía actual.
- Fecha de vencimiento.
- Días restantes.
- Porcentaje restante.
- Historial de pagos.
- Notificaciones.
- Renovación de membresía.
- Compra de una nueva membresía.
- Pago online.

El socio solamente deberá acceder a **sus propios datos**.

---

# 24. Panel del gimnasio

El panel administrativo de cada gimnasio deberá permitir:

- Dashboard.
- Gestión de socios.
- Alta y baja de socios.
- Edición de información de socios.
- Gestión de membresías.
- Activación/desactivación de membresías.
- Gestión de suscripciones.
- Control de vencimientos.
- Gestión de pagos.
- Configuración del gimnasio.
- Configuración de medios de pago.
- Información general del negocio.

Todo el panel estará limitado al gimnasio asociado al usuario autenticado.

---

# 25. Panel Super Admin

El panel de CheGym tendrá una perspectiva global de la plataforma.

Entre las funcionalidades previstas:

### Gimnasios

- Listado de gimnasios.
- Estado de cada gimnasio.
- Aprobación/rechazo.
- Suspensión.
- Consulta de información.
- Consulta de suscripción actual.

### Suscripciones

- Plan contratado.
- Estado.
- Fecha de inicio.
- Fecha de vencimiento.
- Historial.

### Planes CheGym

- Crear planes.
- Editar planes.
- Activar/desactivar planes.
- Configurar precios.
- Configurar beneficios.

### Leads

Se contempla una sección específica para las consultas realizadas por potenciales gimnasios interesados en utilizar CheGym.

---

# 26. Landing pública

Antes de ingresar a cualquiera de los paneles, CheGym contará con una página pública de presentación.

La landing tendrá como objetivo:

- Presentar CheGym.
- Explicar sus funcionalidades.
- Mostrar beneficios.
- Mostrar demostraciones.
- Presentar planes/ofertas.
- Captar gimnasios interesados.
- Permitir iniciar sesión.
- Permitir registrarse.

El diseño deberá mantener la identidad visual:

```text
Gris + Naranja
```

---

# 27. Comunicación y notificaciones

Se definió como funcionalidad del producto la comunicación mediante:

- Notificaciones dentro de la aplicación.
- Correo electrónico.
- WhatsApp.

Uno de los casos principales será el aviso automático al socio cuando su membresía esté próxima a vencer.

Ejemplo conceptual:

```text
7 días restantes
      ↓
Notificación

3 días restantes
      ↓
Notificación

Membresía vencida
      ↓
Notificación
```

La implementación de automatizaciones y canales externos todavía está pendiente.

---

# 28. Pasarela de pagos

La aplicación contempla dos contextos de pago:

### Gimnasio → CheGym

Pago de la suscripción SaaS.

```text
Gimnasio
   ↓
Plan CheGym
   ↓
Pago
```

### Socio → Gimnasio

Pago o renovación de una membresía.

```text
Socio
   ↓
Membresía
   ↓
Pago
```

Se contempla la utilización de proveedores como Mercado Pago y/o Stripe.

La integración real de las APIs de pago todavía está pendiente.

---

# 29. Arquitectura multi-tenant

CheGym utilizará un enfoque de aislamiento lógico por `gimnasio_id`.

Ejemplo:

```text
Usuario A
gimnasio_id = 1

Usuario B
gimnasio_id = 2
```

El usuario A solamente puede trabajar con:

```text
gimnasio_id = 1
```

y el usuario B solamente con:

```text
gimnasio_id = 2
```

Esto deberá respetarse en:

- Consultas Eloquent.
- Policies.
- Middleware.
- Componentes Livewire.
- Controladores.
- Acciones de escritura.
- Rutas.
- Validaciones.

Nunca se deberá confiar únicamente en un ID enviado desde el frontend.

---

# 30. Livewire

La aplicación utilizará Livewire para construir la interfaz dinámica sin necesidad de desarrollar una SPA completa.

Se habían creado inicialmente componentes separados para:

```text
Gimnasio
Socio
```

pero la arquitectura de componentes todavía no está completamente definida.

La recomendación actual es no construir una estructura artificial de "tres Livewire principales", sino organizar los componentes según **funcionalidades y módulos del sistema**.

Por ejemplo:

```text
SuperAdmin/
├── Dashboard
├── Gimnasios
├── Suscripciones
├── Planes
└── Leads

Gimnasio/
├── Dashboard
├── Socios
├── Membresias
├── Suscripciones
├── Pagos
└── Configuracion

Socio/
├── Dashboard
├── Membresia
├── Pagos
├── Notificaciones
└── Perfil
```

La estructura definitiva de componentes se decidirá durante la construcción de la UI.

---

# 31. Estado actual del proyecto

### Backend / dominio

```text
████████████████████░░░░  ~80%
```

La estructura fundamental del dominio ya está definida.

Se encuentran desarrollados o definidos:

- Modelos.
- Relaciones Eloquent.
- Migraciones.
- Enums.
- Roles.
- Factories.
- Seeders.
- Estructura de usuarios.
- Arquitectura multi-tenant.
- Concepto de suscripciones.
- Concepto de membresías.
- Concepto de pagos.

### Frontend / UI

```text
░░░░░░░░░░░░░░░░░░░░░░░░  0%
```

Todavía no se comenzó formalmente la construcción de:

- Dashboard Super Admin.
- Dashboard Gimnasio.
- Dashboard Socio.
- Componentes Livewire definitivos.
- Sidebar.
- Navbar.
- Tablas.
- Formularios.
- Cards.
- Modales.
- Sistema visual completo.

---

# 32. Próxima etapa

Antes de desarrollar funcionalidades avanzadas, se deberá terminar de validar y limpiar la capa de datos.

Orden recomendado:

```text
1. Finalizar factories
        ↓
2. Finalizar seeders
        ↓
3. Ejecutar migrate:fresh --seed
        ↓
4. Verificar datos y relaciones
        ↓
5. Verificar autenticación
        ↓
6. Implementar autorización
        ↓
7. Implementar aislamiento multi-tenant
        ↓
8. Construir layout general
        ↓
9. Panel Super Admin
        ↓
10. Panel Admin Gimnasio
        ↓
11. Portal Socio
        ↓
12. Notificaciones
        ↓
13. Pasarela de pagos
        ↓
14. Landing pública
        ↓
15. Testing
        ↓
16. Deployment
```

---

# 33. Decisiones de arquitectura importantes

Estas decisiones deben considerarse parte de la arquitectura oficial del proyecto:

### Roles

```text
super_admin
admin_gimnasio
socio
```

No se utilizarán roles separados para:

```text
recepcionista
cliente
```

El administrador/recepcionista del gimnasio utiliza:

```text
admin_gimnasio
```

---

### Socios autenticados

Los socios **sí son usuarios autenticados**.

Esto es necesario para:

- Consultar membresías.
- Ver vencimientos.
- Recibir notificaciones.
- Consultar pagos.
- Renovar membresías.
- Realizar pagos.

---

### Gimnasios aislados

Cada gimnasio constituye un tenant lógico.

Un gimnasio nunca debe poder acceder a los datos administrativos de otro.

---

### Dos niveles de suscripción

Existen dos conceptos diferentes:

```text
SuscripcionGimnasio
    Gimnasio → CheGym

SuscripcionSocio
    Socio → Gimnasio
```

No deben mezclarse.

---

### Dos niveles de producto

```text
CheGym SaaS
      ↓
Gimnasios / Boxes
      ↓
Socios
```

CheGym administra a los gimnasios y cada gimnasio administra a sus propios socios.

---

# 34. Estado resumido

Actualmente CheGym ya cuenta con la base conceptual y técnica necesaria para comenzar la construcción de la interfaz.

```text
                    CHEGYM
                       │
          ┌────────────┴────────────┐
          │                         │
     SUPER ADMIN              GIMNASIOS
          │                         │
     ┌────┴────┐              ┌────┴────┐
     │         │              │         │
  Planes     Leads          Admin     Socios
                            Gimnasio     │
                                         │
                                   Membresías
                                         │
                                   Suscripciones
                                         │
                                       Pagos
```

El siguiente objetivo es **consolidar la capa backend y comenzar la construcción de los paneles mediante Livewire + Tailwind**, manteniendo desde el primer componente las reglas de autorización y aislamiento multi-tenant.

> **Importante:** antes de avanzar con la UI definitiva, se recomienda ejecutar y validar los seeders sobre una base limpia y corregir cualquier inconsistencia restante en factories, roles y relaciones.