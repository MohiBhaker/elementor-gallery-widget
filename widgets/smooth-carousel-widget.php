<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Smooth_Carousel_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'smooth_carousel';
	}

	public function get_title() {
		return esc_html__( 'Smooth Carousel', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-media-carousel';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		// Content Tab
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Choose Image', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'link',
			[
				'label' => esc_html__( 'Link', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'elementor-gallery-widget' ),
				'default' => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
					'custom_attributes' => '',
				],
			]
		);

		$this->add_control(
			'carousel_images',
			[
				'label' => esc_html__( 'Carousel Images', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
				'title_field' => 'Carousel Item',
			]
		);

		$this->add_control(
			'scroll_direction',
			[
				'label' => esc_html__( 'Direction', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left' => esc_html__( 'Right to Left', 'elementor-gallery-widget' ),
					'right' => esc_html__( 'Left to Right', 'elementor-gallery-widget' ),
				],
				'prefix_class' => 'smooth-carousel-dir-',
			]
		);

		$this->add_control(
			'scroll_speed',
			[
				'label' => esc_html__( 'Duration (Seconds)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range' => [
					's' => [ 'min' => 5, 'max' => 60 ],
				],
				'default' => [
					'unit' => 's',
					'size' => 20,
				],
				'selectors' => [
					'{{WRAPPER}} .smooth-carousel-track' => 'animation-duration: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab
		$this->start_controls_section(
			'section_style_images',
			[
				'label' => esc_html__( 'Images Style', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label' => esc_html__( 'Items per View', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '4',
				'tablet_default' => '3',
				'mobile_default' => '2',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
					'7' => '7',
					'8' => '8',
				],
				'selectors' => [
					'{{WRAPPER}}' => '--columns: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_width',
			[
				'label' => esc_html__( 'Custom Image Width', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 50, 'max' => 800 ],
				],
				'selectors' => [
					'{{WRAPPER}}' => '--custom-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label' => esc_html__( 'Image Height', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [ 'min' => 50, 'max' => 800 ],
				],
				'selectors' => [
					'{{WRAPPER}} .smooth-carousel-item img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_gap',
			[
				'label' => esc_html__( 'Gap Between Images', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}}' => '--gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .smooth-carousel-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_blend_mode',
			[
				'label' => esc_html__( 'Image Blend Mode', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'normal',
				'options' => [
					'normal' => 'Normal',
					'multiply' => 'Multiply',
					'screen' => 'Screen',
					'overlay' => 'Overlay',
					'darken' => 'Darken',
					'lighten' => 'Lighten',
					'color-dodge' => 'Color Dodge',
				],
				'selectors' => [
					'{{WRAPPER}} .smooth-carousel-item img' => 'mix-blend-mode: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'hover_effect',
			[
				'label' => esc_html__( 'Hover Effect', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none' => esc_html__( 'None', 'elementor-gallery-widget' ),
					'scale' => esc_html__( 'Scale Up', 'elementor-gallery-widget' ),
					'grayscale' => esc_html__( 'Grayscale to Color', 'elementor-gallery-widget' ),
					'glow' => esc_html__( 'Soft Glow', 'elementor-gallery-widget' ),
				],
				'prefix_class' => 'smooth-carousel-hover-',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$images = $settings['carousel_images'];

		if ( empty( $images ) ) {
			return;
		}

		// 1. Ensure we have a base sequence long enough to cover large screens 
		//    and ensure the look is consistent. 
		//    We want at least 12 items in the base sequence (to cover max 8 columns + buffer).
		$base_sequence = $images;
		while ( count( $base_sequence ) < 12 ) {
			$base_sequence = array_merge( $base_sequence, $images );
		}

		$item_count_sequence = count( $base_sequence );

		// 2. Duplicate BOTH sets for the seamless loop (Set A -> Set B). 
		//    The animation will scroll past exactly 'item_count_sequence' items.
		//    When it reaches the end, it resets to 0, which looks identical.
		$images_extended = array_merge( $base_sequence, $base_sequence );
		?>
		<style>
			.smooth-carousel-container {
				width: 100%;
				overflow: hidden;
				position: relative;
				padding: 20px 0;
				/* Define default variables if not set by controls */
				--gap-val: var(--gap, 20px); 
				--columns-val: var(--columns, 4);
				/* Calculate Item Width based on inputs */
				/* If custom width is set, use it. Otherwise calculate based on columns and gap. */
				--calculated-width: calc( (100% / var(--columns-val)) - var(--gap-val) );
				--final-item-width: var(--custom-width, var(--calculated-width));
				
				/* Full distance to scroll = (Width + Gap) * Number of items in one sequence */
				--scroll-distance: calc( (var(--final-item-width) + var(--gap-val)) * <?php echo $item_count_sequence; ?> );
			}

			.smooth-carousel-track {
				display: flex;
				align-items: center;
				/* Use margin for spacing instead of gap */
				gap: 0; 
				width: 100%; /* Ensure track takes full width of container */
				animation: smoothScroll linear infinite;
			}

			.smooth-carousel-item {
				width: var(--final-item-width);
				margin-right: var(--gap-val);
				flex-shrink: 0; /* Never shrink */
				flex-grow: 0;
				transition: all 0.5s ease;
			}
			
			.smooth-carousel-item img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
			}

			.smooth-carousel-item a {
				display: block;
				width: 100%;
				height: 100%;
			}

			/* Directional Keyframes using dynamic distance */
			@keyframes smoothScrollLeft {
				from { transform: translateX(0); }
				to { transform: translateX( calc( -1 * var(--scroll-distance) ) ); }
			}

			@keyframes smoothScrollRight {
				from { transform: translateX( calc( -1 * var(--scroll-distance) ) ); }
				to { transform: translateX(0); }
			}

			.smooth-carousel-dir-left .smooth-carousel-track {
				animation-name: smoothScrollLeft;
			}

			.smooth-carousel-dir-right .smooth-carousel-track {
				animation-name: smoothScrollRight;
			}

			/* Hover Effects */
			.smooth-carousel-container:hover .smooth-carousel-track {
				animation-play-state: paused;
			}

			/* Scale Effect */
			.smooth-carousel-hover-scale .smooth-carousel-item:hover {
				transform: scale(1.1);
				z-index: 2;
			}

			/* Grayscale Effect */
			.smooth-carousel-hover-grayscale .smooth-carousel-item img {
				filter: grayscale(100%);
				transition: filter 0.3s;
			}
			.smooth-carousel-hover-grayscale .smooth-carousel-item:hover img {
				filter: grayscale(0%);
			}

			/* Glow Effect */
			.smooth-carousel-hover-glow .smooth-carousel-item:hover img {
				box-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
			}
		</style>

		<div class="smooth-carousel-container">
			<div class="smooth-carousel-track">
				<?php 
				$i = 0;
				foreach ( $images_extended as $item ) : 
					$i++;
					?>
					<div class="smooth-carousel-item">
						<?php 
						// Ensure we handle image array structure correctly
						$img_url = isset($item['image']['url']) ? $item['image']['url'] : '';
						if ( $img_url ) : 
							$link_url = !empty($item['link']['url']) ? $item['link']['url'] : '';
							if ( $link_url ) {
								$this->add_link_attributes( 'link_' . $i, $item['link'] );
								echo '<a ' . $this->get_render_attribute_string( 'link_' . $i ) . '>';
							}
						?>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="Carousel Image">
						<?php 
							if ( $link_url ) {
								echo '</a>';
							}
						endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
