<?php
/**
 * Zaplacená objednávka vždy přejde do stavu „Zpracovává se“.
 *
 * WooCommerce objednávku jen s virtuálními produkty „ke stažení“ po zaplacení rovnou dokončí
 * a e-mail „Zpracovávání objednávky“ (u nás e-mail se vstupenkou, QR kódem a PDF) vůbec nepošle.
 * Produkt Děti má příznak „ke stažení“ ze starého webu, takže objednávky jen s dětskými
 * vstupenkami zůstávaly bez e-mailu. Nespoléháme na nastavení produktu.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'woocommerce_payment_complete_order_status',
	static function () {
		return 'processing';
	},
	99
);
