<?php
/**
 * Texty šablony v češtině a angličtině. Jazyk určuje WPML.
 * Texty stránek (FAQ, ceník…) zůstávají v obsahu stránek, tady jsou jen texty šablony.
 */

defined( 'ABSPATH' ) || exit;

function sam_lang() {
	$lang = apply_filters( 'wpml_current_language', null );
	return 'en' === $lang ? 'en' : 'cs';
}

function sam_t( $key, ...$args ) {
	static $texts = null;
	if ( null === $texts ) {
		$texts = array_replace_recursive( sam_texts(), function_exists( 'sam_texts_b' ) ? sam_texts_b() : array() );
		// Vánoce 2026: běžná otevírací doba, jen 24. 12. se zavírá v 16:00. Po Štědrém dnu se texty samy vrátí
		// (statickou cache stránek smaže konec vánoční akce 24. 12. ve 23:59, viz SAM_Promo::schedule_purge).
		if ( time() < strtotime( '2026-12-24 16:00:00 Europe/Prague' ) ) {
			$texts['cs']['b_open']        = 'Denně 10:00–21:00, i o Vánocích · 24. 12. do 16:00';
			$texts['en']['b_open']        = 'Daily 10 am–9 pm, Christmas included · 24 Dec until 4 pm';
			$texts['cs']['visit_hours_p'] = 'Včetně svátků. O Vánocích máme otevřeno jako obvykle, jen na Štědrý den 24. 12. od 10:00 do 16:00.';
			$texts['en']['visit_hours_p'] = 'Holidays included. Over Christmas we keep our usual hours, except Christmas Eve (24 Dec): 10 am–4 pm.';
		}
	}
	$lang = sam_lang();
	$text = $texts[ $lang ][ $key ] ?? $texts['cs'][ $key ] ?? $key;
	return $args ? vsprintf( $text, $args ) : $text;
}

