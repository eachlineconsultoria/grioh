<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Campos de foto do modelo "Manual da Marca" (exige o plugin ACF).
 */
function eachline_manual_marca_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$fields = array();
	foreach ( array( 'usar' => 'Foto para usar', 'evitar' => 'Foto para não usar' ) as $tipo => $label ) {
		for ( $i = 1; $i <= 3; $i++ ) {
			$fields[] = array(
				'key'           => "field_manual_foto_{$tipo}_{$i}",
				'name'          => "foto_{$tipo}_{$i}",
				'label'         => "{$label} {$i}",
				'type'          => 'image',
				'return_format' => 'id',
				'instructions'  => 'Preencha o texto alternativo e a legenda na biblioteca de mídia.',
			);
		}
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_manual_marca',
			'title'    => 'Manual da marca: exemplos de fotografia',
			'fields'   => $fields,
			'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-manual-marca.php' ) ) ),
		)
	);
}
add_action( 'acf/init', 'eachline_manual_marca_fields' );
