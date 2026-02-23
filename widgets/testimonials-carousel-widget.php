<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Testimonials_Carousel_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'testimonials_carousel';
	}

	public function get_title() {
		return esc_html__( 'Testimonials Carousel', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		// Content Tab
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Testimonials', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'content',
			[
				'label' => esc_html__( 'Content', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'I saw results from Google Ads within 1 month and the understanding of the market which Gurmail has is extraordinary. Recommend Infinity Digital Marketing agency to everyone in Canada.', 'elementor-gallery-widget' ),
			]
		);

		$repeater->add_control(
			'rating',
			[
				'label' => esc_html__( 'Rating', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 5,
				'step' => 1,
				'default' => 5,
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'User Image', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'name',
			[
				'label' => esc_html__( 'Name', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Deepinder Randhawa', 'elementor-gallery-widget' ),
			]
		);

		$repeater->add_control(
			'designation',
			[
				'label' => esc_html__( 'Designation', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Pizza Business Owner', 'elementor-gallery-widget' ),
			]
		);

		$this->add_control(
			'testimonials',
			[
				'label' => esc_html__( 'Testimonials Items', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'name' => 'Deepinder Randhawa',
						'designation' => 'Pizza Business Owner',
						'content' => 'I saw results from Google Ads within 1 month and the understanding of the market which Gurmail has is extraordinary.',
					],
					[
						'name' => 'Navneet Kumar',
						'designation' => 'Business Owner',
						'content' => 'Thanks to their strategies and efforts, I received a significant number of positive leads that helped boost my business growth.',
					],
					[
						'name' => 'Deepinder Randhawa',
						'designation' => 'Pizza Business Owner',
						'content' => 'I saw results from Google Ads within 1 month and the understanding of the market which Gurmail has is extraordinary.',
					],
					[
						'name' => 'Navneet Kumar',
						'designation' => 'Business Owner',
						'content' => 'Thanks to their strategies and efforts, I received a significant number of positive leads that helped boost my business growth.',
					],
				],
				'title_field' => '{{{ name }}}',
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
				'prefix_class' => 'testimonials-carousel-dir-',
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
					'size' => 30,
				],
				'selectors' => [
					'{{WRAPPER}} .testimonials-carousel-track' => 'animation-duration: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Card
		$this->start_controls_section(
			'section_style_card',
			[
				'label' => esc_html__( 'Card Style', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label' => esc_html__( 'Items per View', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				],
				'selectors' => [
					'{{WRAPPER}}' => '--columns: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'card_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#222222',
				'selectors' => [
					'{{WRAPPER}} .testimonial-card' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_padding',
			[
				'label' => esc_html__( 'Padding', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default' => [
					'top' => '30',
					'right' => '30',
					'bottom' => '30',
					'left' => '30',
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .testimonial-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'card_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => '15',
					'right' => '15',
					'bottom' => '15',
					'left' => '15',
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}} .testimonial-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'card_gap',
			[
				'label' => esc_html__( 'Gap Between Cards', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'default' => [
					'size' => 20,
				],
				'selectors' => [
					'{{WRAPPER}}' => '--gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Typography
		$this->start_controls_section(
			'section_style_content',
			[
				'label' => esc_html__( 'Content Typography', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'content_color',
			[
				'label' => esc_html__( 'Content Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .testimonial-quote' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .testimonial-quote',
			]
		);

		$this->add_control(
			'name_color',
			[
				'label' => esc_html__( 'Name Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .user-info h4' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'name_typography',
				'selector' => '{{WRAPPER}} .user-info h4',
			]
		);

		$this->add_control(
			'designation_color',
			[
				'label' => esc_html__( 'Designation Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#bbbbbb',
				'separator' => 'before',
				'selectors' => [
					'{{WRAPPER}} .user-info p' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'designation_typography',
				'selector' => '{{WRAPPER}} .user-info p',
			]
		);

		$this->end_controls_section();

		// Style Tab - Stars
		$this->start_controls_section(
			'section_style_stars',
			[
				'label' => esc_html__( 'Stars Style', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'star_color',
			[
				'label' => esc_html__( 'Star Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffcc00',
				'selectors' => [
					'{{WRAPPER}} .testimonial-stars i' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'star_size',
			[
				'label' => esc_html__( 'Star Size', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 10, 'max' => 50 ],
				],
				'selectors' => [
					'{{WRAPPER}} .testimonial-stars i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - User Image
		$this->start_controls_section(
			'section_style_image',
			[
				'label' => esc_html__( 'User Image Style', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'image_size',
			[
				'label' => esc_html__( 'Image Size', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 30, 'max' => 100 ],
				],
				'default' => [
					'size' => 50,
				],
				'selectors' => [
					'{{WRAPPER}} .user-image img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default' => [
					'top' => '50',
					'right' => '50',
					'bottom' => '50',
					'left' => '50',
					'unit' => '%',
				],
				'selectors' => [
					'{{WRAPPER}} .user-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$testimonials = $settings['testimonials'];

		if ( empty( $testimonials ) ) {
			return;
		}

		// Ensure we have enough items for seamless loop
		$base_sequence = $testimonials;
		while ( count( $base_sequence ) < 10 ) {
			$base_sequence = array_merge( $base_sequence, $testimonials );
		}

		$item_count_sequence = count( $base_sequence );
		$testimonials_extended = array_merge( $base_sequence, $base_sequence );
		?>
		<style>
			.testimonials-carousel-container {
				width: 100%;
				overflow: hidden;
				position: relative;
				padding: 20px 0;
				--gap-val: var(--gap, 20px); 
				--columns-val: var(--columns, 3);
				--calculated-width: calc( (100% / var(--columns-val)) - var(--gap-val) );
				--final-item-width: var(--calculated-width);
				--scroll-distance: calc( (var(--final-item-width) + var(--gap-val)) * <?php echo $item_count_sequence; ?> );
			}

			.testimonials-carousel-track {
				display: flex;
				align-items: stretch; /* Cards should have same height */
				gap: 0; 
				width: 100%;
				animation: smoothScroll linear infinite;
			}

			.testimonial-item {
				width: var(--final-item-width);
				margin-right: var(--gap-val);
				flex-shrink: 0;
				display: flex;
			}

			.testimonial-card {
				width: 100%;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				box-sizing: border-box;
				transition: all 0.3s ease;
			}

			.testimonial-quote {
				font-size: 16px;
				line-height: 1.5;
				margin-bottom: 20px;
				font-style: italic;
			}

			.testimonial-stars {
				margin-bottom: 20px;
			}

			.testimonial-stars i {
				margin-right: 2px;
			}

			.user-meta {
				display: flex;
				align-items: center;
				gap: 15px;
			}

			.user-image img {
				object-fit: cover;
				display: block;
			}

			.user-info h4 {
				margin: 0;
				font-size: 18px;
				font-weight: 600;
			}

			.user-info p {
				margin: 0;
				font-size: 14px;
			}

			/* Directional Keyframes */
			@keyframes smoothScrollLeft {
				from { transform: translateX(0); }
				to { transform: translateX( calc( -1 * var(--scroll-distance) ) ); }
			}

			@keyframes smoothScrollRight {
				from { transform: translateX( calc( -1 * var(--scroll-distance) ) ); }
				to { transform: translateX(0); }
			}

			.testimonials-carousel-dir-left .testimonials-carousel-track {
				animation-name: smoothScrollLeft;
			}

			.testimonials-carousel-dir-right .testimonials-carousel-track {
				animation-name: smoothScrollRight;
			}

			.testimonials-carousel-container:hover .testimonials-carousel-track {
				animation-play-state: paused;
			}
		</style>

		<div class="testimonials-carousel-container">
			<div class="testimonials-carousel-track">
				<?php foreach ( $testimonials_extended as $item ) : ?>
					<div class="testimonial-item">
						<div class="testimonial-card">
							<div>
								<div class="testimonial-quote">
									"<?php echo esc_html( $item['content'] ); ?>"
								</div>
								
								<div class="testimonial-stars">
									<?php 
									$rating = (int)$item['rating'];
									for ( $i = 1; $i <= 5; $i++ ) {
										$icon = ( $i <= $rating ) ? 'fas fa-star' : 'far fa-star';
										echo '<i class="' . esc_attr( $icon ) . '"></i>';
									}
									?>
								</div>
							</div>

							<div class="user-meta">
								<?php if ( ! empty( $item['image']['url'] ) ) : ?>
									<div class="user-image">
										<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="<?php echo esc_attr( $item['name'] ); ?>">
									</div>
								<?php endif; ?>
								<div class="user-info">
									<h4><?php echo esc_html( $item['name'] ); ?></h4>
									<p><?php echo esc_html( $item['designation'] ); ?></p>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