function sam_texts() {
	return array(
		'cs' => array(
			'skip'             => 'Přeskočit na obsah',
			'skip_tickets'     => 'Přeskočit na vstupenky',
			'logo_label'       => 'Steel Art Museum, úvod',
			'menu'             => 'Menu',
			'menu_label'       => 'Hlavní menu',
			'nav_exhibition'   => 'Výstava',
			'nav_story'        => 'Historie',
			'nav_faq'          => 'Časté dotazy',
			'nav_schools'      => 'Školy a skupiny',
			'buy'              => 'Koupit vstupenky',
			'buy_short'        => 'Koupit',

			'hero_1'           => 'Na tohle',
			'hero_2'           => 'se sahá',
			'hero_text'        => 'Přes 120 soch v životní velikosti, svařených z recyklované oceli. Zvedněte kladivo, sedněte si do auta, podejte ruku robotovi.',
			'hero_alt'         => 'Obří ocelový robot s červenými a modrými pláty před kulisou nočního města',
			'hours_short'      => '<b>Denně 10–21 h</b>, i o svátcích',
			'address_short'    => '<b>Celetná 15</b>, Praha 1',
			'hero_more'        => 'Co tu uvidíte',

			'promo_h'          => 'Black Friday: každá druhá vstupenka <em>zdarma</em>',
			'promo_p'          => 'Na každé 2 vstupenky je jedna od nás, vždy ta levnější. Vstupenky platí do %s, takže se hodí i pod stromeček.',
			'promo_clock'      => 'Do konce akce zbývá',
			'online_h'         => 'Online <em>levněji</em> než na pokladně',
			'online_p'         => 'Kupte vstupenky předem a ušetříte. Vstupenka přijde e-mailem s QR kódem, na pokladně ji jen ukážete. Platí do %s.',
			'days'             => 'dní',
			'hours'            => 'hodin',
			'minutes'          => 'minut',
			'calc_h'           => 'Kolik vás půjde?',
			'total'            => 'Celkem k úhradě',
			'note_under3'      => 'Děti do 3 let mají vstup zdarma.',
			'note_promo'       => 'Zdarma je každá druhá vstupenka v objednávce, vždy ty nejlevnější.',
			'note_groups'      => 'Skupiny nad 10 osob: napište nám o nabídku.',

			'try_h'            => 'Co zkusíte jako první?',
			'try_group'        => 'Vyberte zážitek',
			'try_1'            => 'Zvednout kladivo',
			'try_2'            => 'Sednout do auta',
			'try_3'            => 'Držet pirátský meč',
			'try_1_t'          => 'Ocelové kladivo, se kterým bude na fotce silák každý.',
			'try_2_t'          => 'Repliky legendárních aut ze šrotu. Motor nemají, ale sednout si do nich můžete.',
			'try_3_t'          => 'Pirátský meč přímo z ruky jeho majitele. Pirát se nezlobí, je z oceli.',
			'try_1_alt'        => 'Detail ocelové sochy bojovníka s vousy z drátů',
			'try_2_alt'        => 'Ocelová replika sportovního vozu z ozubených kol a šroubů',
			'try_3_alt'        => 'Ocelová ruka piráta drží meč',

			'coll_h'           => 'Hrdinové, auta, roboti a dinosauři',
			'coll_p'           => 'Dvě patra a 1 500 m² soch inspirovaných filmy, popkulturou a legendárními auty. Všechno z oceli, která by jinak skončila jako odpad.',
			'tile_1'           => 'Akční hrdinové',
			'tile_2'           => 'Slavná auta',
			'tile_3'           => 'Roboti a sci-fi',
			'tile_4'           => 'Dvě patra soch',
			'tile_5'           => 'A další',
			'tile_5_p'         => 'Dinosauři, královská garda, hvězdy hudby a veselé postavičky. Celkem přes 120 soch.',
			'tile_1_alt'       => 'Detail obličeje ocelového obra s řetězem',
			'tile_2_alt'       => 'Ocelová replika terénního vozu, v pozadí ocelové figury',
			'tile_3_alt'       => 'Žlutočerný ocelový robot za rozmazaným popředím',
			'tile_4_alt'       => 'Hala muzea s řadou ocelových soch, návštěvník fotí 3D malbu na podlaze',

			'story_h'          => 'Všechno začalo konferenčním stolkem z motoru V8 na šrotišti u Varšavy.',
			'story_p1'         => 'Když v roce 2011 cena šrotu prudce spadla, začali zakladatelé projektu ze starého kovu svařovat sochy. Inspirovali se vzpomínkami, sny a vášní pro auta a motorky.',
			'story_p2'         => 'Dnes na sochách pracují umělci z celého světa. Další muzea najdete v Polsku.',
			'fig_1'            => 'soch v Praze',
			'fig_2'            => 'dalších ve skladech',
			'fig_3'            => 've dvou patrech',
			'fig_4'            => 'návštěvníků',

			'visit_h'          => 'Naplánujte si návštěvu',
			'visit_hours'      => 'Otevřeno denně 10–21 h',
			'visit_hours_p'    => 'Včetně svátků.',
			'visit_addr'       => 'Celetná 15, Praha 1',
			'visit_addr_p'     => 'Mezi Prašnou bránou a Staroměstským náměstím.',
			'visit_map'        => 'Otevřít v mapě',
			'visit_good'       => 'Dobré vědět',
			'visit_li'         => array(
				'Bezbariérový přístup do obou pater, výtah i toalety',
				'V zimě šatní boxy na bundy',
				'Parkování v OC Palladium (asi 7 minut pěšky) nebo v modré zóně ve Štupartské',
				'Na pokladně platíte hotově i kartou',
				'Obchod se suvenýry',
			),
			'visit_prices'     => 'Ceník na pokladně',
			'p_adult'          => 'Dospělí',
			'p_reduced'        => 'Studenti, senioři 65+',
			'p_child'          => 'Děti 3–15 let, ZTP',
			'p_under3'         => 'Děti do 3 let',
			'free'             => 'zdarma',
			'p_fam'            => 'Rodina %s',
			'p_group'          => 'Skupina nad 10 osob, za osobu',
			'visit_all_prices' => 'Celý ceník',

			'sch_h'            => 'Školy a skupiny',
			'sch_p1'           => 'Na informačních panelech se děti dozvědí, jak se vyrábí ocel a proč má smysl ji recyklovat. Pro mladší máme interaktivní křížovky a hádanky, které můžou být součástí prohlídky.',
			'sch_p2'           => 'Prostory si můžete pronajmout i na rozdávání vysvědčení nebo přednášku.',
			'sch_more'         => 'Informace pro školy',
			'sch_a'            => 'MŠ a 1. stupeň ZŠ, za žáka',
			'sch_b'            => '2. stupeň ZŠ a střední školy, za žáka',
			'sch_free'         => 'Zdarma',
			'sch_c'            => 'pedagogický doprovod. Rezervace: Iveta Topolová, 727 850 257',

			'end_h'            => 'Přijďte si na to sáhnout',
			'rating'           => '<b>4,8 z 5</b>podle více než 6 000 recenzí na Googlu',
			'questions'        => 'Dotazy',
			'phone'            => 'Telefon',

			'foot_visit'       => 'Návštěva',
			'foot_contact'     => 'Kontakt',
			'foot_info'        => 'Informace',
			'terms'            => 'Obchodní podmínky',
			'privacy'          => 'Ochrana osobních údajů',
			'price_list'       => 'Ceník',
			'contact_page'     => 'Kontakt',
			'kudyznudy'        => 'Jsme na Kudyznudy.cz',
			'made_by'          => 'Made with ❤️ by %s',
			'cookies'          => 'Nastavení cookies',

			'not_found_h'      => 'Tahle stránka tu není',
			'not_found_p'      => 'Možná se přesunula. Zkuste úvodní stránku, nebo rovnou vstupenky.',
			'home'             => 'Úvodní stránka',
		),
		'en' => array(
			'skip'             => 'Skip to content',
			'skip_tickets'     => 'Skip to tickets',
			'logo_label'       => 'Steel Art Museum, home',
			'menu'             => 'Menu',
			'menu_label'       => 'Main menu',
			'nav_exhibition'   => 'Exhibition',
			'nav_story'        => 'Story',
			'nav_faq'          => 'FAQ',
			'nav_schools'      => 'Schools and groups',
			'buy'              => 'Buy tickets',
			'buy_short'        => 'Buy',

			'hero_1'           => 'Please',
			'hero_2'           => 'touch',
			'hero_text'        => 'Over 120 life-size sculptures welded from recycled steel. Lift the hammer, sit in the car, shake hands with a robot.',
			'hero_alt'         => 'A giant steel robot with red and blue plates in front of a night city backdrop',
			'hours_short'      => '<b>Daily 10 am–9 pm</b>, holidays included',
			'address_short'    => '<b>Celetná 15</b>, Prague 1',
			'hero_more'        => 'What you will see',

			'promo_h'          => 'Black Friday: every second ticket <em>free</em>',
			'promo_p'          => 'For every 2 tickets, one is on us, always the cheaper one. Tickets are valid until %s, so they make a great gift.',
			'promo_clock'      => 'Offer ends in',
			'online_h'         => 'Cheaper <em>online</em> than at the door',
			'online_p'         => 'Buy in advance and save. Your ticket arrives by e-mail with a QR code, just show it at the entrance. Valid until %s.',
			'days'             => 'days',
			'hours'            => 'hours',
			'minutes'          => 'minutes',
			'calc_h'           => 'How many of you are coming?',
			'total'            => 'Total',
			'note_under3'      => 'Children under 3 go free.',
			'note_promo'       => 'Every second ticket in your order is free, always the cheapest ones.',
			'note_groups'      => 'Groups of more than 10: write to us for an offer.',

			'try_h'            => 'What will you try first?',
			'try_group'        => 'Pick an experience',
			'try_1'            => 'Lift the hammer',
			'try_2'            => 'Sit in the car',
			'try_3'            => 'Hold the pirate sword',
			'try_1_t'          => 'A steel hammer that makes everyone look strong in photos.',
			'try_2_t'          => 'Replicas of legendary cars made from scrap. No engine, but you can sit inside.',
			'try_3_t'          => 'A pirate sword straight from its owner’s hand. The pirate won’t mind, he is made of steel.',
			'try_1_alt'        => 'Detail of a steel warrior sculpture with a beard made of wire',
			'try_2_alt'        => 'Steel replica of a sports car made from gears and bolts',
			'try_3_alt'        => 'A steel pirate hand holding a sword',

			'coll_h'           => 'Heroes, cars, robots and dinosaurs',
			'coll_p'           => 'Two floors and 1,500 m² of sculptures inspired by films, pop culture and legendary cars. All made of steel that would otherwise end up as waste.',
			'tile_1'           => 'Action heroes',
			'tile_2'           => 'Famous cars',
			'tile_3'           => 'Robots and sci-fi',
			'tile_4'           => 'Two floors of sculptures',
			'tile_5'           => 'And more',
			'tile_5_p'         => 'Dinosaurs, the royal guard, music stars and funny little characters. Over 120 sculptures in total.',
			'tile_1_alt'       => 'Close-up of a steel giant’s face with a chain',
			'tile_2_alt'       => 'Steel replica of an off-road car with steel figures behind it',
			'tile_3_alt'       => 'A yellow and black steel robot behind a blurred foreground',
			'tile_4_alt'       => 'Museum hall with a row of steel sculptures, a visitor photographing a 3D floor painting',

			'story_h'          => 'It all started with a coffee table made from a V8 engine at a scrapyard near Warsaw.',
			'story_p1'         => 'When scrap prices crashed in 2011, the founders of the project started welding sculptures from old metal, inspired by memories, dreams and a passion for cars and motorbikes.',
			'story_p2'         => 'Today artists from all over the world work on the sculptures. You will find more museums in Poland.',
			'fig_1'            => 'sculptures in Prague',
			'fig_2'            => 'more in storage',
			'fig_3'            => 'on two floors',
			'fig_4'            => 'visitors',

			'visit_h'          => 'Plan your visit',
			'visit_hours'      => 'Open daily 10 am–9 pm',
			'visit_hours_p'    => 'Holidays included.',
			'visit_addr'       => 'Celetná 15, Prague 1',
			'visit_addr_p'     => 'Between the Powder Tower and the Old Town Square.',
			'visit_map'        => 'Open in maps',
			'visit_good'       => 'Good to know',
			'visit_li'         => array(
				'Step-free access to both floors, lift and toilets',
				'Lockers for coats in winter',
				'Parking at Palladium shopping centre (about 7 minutes on foot)',
				'Pay at the box office in cash or by card',
				'Souvenir shop',
			),
			'visit_prices'     => 'Box office prices',
			'p_adult'          => 'Adults',
			'p_reduced'        => 'Students, seniors 65+',
			'p_child'          => 'Children 3–15, disabled',
			'p_under3'         => 'Children under 3',
			'free'             => 'free',
			'p_fam'            => 'Family %s',
			'p_group'          => 'Groups over 10, per person',
			'visit_all_prices' => 'Full price list',

			'sch_h'            => 'Schools and groups',
			'sch_p1'           => 'Information panels show children how steel is made and why it is worth recycling. Younger visitors get interactive crosswords and puzzles that can be part of the tour.',
			'sch_p2'           => 'You can also rent the space for an end-of-year ceremony or a lecture.',
			'sch_more'         => 'Information for schools',
			'sch_a'            => 'Nursery and primary school, per pupil',
			'sch_b'            => 'Lower and upper secondary school, per pupil',
			'sch_free'         => 'Free',
			'sch_c'            => 'for accompanying teachers. Booking: Iveta Topolová, +420 727 850 257',

			'end_h'            => 'Come and touch it',
			'rating'           => '<b>4.8 out of 5</b>from more than 6,000 Google reviews',
			'questions'        => 'Questions',
			'phone'            => 'Phone',

			'foot_visit'       => 'Visit',
			'foot_contact'     => 'Contact',
			'foot_info'        => 'Information',
			'terms'            => 'Terms and conditions',
			'privacy'          => 'Privacy policy',
			'price_list'       => 'Price list',
			'contact_page'     => 'Contact',
			'kudyznudy'        => 'Find us on Kudyznudy.cz',
			'made_by'          => 'Made with ❤️ by %s',
			'cookies'          => 'Cookie settings',

			'not_found_h'      => 'This page is not here',
			'not_found_p'      => 'It may have moved. Try the home page, or go straight to tickets.',
			'home'             => 'Home page',
		),
	);
}
