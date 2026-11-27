<?php
/**
 * Plugin Name: Ando Creativo - Visibilidad en IA (GEO)
 * Description: Sirve un llms.txt escrito a mano en /llms.txt, completa el schema de la agencia que genera Rank Math y agrega schema Service/Article a las paginas de servicio y al caso de exito. Para desactivarlo, borra este archivo.
 * Version: 1.1.0
 * Author: Ando Creativo
 * Requires PHP: 5.6
 *
 * Instalacion: subir este archivo a wp-content/mu-plugins/ (crear la carpeta si no existe).
 * Se activa solo. Aparece en Plugins > Imprescindibles (Must-Use).
 * Despues de subirlo, vaciar la cache del sitio (si hay plugin de cache o Cloudflare).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Ruta de la peticion actual, normalizada con / al inicio y al final. */
function andoc_geo_path() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	$path = (string) parse_url( $uri, PHP_URL_PATH );
	return '/' . trim( $path, '/' ) . '/';
}

/* ---------- 1. llms.txt ---------- */

function andoc_geo_llms_txt() {
	return '# Ando Creativo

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
- [Cómo elegir una agencia de Meta Ads en Chile: 8 preguntas antes de contratar](https://andocreativo.cl/blog/como-elegir-una-agencia-de-meta-ads/)
- [¿Cuánto cuesta Google Ads en Chile? Cómo saber cuánto invertir](https://andocreativo.cl/blog/cuanto-cuesta-google-ads-en-chile/)
- [Meta Ads o Google Ads: ¿dónde partir con tu ecommerce?](https://andocreativo.cl/blog/meta-ads-o-google-ads-para-ecommerce/)
- [Google Ads para ecommerce: qué campañas activar primero](https://andocreativo.cl/blog/google-ads-para-ecommerce/)
- [¿Cuánto invertir en publicidad si recién partes con tu tienda online?](https://andocreativo.cl/blog/cuanto-invertir-en-publicidad-ecommerce/)
- [Cómo calcular tu CAC máximo (y por qué es la métrica que manda)](https://andocreativo.cl/blog/como-calcular-tu-cac-maximo/)
- [ROAS de equilibrio: cuánto puedes pagar por venta en Meta Ads](https://andocreativo.cl/blog/roas-de-equilibrio-meta-ads/)
- ["Vendo todos los días, pero Meta Ads me marca cero ventas"](https://andocreativo.cl/blog/ventas-no-aparecen-en-meta-ads/)
- [Cómo migrar de WooCommerce a Shopify sin perder ventas](https://andocreativo.cl/blog/migrar-de-woocommerce-a-shopify/)
- [Email marketing para tiendas online: los flujos que venden solos](https://andocreativo.cl/blog/email-marketing-para-tiendas-online/)
- [WhatsApp marketing para tiendas online: cómo funciona, cuánto cuesta y cómo no quemar tu base](https://andocreativo.cl/blog/whatsapp-marketing-tiendas-online/)
- [AEO en Chile: qué es, qué incluye y cuánto cuesta implementarlo](https://andocreativo.cl/blog/aeo-geo-chile-cuanto-cuesta/)
- [Cómo aparecer cuando la gente busca a tu competencia en Google Ads](https://andocreativo.cl/blog/aparecer-busqueda-competencia-google-ads/)
- [Cómo subir el ticket promedio de tu tienda online (sin bajar los precios)](https://andocreativo.cl/blog/subir-ticket-promedio-tienda-online/)

## Opcional

- [Black Friday y Cyber Monday: por qué un anuncio de un solo día no funciona](https://andocreativo.cl/blog/campanas-black-friday-cyber-monday/)
- [Checklist Black Friday 2026 para tu tienda online](https://andocreativo.cl/blog/checklist-black-friday-tienda-online/)
- [Black Friday: descuento por categoría o descuento general, y cómo repartirlo según tu margen](https://andocreativo.cl/blog/descuentos-black-friday-por-categoria/)
- [Regalo con compra en Black Friday: cómo definir el monto sin matar el margen](https://andocreativo.cl/blog/regalo-con-compra-black-friday/)
- [Sitemap XML](https://andocreativo.cl/sitemap_index.xml)
';
}

// Prioridad 0 en init: responde antes que Rank Math.
add_action( 'init', function () {
	if ( '/llms.txt/' !== andoc_geo_path() ) {
		return;
	}
	if ( function_exists( 'status_header' ) ) {
		status_header( 200 );
	}
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo andoc_geo_llms_txt();
	exit;
}, 0 );

/* ---------- 2. Ficha de la agencia (completa el nodo Organization de Rank Math) ---------- */

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$extra = json_decode( '{"@type":"ProfessionalService","name":"Ando Creativo","url":"https://andocreativo.cl/","description":"Agencia de marketing digital y performance para ecommerce en Santiago, Chile: Meta Ads, Google Ads, desarrollo y migración a Shopify, creación de contenido y email marketing, con foco en ventas y rentabilidad.","logo":"https://andocreativo.cl/wp-content/uploads/ando-opt/logo-andocreativo-recortado-1-ac.webp","image":"https://andocreativo.cl/wp-content/uploads/2026/10/ando-creativo-compartir.png","telephone":"+56953959321","email":"emilio@andocreativo.cl","foundingDate":"2020","founder":{"@type":"Person","name":"Emilio López","jobTitle":"Fundador y director"},"address":{"@type":"PostalAddress","addressLocality":"Santiago","addressRegion":"Región Metropolitana","addressCountry":"CL"},"areaServed":{"@type":"Country","name":"Chile"},"knowsAbout":["Meta Ads","Google Ads","Marketing de performance","Ecommerce","Shopify","Migración de WooCommerce a Shopify","Email marketing","CAC y ROAS"],"hasOfferCatalog":{"@type":"OfferCatalog","name":"Servicios de Ando Creativo","itemListElement":[{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/paid-media/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/auditoria-de-anuncios/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/creacion-de-contenido/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/desarrollo-web/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/migracion-a-shopify/#service"}},{"@type":"Offer","itemOffered":{"@id":"https://andocreativo.cl/email-marketing/#service"}}]},"sameAs":["https://www.instagram.com/andocreativo.cl/","https://clutch.co/profile/ando-creativo","https://www.sortlist.com/agency/ando-creativo","https://partnerpage.omnisend.com/agencies/ando-creativo"]}', true );
	if ( ! is_array( $extra ) ) {
		return $data;
	}
	foreach ( $data as $key => $entity ) {
		if ( is_array( $entity ) && isset( $entity['@id'] ) && is_string( $entity['@id'] )
			&& substr( $entity['@id'], -strlen( '#organization' ) ) === '#organization' ) {
			$data[ $key ] = array_merge( $entity, $extra );
		}
	}
	return $data;
}, 99 );

/* ---------- 3. Schema por pagina (servicios y caso de exito) ---------- */

function andoc_geo_page_schema() {
	return array(
		'/paid-media/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/paid-media/#service","name":"Paid Media: Meta Ads y Google Ads para ecommerce","serviceType":"Gestión de publicidad digital","url":"https://andocreativo.cl/paid-media/","description":"Gestión de campañas en Meta Ads y Google Ads para ecommerce, marcas y servicios, con el objetivo de que cada venta cueste menos de lo que deja. Incluye cálculo del CAC máximo desde el margen, remarketing, Search, Shopping y Performance Max, revisión del checkout y reportes. Inversión publicitaria recomendada desde $500.000 CLP al mes, aparte del fee.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/auditoria-de-anuncios/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/auditoria-de-anuncios/#service","name":"Auditoría de anuncios en Meta Ads y Google Ads","serviceType":"Auditoría de publicidad digital","url":"https://andocreativo.cl/auditoria-de-anuncios/","description":"Revisión de campañas, medición, web y ventas reales para marcas que invierten en Meta o Google y tienen un costo por venta alto o quieren una segunda opinión. Entrega un informe priorizado por impacto y un plan de acción concreto.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/creacion-de-contenido/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/creacion-de-contenido/#service","name":"Creación de contenido para anuncios y redes sociales","serviceType":"Producción de contenido publicitario","url":"https://andocreativo.cl/creacion-de-contenido/","description":"Producción mensual de contenido orientado a vender: gráficas con llamado a la acción, anuncios de beneficios, videos cortos de 15 a 20 segundos, fotos reales retocadas y guía para salir en cámara, para anuncios, redes y email.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/desarrollo-web/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/desarrollo-web/#service","name":"Desarrollo de tiendas Shopify y sitios web para ecommerce","serviceType":"Desarrollo web ecommerce","url":"https://andocreativo.cl/desarrollo-web/","description":"Diseño y desarrollo de tiendas Shopify y sitios web (también WordPress) con catálogo, pagos, envíos, fichas de producto, reseñas, checkout probado y navegación simple, pensados para convertir antes o después de invertir en anuncios.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/migracion-a-shopify/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/migracion-a-shopify/#service","name":"Migración de WooCommerce a Shopify","serviceType":"Migración de tienda online","url":"https://andocreativo.cl/migracion-a-shopify/","description":"Migración de tiendas desde WooCommerce u otras plataformas a Shopify, incluyendo productos, descripciones, imágenes, variantes, SKU, stock, precios, categorías y SEO, con revisión producto por producto, configuración y compra de prueba.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/email-marketing/' => '{"@context":"https://schema.org","@type":"Service","@id":"https://andocreativo.cl/email-marketing/#service","name":"Email marketing para ecommerce","serviceType":"Email marketing","url":"https://andocreativo.cl/email-marketing/","description":"Configuración de flujos automáticos (bienvenida, carrito abandonado, venta cruzada y recompra, reactivación) y campañas semanales para tiendas online, incluida la validación del dominio de envío.","provider":{"@id":"https://andocreativo.cl/#organization"},"areaServed":{"@type":"Country","name":"Chile"}}',
		'/caso-lenceria-ecommerce-chile/' => '{"@context":"https://schema.org","@type":"Article","headline":"Caso de éxito: ecommerce de lencería en Chile escala ventas sin perder margen","url":"https://andocreativo.cl/caso-lenceria-ecommerce-chile/","inLanguage":"es","description":"Marca chilena de lencería que creció con Meta Ads y Google Ads midiendo contra ventas reales de Shopify: MER cercano a 11x, +9,8% de clientes nuevos, conversión de 2,35% a 2,45% y campañas dinámicas en Google con ROAS sobre 15x.","author":{"@id":"https://andocreativo.cl/#organization"},"publisher":{"@id":"https://andocreativo.cl/#organization"},"about":[{"@id":"https://andocreativo.cl/paid-media/#service"}]}',
	);
}

add_action( 'wp_head', function () {
	$map  = andoc_geo_page_schema();
	$path = andoc_geo_path();
	if ( isset( $map[ $path ] ) ) {
		echo "\n<script type=\"application/ld+json\" class=\"andoc-geo\">" . $map[ $path ] . "</script>\n";
	}
}, 99 );
