<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Portfolio_List_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'portfolio_list';
	}

	public function get_title() {
		return esc_html__( 'Portfolio List', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-post-list';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		// Content Tab
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Portfolio Items', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Project Title', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Short description of the project.', 'elementor-gallery-widget' ),
			]
		);

		$repeater->add_control(
			'link',
			[
				'label' => esc_html__( 'Link', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'elementor-gallery-widget' ),
				'default' => [
					'url' => '#',
					'is_external' => true,
					'nofollow' => true,
				],
			]
		);

		$this->add_control(
			'list_items',
			[
				'label' => esc_html__( 'Items', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'title' => esc_html__( 'Project #1', 'elementor-gallery-widget' ),
						'description' => esc_html__( 'Description for project #1', 'elementor-gallery-widget' ),
					],
					[
						'title' => esc_html__( 'Project #2', 'elementor-gallery-widget' ),
						'description' => esc_html__( 'Description for project #2', 'elementor-gallery-widget' ),
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		// Style Tab - Layout
		$this->start_controls_section(
			'section_style_layout',
			[
				'label' => esc_html__( 'Layout', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'gap',
			[
				'label' => esc_html__( 'Gap', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 30,
				],
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-container' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'columns',
			[
				'label' => esc_html__( 'Columns', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => '1 Column',
					'2' => '2 Columns',
					'3' => '3 Columns',
				],
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-container' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Item
		$this->start_controls_section(
			'section_style_item',
			[
				'label' => esc_html__( 'Item Styling', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'image_radius',
			[
				'label' => esc_html__( 'Image Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => esc_html__( 'Title Typography', 'elementor-gallery-widget' ),
				'selector' => '{{WRAPPER}} .portfolio-list-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#000000',
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'desc_typography',
				'label' => esc_html__( 'Description Typography', 'elementor-gallery-widget' ),
				'selector' => '{{WRAPPER}} .portfolio-list-desc',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label' => esc_html__( 'Description Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#333333',
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-desc' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'arrow_bg',
			[
				'label' => esc_html__( 'Arrow Background', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ff6b00',
				'selectors' => [
					'{{WRAPPER}} .portfolio-list-arrow' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		?>
		<style>
			{{WRAPPER}} .portfolio-list-container {
				display: grid;
				/* gap handled by control */
				/* columns handled by control */
			}
			{{WRAPPER}} .portfolio-list-item {
				display: flex;
				flex-direction: column;
				gap: 15px;
				text-decoration: none;
				transition: all 0.3s ease;
			}
			{{WRAPPER}} .portfolio-list-image {
				width: 100%;
				aspect-ratio: 4 / 3;
				overflow: hidden;
				border-radius: 20px;
				background: #f1f3f5;
			}
			{{WRAPPER}} .portfolio-list-image img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				transition: transform 0.5s ease;
			}
			{{WRAPPER}} .portfolio-list-item:hover .portfolio-list-image img {
				transform: scale(1.05);
			}
			{{WRAPPER}} .portfolio-list-info {
				display: flex;
				flex-direction: column;
				gap: 8px;
			}
			{{WRAPPER}} .portfolio-list-title {
				font-size: 24px;
				font-weight: 800;
				color: #000;
				margin: 0;
			}
			{{WRAPPER}} .portfolio-list-desc {
				font-size: 16px;
				color: #444;
				line-height: 1.4;
			}
			{{WRAPPER}} .portfolio-list-arrow {
				width: 44px;
				height: 44px;
				border-radius: 50%;
				background: #ff6b00;
				display: flex;
				align-items: center;
				justify-content: center;
				margin-top: 10px;
				transition: transform 0.3s ease;
			}
			{{WRAPPER}} .portfolio-list-item:hover .portfolio-list-arrow {
				transform: translateX(5px);
			}
			{{WRAPPER}} .portfolio-list-arrow svg {
				width: 20px;
				height: 20px;
				fill: #fff;
			}
		</style>

		<div class="portfolio-list-container">
			<?php foreach ( $settings['list_items'] as $item ) : 
				$repeater_setting_key = $this->get_repeater_setting_key( 'title', 'list_items', $item['_id'] );
				$this->add_render_attribute( $repeater_setting_key, 'class', 'portfolio-list-title' );

				$link_key = 'link_' . $item['_id'];
				if ( ! empty( $item['link']['url'] ) ) {
					$this->add_link_attributes( $link_key, $item['link'] );
				}
				$this->add_render_attribute( $link_key, 'class', 'portfolio-list-item' );
			?>
				<a <?php echo $this->get_render_attribute_string( $link_key ); ?>>
					<div class="portfolio-list-image">
						<?php if ( ! empty( $item['image']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
						<?php endif; ?>
					</div>
					<div class="portfolio-list-info">
						<h3 <?php echo $this->get_render_attribute_string( $repeater_setting_key ); ?>><?php echo esc_html( $item['title'] ); ?></h3>
						<div class="portfolio-list-desc"><?php echo esc_html( $item['description'] ); ?></div>
						<div class="portfolio-list-arrow">
							<svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
