<?php
/**
 * Plugin Name: Overworld — Orchard Central closure
 * Description: Help visitors with old Orchard links find an open outlet.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', static function () {
	if ( is_preview() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) {
		return;
	}
	$path = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ), '/' );
	$destinations = array(
		'outlet/orchard-central'                   => '/#outlets',
		'pricing/orchard-central'                  => '/#outlets',
		'book-now-orchard'                         => '/booking/',
		'gift-voucher/orchard-central'             => '/#outlets',
		'voucher-orchard'                          => '/#outlets',
		'team-building/orchard-central'            => '/team-building/',
		'birthday-party/orchard-central'           => '/birthday-party/',
		'events/overworld-lava-team-building-package'  => '/team-building/',
		'events/overworld-lava-birthday-party-package' => '/birthday-party/',
		'events/orchard-central-package-b'         => '/birthday-party/',
		'events/orchard-central-package-b-2'       => '/birthday-party/',
		'laser-maze'                               => '/#games',
		'game/laser-maze'                          => '/#games',
		'tap-tap'                                  => '/#games',
		'game/tap-tap'                             => '/#games',
	);
	$destination = $destinations[ $path ] ?? '';
	if ( preg_match( '~^events/orchard-central-package-(?:b1|b2|c1|c2|d|e|s1)$~', $path ) ) {
		$destination = '/team-building/';
	}
	if ( $destination ) {
		wp_safe_redirect( home_url( $destination ), 302 );
		exit;
	}
}, 1 );
