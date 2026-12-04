# Pago contra reembolso

Ofrezca pago contra reembolso con tarifas configurables y límites de pedidos por transportista, zona de entrega y moneda.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Descripción

Pago contra reembolso con un recargo que se conserva al editar el pedido.

## Funciones principales

Se aplica la primera regla coincidente. Los importes usan la moneda predeterminada de la tienda. Los límites de disponibilidad usan productos tras descuentos de producto y carrito, con impuestos y sin envío, envoltorio de regalo ni comisión por contra reembolso. El cálculo de la comisión y Sin comisión a partir de usan el total completo del carrito antes de la comisión por contra reembolso. PrestaShop aplica cupones de forma nativa; los envíos divididos siguen sin admitirse.

## Versiones compatibles

PrestaShop 8.x · PrestaShop 9.x

## Instalación

Haga copia y pruebe en preproducción. Descargue ZIP de instalación y SHA256 de los adjuntos de GitHub, compruebe la suma e importe con el gestor de módulos. No instale el Source code ZIP automático.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configuración

Cada tienda tiene sus propias reglas y productos de recargo. Seleccione una tienda para configurar el pago contra reembolso.

**Ajustes → Reglas de pago contra reembolso → Añadir nueva regla**

- **Añadir nueva regla**. Añadir nueva regla abre un formulario vacío independiente y oculta la tabla.
- **Transportista**. Elija el transportista de entrega al que se aplica esta regla. La referencia del transportista se conserva cuando PrestaShop crea una nueva versión del transportista. Cree reglas separadas para distintos transportistas.
- **Zona del transportista**. Elija la zona geográfica de la dirección de entrega. Deben coincidir tanto el transportista como la zona; se utiliza la primera regla activa que coincida.
- **Monedas permitidas**. Seleccione las monedas activas en las que puede ofrecerse esta regla. Debe seleccionar al menos una; una selección vacía no coincide con ninguna moneda. Los umbrales monetarios siguen utilizando la moneda predeterminada de la tienda.
- **Activo**. Activado hace que esta regla sea admisible. Desactivado conserva la regla pero la excluye de la selección al finalizar la compra. Compruebe el orden de las reglas si coinciden varias.

- **Tipo de recargo**. Elija un recargo fijo o un porcentaje. La base es el total del carrito después de descuentos, con impuestos, envío y envoltorio para regalo, sin el recargo por contra reembolso; los límites de disponibilidad se calculan por separado solo sobre los productos. El recargo nominal se muestra junto al método de pago contra reembolso en la página de compra. El pedido se confirma con el botón habitual de la tienda, sin otra página de confirmación del módulo.
  - **Importe fijo**. Añada el importe monetario introducido.
  - **Porcentaje**. Calcule el porcentaje introducido de la base admisible del carrito; 2 significa dos por ciento.
- **Recargo**. Introduzca un importe no negativo para Importe fijo o un porcentaje de 0 a 100 para Porcentaje. Se aceptan hasta seis decimales.
- **Grupo de reglas fiscales del recargo**. Seleccione el grupo de reglas fiscales existente de PrestaShop para la comisión; Sin impuestos no aplica ningún grupo. Las reglas fiscales determinan el impuesto resultante de la comisión, no este manual.
- **El recargo introducido incluye impuestos**. Activado considera que la comisión introducida incluye impuestos. Desactivado la considera sin impuestos. Elija el grupo de reglas fiscales correspondiente y verifique el precio resultante al finalizar la compra.

- **Ofrecer a partir de**. Total mínimo de productos para ofrecer contra reembolso, con impuestos y después de descuentos nativos de producto y cupones del carrito. Se excluyen envío, envoltorio de regalo y productos del servicio de contra reembolso. Introduzca el importe en la moneda predeterminada de la tienda seleccionada. Se permite el mínimo exacto; cero desactiva un límite inferior positivo. Ejemplo: un mínimo de 15 EUR y productos descontados por valor de 10 EUR no ofrecen contra reembolso aunque el envío aumente el total del pedido.
- **Ofrecer hasta (0 = sin límite)**. Total máximo de productos para ofrecer contra reembolso, sobre la misma base exclusiva de productos con descuentos e impuestos que el mínimo. Se permite el máximo exacto; un importe superior oculta el contra reembolso. Introduzca el importe en la moneda predeterminada de la tienda. Cero significa ilimitado; un máximo positivo no puede ser inferior al mínimo. Los límites y cupones se vuelven a comprobar al confirmar el pedido.
- **Gratis a partir de (0 = desactivado)**. Al alcanzar este total del carrito después de descuentos, con impuestos, envío y envoltorio para regalo, sin el recargo por contra reembolso, la regla coincidente no cobra dicho recargo. Cero desactiva el umbral de exención, no la regla.

- **Guardar**. Guardar valida la regla abierta, la guarda para la tienda seleccionada y muestra de nuevo la tabla. Cambiar campos o interruptores por sí solo no guarda nada. Volver a las reglas descarta los cambios no guardados.
- **Editar**. El icono de lápiz de una fila abre el formulario rellenado de esa regla sin la tabla. Guardar actualiza la regla en su posición actual y no crea una copia. Si otro administrador cambia la lista, actualícela antes de guardar.
- **Eliminar la regla seleccionada**. El icono de eliminación de la fila seleccionada abre un cuadro de confirmación. Confirmar elimina permanentemente solo esa regla de la tienda seleccionada; Cancelar o la tecla Escape la mantiene sin cambios. Las demás reglas conservan su orden. Actualice la lista si ha cambiado en otra pestaña del navegador.
- **Volver a las reglas**. Volver a las reglas muestra de nuevo la tabla sin guardar el formulario abierto. Se descartan los cambios no guardados.

**Manual**. Busque la misma pestaña y el mismo nombre de ajuste que en el formulario de configuración. Cada entrada explica su efecto, qué introducir y las opciones disponibles. Cambie los ajustes de una tienda y después use el botón Guardar de esa sección.

## Uso

Pague el importe total del pedido al transportista en el momento de la entrega.

**Estado inicial del pedido no pagado**. El módulo utiliza automáticamente el estado Pedido contra reembolso para todos los pedidos contra reembolso, incluidas las reglas existentes. Confirma el pedido sin marcarlo como pagado, activa las notificaciones al cliente y asigna la plantilla del sistema order_conf. Aquí no se puede elegir otro estado. Las tiendas comparten el mismo estado; los pedidos existentes no cambian.

## Pruebas y verificación

En una tienda de pruebas, realiza un pedido contra reembolso como invitado y otro con una cuenta. Prueba los límites exactos, un cupón, un carrito por debajo del mínimo y un pedido sin recargo. Comprueba el importe final, la línea del recargo, el estado pendiente de pago, la factura y los correos.

## Solución de problemas

Si falta el contra reembolso, revisa la tienda, la activación y el orden de las reglas, el transportista, la zona, la moneda y el importe de los productos con descuento. Si no se crea el pedido, recarga la página de pago y vuelve a intentarlo con el carrito actualizado. Consulta el último registro del módulo en Parámetros avanzados → Registros.

## Actualizaciones

Haga copia, pruebe el ZIP aprobado y repita la aceptación. La comprobación de versiones no instala actualizaciones automáticamente.

## Licencia

[MIT License](LICENSE)

Módulo PrestaShop de [joobox.eu](https://joobox.eu/)

## Autor y asistencia

Este módulo GitHub gratuito no incluye asistencia técnica individual. Instalación, configuración, pruebas productivas, actualizaciones y resolución de problemas son servicios de pago Joobox PrestaShop Cloud o acordados con JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
