<?php
/**
 * Plugin Name: Ando Creativo – Visibilidad en IA (GEO)
 * Description: Sirve un llms.txt escrito a mano, completa el schema de la agencia que genera Rank Math y agrega schema Service / Article a las páginas de servicio y al caso de éxito. Para desactivarlo, borra este archivo.
 * Version: 1.0.0
 * Author: Ando Creativo
 *
 * Instalación: subir este archivo a wp-content/mu-plugins/ (crear la carpeta si no existe).
 * Se activa solo; no aparece en la lista normal de plugins sino en "Imprescindibles" (Must-Use).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- 1. llms.txt ---------- */

function andoc_geo_llms_txt() {
	return <<<'LLMSTXT'
# Ando Creativo

> Agencia de marketing digital y performance para ecommerce, con base en Santiago de Chile. Desde 2020 ayuda a marcas y tiendas online, desde las que recién parten hasta las que ya venden y quieren escalar, a vender más sin perder rentabilidad. Gestiona Meta Ads y Google Ads, crea contenido para anuncios, desarrolla y migra tiendas Shopify y hace email marketing. Fundador y director: Emilio López.

## Datos clave

- Ubicación: Santiago, Chile. Atiende a marcas en todo Chile.
- Especialidad: ecommerce y performance (ventas y rentabilidad, no solo alcance).
- Forma de trabajo: fee mensual fijo según servicios y canales, mes a mes y sin permanencia. Se cotiza después de una primera reunión.
- Inversión en publicidad recomendada: desde $500.000 CLP al mes, aparte del fee.
- Las cuentas publicitarias (Meta, Google) y los datos quedan siempre a nombre del cliente.
- Método en cinco etapas: Auditar, Planificar, Implementar, Optimizar, Medir y escalar.
- Más de 20 marcas activas y más de 40 ecommerce acompañados en su crecimiento.
- Algunas marcas con las que ha trabajado: Sheraton, Hotel Casa Zapallar, Coolbet, Macron, Reusch, Molten, Mitre, Sportway, Noa Joyas, Full Figure, Turkuaz, Cassiopea, Cabrón Taquería.
- Herramientas: Shopify, Omnisend, Revie, Manychat. Perfil de agencia partner en Omnisend.
- Contacto: WhatsApp +56 9 5395 9321 · emilio@andocreativo.cl · https://andocreativo.cl/

## Servicios

- [Paid Media (Meta Ads y Google Ads)](https://andocreativo.cl/paid-media/): campañas para ecommerce, marcas y servicios con el objetivo de que cada venta cueste menos de lo que deja. Incluye cálculo del CAC máximo a partir del margen, remarketing, Search, Shopping y Performance Max, revisión del checkout y reportes.
- [Auditoría de anuncios](https://andocreativo.cl/auditoria-de-anuncios/): revisión de campañas, medición, web y ventas reales para marcas con un costo por venta alto o que quieren una segunda opinión. Entrega un informe priorizado por impacto y un plan de acción.
- [Creación de contenido](https://andocreativo.cl/creacion-de-contenido/): gráficas y videos cortos (15–20 segundos) para anuncios, redes y email, fotos reales retocadas y guía para salir en cámara.
- [Desarrollo web](https://andocreativo.cl/desarrollo-web/): tiendas Shopify y sitios web (también WordPress) con catálogo, pagos, envíos, fichas de producto, reseñas y checkout probado, pensados para convertir.
- [Migración a Shopify](https://andocreativo.cl/migracion-a-shopify/): migración desde WooCommerce u otras plataformas con productos, variantes, SKU, stock, precios, categorías y SEO, revisando producto por producto y con compra de prueba.
- [Email marketing](https://andocreativo.cl/email-marketing/): flujos automáticos (bienvenida, carrito abandonado, recompra, reactivación) y campañas semanales para ecommerce, incluida la validación del dominio de envío.

## Casos de éxito

- [Ecommerce de lencería en Chile](https://andocreativo.cl/caso-lenceria-ecommerce-chile/): escalar ventas sin perder margen. Con Meta Ads (prospección, catálogo dinámico y remarketing) y Google Ads (Shopping y dinámicas), midiendo contra ventas reales de Shopify, llegó a un MER cercano a 11x, +9,8% de clientes nuevos, una conversión de 2,35% a 2,45% y campañas dinámicas en Google con ROAS sobre 15x.

## Sobre la agencia

- [Nosotros](https://andocreativo.cl/nosotros/): quiénes somos, cómo trabajamos y resultados.
- [Tu Número de Oro](https://andocreativo.cl/tu-numero-de-oro/): ebook de 76 páginas sobre cuánto pagar por cada venta en Meta Ads, con una planilla calculadora de CAC y ROAS.

## Guías (blog)

- [¿Cuánto cuesta una agencia de marketing digital en Chile?](https://andocreativo.cl/blog/cuanto-cuesta-una-agencia-de-marketing-digital-en-chile/)
- [Cómo elegir una agencia de Meta Ads](https://andocreativo.cl/blog/como-elegir-una-agencia-de-meta-ads/)
- [¿Cuánto cuesta Google Ads en Chile?](https://andocreativo.cl/blog/cuanto-cuesta-google-ads-en-chile/)
- [Meta Ads o Google Ads para ecommerce](https://andocreativo.cl/blog/meta-ads-o-google-ads-para-ecommerce/)
- [Google Ads para ecommerce](https://andocreativo.cl/blog/google-ads-para-ecommerce/)
- [¿Cuánto invertir en publicidad para un ecommerce?](https://andocreativo.cl/blog/cuanto-invertir-en-publicidad-ecommerce/)
- [Cómo calcular tu CAC máximo](https://andocreativo.cl/blog/como-calcular-tu-cac-maximo/)
- [ROAS de equilibrio en Meta Ads](https://andocreativo.cl/blog/roas-de-equilibrio-meta-ads/)
- [Por qué tus ventas no aparecen en Meta Ads](https://andocreativo.cl/blog/ventas-no-aparecen-en-meta-ads/)
- [Migrar de WooCommerce a Shopify](https://andocreativo.cl/blog/migrar-de-woocommerce-a-shopify/)
- [Email marketing para tiendas online](https://andocreativo.cl/blog/email-marketing-para-tiendas-online/)
- [WhatsApp marketing para tiendas online](https://andocreativo.cl/blog/whatsapp-marketing-tiendas-online/)
- [AEO y GEO en Chile: cuánto cuesta](https://andocreativo.cl/blog/aeo-geo-chile-cuanto-cuesta/)
- [Aparecer en la búsqueda de tu competencia con Google Ads](https://andocreativo.cl/blog/aparecer-busqueda-competencia-google-ads/)
- [Cómo subir el ticket promedio de tu tienda online](https://andocreativo.cl/blog/subir-ticket-promedio-tienda-online/)

## Opcional

- [Campañas de Black Friday y Cyber Monday](https://andocreativo.cl/blog/campanas-black-friday-cyber-monday/)
- [Checklist Black Friday para tienda online](https://andocreativo.cl/blog/checklist-black-friday-tienda-online/)
- [Descuentos de Black Friday por categoría](https://andocreativo.cl/blog/descuentos-black-friday-por-categoria/)
- [Regalo con compra en Black Friday](https://andocreativo.cl/blog/regalo-con-compra-black-friday/)
- [Sitemap XML](https://andocreativo.cl/sitemap_index.xml)
LLMSTXT;
}

// Se engancha antes que Rank Math para que /llms.txt muestre esta versión.
add_action( 'init', function () {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	if ( '/llms.txt' !== $path ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	echo andoc_geo_llms_txt() . "\n";
	exit;
}, 0 );

/* ---------- 2. Schema de la agencia (completa el nodo de Rank Math) ---------- */

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$extra = json_decode( <<<'JSON'
{"@type":"ProfessionalService","name":"Ando Creativo","url":"https://andocreativo.cl/","description":"Agencia de marketing digital y performance para ecommerce en Santiago, Chile: Meta Ads, Google Ads, desarrollo y migración a Shopify, creación de contenido y email marketing, con foco en ventas y rentabilidad.","logo":"https://andocreativo.cl/wp-content/uploads/ando-opt/logo-andocreativo-recortado-1-ac.webp","image":"https://andocreativo.cl/wp-content/uploads/2026/10/ando-creativo-compartir.png","telephone":"+56953959321","email":"emilio@andocreativo.cl","foundingDate":"2020","founder":{"@type":"Person","name":"Emilio López","jobTitle":"Fundador y director"},"address":{"@type":"PostalAddress","addressLocality":"Santiago","addressRegion":"Región Metropolitana","addressCountry":"CL"},"areaServed":{"@type":"Country","name":"Chile"},"knowsAbout":["Meta Ads","Google Ads","Marketing de performance","Ecommerce","Shopify","Migración de WooCommerce a Shopify","Email marketing","CAC y ROAS"],"hasOfferCatalog":{"@type":"OfferCatalog","name":"Servicios de Ando Creativo","itemListElement":[{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/paid-media/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/auditoria-de-anuncios/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/creacion-de-contenido/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/desarrollo-web/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/migracion-a-shopify/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/email-marketing/#service"}}]},"sameAs":["https://www.instagram.com/andocreativo.cl/","https://clutch.co/profile/ando-creativo","https://www.sortlist.com/agency/ando-creativo","https://partnerpage.omnisend.com/agencies/ando-creativo"]}
JSON, true );
	if ( ! is_array( $extra ) ) {
		return $data;
	}
	foreach ( $data as $key => $entity ) {
		if ( is_array( $entity ) && isset( $entity['@id'] ) && substr( $entity['@id'], -13 ) === '#organization' ) {
			// Reemplaza tipo, logo y demás campos por la versión completa.
			$data[ $key ] = array_merge( $entity, $extra );
		}
	}
	return $data;
}, 99 );

/* ---------- 3. Schema por página (servicios y caso de éxito) ---------- */

function andoc_geo_page_schema() {
	return array(
		"/paid-media/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/paid-media/#service","name":"Paid Media: Meta Ads y Google Ads para ecommerce","serviceType":"Gestión de publicidad digital","url":"https://andocreativo.cl/paid-media/","description":"Gestión de campañas en Meta Ads y Google Ads para ecommerce, marcas y servicios, con el objetivo de que cada venta cueste menos de lo que deja. Incluye cálculo del CAC máximo desde el margen, remarketing, Search, Shopping y Performance Max, revisión del checkout y reportes. Inversión publicitaria recomendada desde $500.000 CLP al mes, aparte del fee.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/auditoria-de-anuncios/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/auditoria-de-anuncios/#service","name":"Auditoría de anuncios en Meta Ads y Google Ads","serviceType":"Auditoría de publicidad digital","url":"https://andocreativo.cl/auditoria-de-anuncios/","description":"Revisión de campañas, medición, web y ventas reales para marcas que invierten en Meta o Google y tienen un costo por venta alto o quieren una segunda opinión. Entrega un informe priorizado por impacto y un plan de acción concreto.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/creacion-de-contenido/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/creacion-de-contenido/#service","name":"Creación de contenido para anuncios y redes sociales","serviceType":"Producción de contenido publicitario","url":"https://andocreativo.cl/creacion-de-contenido/","description":"Producción mensual de contenido orientado a vender: gráficas con llamado a la acción, anuncios de beneficios, videos cortos de 15 a 20 segundos, fotos reales retocadas y guía para salir en cámara, para anuncios, redes y email.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/desarrollo-web/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/desarrollo-web/#service","name":"Desarrollo de tiendas Shopify y sitios web para ecommerce","serviceType":"Desarrollo web ecommerce","url":"https://andocreativo.cl/desarrollo-web/","description":"Diseño y desarrollo de tiendas Shopify y sitios web (también WordPress) con catálogo, pagos, envíos, fichas de producto, reseñas, checkout probado y navegación simple, pensados para convertir antes o después de invertir en anuncios.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/migracion-a-shopify/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/migracion-a-shopify/#service","name":"Migración de WooCommerce a Shopify","serviceType":"Migración de tienda online","url":"https://andocreativo.cl/migracion-a-shopify/","description":"Migración de tiendas desde WooCommerce u otras plataformas a Shopify, incluyendo productos, descripciones, imágenes, variantes, SKU, stock, precios, categorías y SEO, con revisión producto por producto, configuración y compra de prueba.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/email-marketing/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/email-marketing/#service","name":"Email marketing para ecommerce","serviceType":"Email marketing","url":"https://andocreativo.cl/email-marketing/","description":"Configuración de flujos automáticos (bienvenida, carrito abandonado, venta cruzada y recompra, reactivación) y campañas semanales para tiendas online, incluida la validación del dominio de envío.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}
JSON,
		"/caso-lenceria-ecommerce-chile/" => <<<'JSON'
{"@context":"https://schema.org","@type":"Article","headline":"Caso de éxito: ecommerce de lencería en Chile escala ventas sin perder margen","url":"https://andocreativo.cl/caso-lenceria-ecommerce-chile/","inLanguage":"es","description":"Marca chilena de lencería que creció con Meta Ads y Google Ads midiendo contra ventas reales de Shopify: MER cercano a 11x, +9,8% de clientes nuevos, conversión de 2,35% a 2,45% y campañas dinámicas en Google con ROAS sobre 15x.","author":{"@id":"https://andocreativo.cl/#organization"},"publisher":{"@id":"https://andocreativo.cl/#organization"},"about":[{"@id":"https://andocreativo.cl/paid-media/#service"}]}
JSON,
	);
}

add_action( 'wp_head', function () {
	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$path = '/' . trim( (string) $path, '/' ) . '/';
	$map  = andoc_geo_page_schema();
	if ( isset( $map[ $path ] ) ) {
		echo "\n<script type=\"application/ld+json\">" . $map[ $path ] . "</script>\n";
	}
}, 99 );
