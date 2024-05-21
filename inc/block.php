<?php
if ( !defined( 'ABSPATH' ) ) { exit; }

class EVSSBlock{
	public function __construct(){
		add_action( 'init', [$this, 'onInit'] );
	}

	function onInit() {
		wp_register_style( 'evss-slider-style', EVSS_DIR_URL . 'dist/style.css', [], EVSS_VERSION );
		wp_register_style( 'evss-slider-editor-style', EVSS_DIR_URL . 'dist/editor.css', [ 'evss-slider-style' ], EVSS_VERSION );

		register_block_type( __DIR__, [
			'editor_style'		=> 'evss-slider-editor-style',
			'render_callback'	=> [$this, 'render']
		] ); // Register Block

		wp_set_script_translations( 'evss-slider-editor-script', 'swipe-slider', EVSS_DIR_PATH . 'languages' );
	}

	function render( $attributes ){
		extract( $attributes );

		wp_enqueue_style( 'evss-slider-style' );
		wp_enqueue_script( 'evss-slider-script', EVSS_DIR_URL . 'dist/script.js', [ 'react', 'react-dom' ], EVSS_VERSION, true );
		wp_set_script_translations( 'evss-slider-script', 'swipe-slider', EVSS_DIR_PATH . 'languages' );

		$className = $className ?? '';
		$blockClassName = "wp-block-evb-slider $className align$align";

		foreach ( $slides as $index => $slide ) {
			$blocks = parse_blocks( $slide['content'] );
			$slideContent = '';

			foreach ( $blocks as $block ) {
				$slideContent .= render_block( $block );
			}

			$attributes['slides'][$index]['content'] = $slideContent;
		}

		ob_start(); ?>
		<div class='<?php echo esc_attr( $blockClassName ); ?>' data-attributes='<?php echo esc_attr( wp_json_encode( $attributes ) ); ?>'></div>

		<?php return ob_get_clean();
	}
}
new EVSSBlock();