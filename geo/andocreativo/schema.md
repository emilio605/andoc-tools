# Schema (JSON-LD) para andocreativo.cl

Qué tiene hoy el sitio en la portada:
- Rank Math genera `Organization`, `WebSite` y `WebPage`.
- Hay un bloque propio con `ProfessionalService` y `FAQPage`.

Esto ya está bien. Lo que se corrige o se agrega:

1. **Logo.** Los dos bloques usan el logo viejo (`2024/02/Diseno-sin-titulo-4.png`), pero la web muestra `logo-andocreativo-recortado-1`. Cámbialo en **Rank Math → Ajustes de títulos y meta → SEO local → Logo** y usa el bloque 1 de abajo, que ya trae el logo nuevo.
2. **Bloque de la agencia más completo** (bloque 1): agrega año de fundación, fundador, servicios y temas. Reemplaza solo la parte `ProfessionalService` del bloque propio actual y deja el `FAQPage` tal como está.
3. **Schema `Service` en cada página de servicio** (bloques 2 al 7): hoy no existe.
4. **Caso de éxito** (bloque 8).

Cómo pegarlo: en Elementor, agrega un widget **HTML** al final de cada página y pega el bloque que corresponde, incluidas las etiquetas `<script>`. También sirve el plugin WPCode con un fragmento por página.

Revisión: después de publicar, prueba cada URL en https://search.google.com/test/rich-results y en https://validator.schema.org.

---

## 1. Agencia (portada, reemplaza el `ProfessionalService` actual)

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ProfessionalService",
  "@id": "https://andocreativo.cl/#organization",
  "name": "Ando Creativo",
  "url": "https://andocreativo.cl/",
  "description": "Agencia de marketing digital y performance para ecommerce en Santiago, Chile: Meta Ads, Google Ads, desarrollo y migración a Shopify, creación de contenido y email marketing, con foco en ventas y rentabilidad.",
  "logo": "https://andocreativo.cl/wp-content/uploads/ando-opt/logo-andocreativo-recortado-1-ac.webp",
  "image": "https://andocreativo.cl/wp-content/uploads/2026/10/ando-creativo-compartir.png",
  "telephone": "+56953959321",
  "email": "emilio@andocreativo.cl",
  "foundingDate": "2020",
  "founder": {
    "@type": "Person",
    "name": "Emilio López",
    "jobTitle": "Fundador y director"
  },
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Santiago",
    "addressRegion": "Región Metropolitana",
    "addressCountry": "CL"
  },
  "areaServed": { "@type": "Country", "name": "Chile" },
  "knowsAbout": [
    "Meta Ads",
    "Google Ads",
    "Marketing de performance",
    "Ecommerce",
    "Shopify",
    "Migración de WooCommerce a Shopify",
    "Email marketing",
    "CAC y ROAS"
  ],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Servicios de Ando Creativo",
    "itemListElement": [
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/paid-media/#service" } },
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/auditoria-de-anuncios/#service" } },
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/creacion-de-contenido/#service" } },
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/desarrollo-web/#service" } },
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/migracion-a-shopify/#service" } },
      { "@type": "Offer", "itemOffered": { "@id": "https://andocreativo.cl/email-marketing/#service" } }
    ]
  },
  "sameAs": [
    "https://www.instagram.com/andocreativo.cl/",
    "https://clutch.co/profile/ando-creativo",
    "https://www.sortlist.com/agency/ando-creativo",
    "https://partnerpage.omnisend.com/agencies/ando-creativo"
  ]
}
</script>
```

> Si tienes LinkedIn, Facebook o TikTok de la agencia, agrégalos a `sameAs`.

---

## 2. /paid-media/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/paid-media/#service",
  "name": "Paid Media: Meta Ads y Google Ads para ecommerce",
  "serviceType": "Gestión de publicidad digital",
  "url": "https://andocreativo.cl/paid-media/",
  "description": "Gestión de campañas en Meta Ads y Google Ads para ecommerce, marcas y servicios, con el objetivo de que cada venta cueste menos de lo que deja. Incluye cálculo del CAC máximo desde el margen, remarketing, Search, Shopping y Performance Max, revisión del checkout y reportes. Inversión publicitaria recomendada desde $500.000 CLP al mes, aparte del fee.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 3. /auditoria-de-anuncios/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/auditoria-de-anuncios/#service",
  "name": "Auditoría de anuncios en Meta Ads y Google Ads",
  "serviceType": "Auditoría de publicidad digital",
  "url": "https://andocreativo.cl/auditoria-de-anuncios/",
  "description": "Revisión de campañas, medición, web y ventas reales para marcas que invierten en Meta o Google y tienen un costo por venta alto o quieren una segunda opinión. Entrega un informe priorizado por impacto y un plan de acción concreto.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 4. /creacion-de-contenido/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/creacion-de-contenido/#service",
  "name": "Creación de contenido para anuncios y redes sociales",
  "serviceType": "Producción de contenido publicitario",
  "url": "https://andocreativo.cl/creacion-de-contenido/",
  "description": "Producción mensual de contenido orientado a vender: gráficas con llamado a la acción, anuncios de beneficios, videos cortos de 15 a 20 segundos, fotos reales retocadas y guía para salir en cámara, para anuncios, redes y email.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 5. /desarrollo-web/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/desarrollo-web/#service",
  "name": "Desarrollo de tiendas Shopify y sitios web para ecommerce",
  "serviceType": "Desarrollo web ecommerce",
  "url": "https://andocreativo.cl/desarrollo-web/",
  "description": "Diseño y desarrollo de tiendas Shopify y sitios web (también WordPress) con catálogo, pagos, envíos, fichas de producto, reseñas, checkout probado y navegación simple, pensados para convertir antes o después de invertir en anuncios.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 6. /migracion-a-shopify/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/migracion-a-shopify/#service",
  "name": "Migración de WooCommerce a Shopify",
  "serviceType": "Migración de tienda online",
  "url": "https://andocreativo.cl/migracion-a-shopify/",
  "description": "Migración de tiendas desde WooCommerce u otras plataformas a Shopify, incluyendo productos, descripciones, imágenes, variantes, SKU, stock, precios, categorías y SEO, con revisión producto por producto, configuración y compra de prueba.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 7. /email-marketing/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "@id": "https://andocreativo.cl/email-marketing/#service",
  "name": "Email marketing para ecommerce",
  "serviceType": "Email marketing",
  "url": "https://andocreativo.cl/email-marketing/",
  "description": "Configuración de flujos automáticos (bienvenida, carrito abandonado, venta cruzada y recompra, reactivación) y campañas semanales para tiendas online, incluida la validación del dominio de envío.",
  "provider": { "@id": "https://andocreativo.cl/#organization" },
  "areaServed": { "@type": "Country", "name": "Chile" }
}
</script>
```

## 8. /caso-lenceria-ecommerce-chile/

```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "Caso de éxito: ecommerce de lencería en Chile escala ventas sin perder margen",
  "url": "https://andocreativo.cl/caso-lenceria-ecommerce-chile/",
  "inLanguage": "es",
  "description": "Marca chilena de lencería que creció con Meta Ads y Google Ads midiendo contra ventas reales de Shopify: MER cercano a 11x, +9,8% de clientes nuevos, conversión de 2,35% a 2,45% y campañas dinámicas en Google con ROAS sobre 15x.",
  "author": { "@id": "https://andocreativo.cl/#organization" },
  "publisher": { "@id": "https://andocreativo.cl/#organization" },
  "about": [
    { "@id": "https://andocreativo.cl/paid-media/#service" }
  ]
}
</script>
```
