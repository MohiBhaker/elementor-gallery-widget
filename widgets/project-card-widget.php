<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Project_Card_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'project_card';
	}

	public function get_title() {
		return esc_html__( 'Project Card', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-image-box';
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

		$this->add_control(
			'image',
			[
				'label' => esc_html__( 'Project Image', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'More Law', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Authoritative Legal Presence: Custom WordPress Platform for MoreLaw', 'elementor-gallery-widget' ),
			]
		);

		$this->add_control(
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

		$this->end_controls_section();

		// Style Tab - Card
		$this->start_controls_section(
			'section_style_card',
			[
				'label' => esc_html__( 'Card Styling', 'elementor-gallery-widget' ),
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
					'{{WRAPPER}} .project-card-image' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => esc_html__( 'Title Typography', 'elementor-gallery-widget' ),
				'selector' => '{{WRAPPER}} .project-card-title',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#000000',
				'selectors' => [
					'{{WRAPPER}} .project-card-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'desc_typography',
				'label' => esc_html__( 'Description Typography', 'elementor-gallery-widget' ),
				'selector' => '{{WRAPPER}} .project-card-desc',
			]
		);

		$this->add_control(
			'desc_color',
			[
				'label' => esc_html__( 'Description Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#333333',
				'selectors' => [
					'{{WRAPPER}} .project-card-desc' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .project-card-arrow' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$this->add_render_attribute( 'wrapper', 'class', 'project-card-item' );
		
		if ( ! empty( $settings['link']['url'] ) ) {
			$this->add_link_attributes( 'link', $settings['link'] );
		}
		?>
		<style>
			{{WRAPPER}} .project-card-item {
				display: flex;
				flex-direction: column;
				gap: 15px;
				text-decoration: none;
				transition: all 0.3s ease;
			}
			{{WRAPPER}} .project-card-image {
				width: 100%;
				aspect-ratio: 4 / 3;
				overflow: hidden;
				border-radius: 20px;
				background: #f1f3f5;
			}
			{{WRAPPER}} .project-card-image img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				transition: transform 0.5s ease;
			}
			{{WRAPPER}} .project-card-item:hover .project-card-image img {
				transform: scale(1.05);
			}
			{{WRAPPER}} .project-card-info {
				display: flex;
				flex-direction: column;
				gap: 8px;
			}
			{{WRAPPER}} .project-card-title {
				font-size: 24px;
				font-weight: 800;
				color: #000;
				margin: 0;
			}
			{{WRAPPER}} .project-card-desc {
				font-size: 16px;
				color: #444;
				line-height: 1.4;
			}
			{{WRAPPER}} .project-card-arrow {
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
			{{WRAPPER}} .project-card-item:hover .project-card-arrow {
				transform: translateX(5px);
			}
			{{WRAPPER}} .project-card-arrow svg {
				width: 20px;
				height: 20px;
				fill: #fff;
			}
		</style>

		<a <?php echo $this->get_render_attribute_string( 'link' ); ?> <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
			<div class="project-card-image">
				<?php if ( ! empty( $settings['image']['url'] ) ) : ?>
					<img src="<?php echo esc_url( $settings['image']['url'] ); ?>" alt="<?php echo esc_attr( $settings['title'] ); ?>">
				<?php endif; ?>
			</div>
			<div class="project-card-info">
				<h3 class="project-card-title"><?php echo esc_html( $settings['title'] ); ?></h3>
				<div class="project-card-desc"><?php echo esc_html( $settings['description'] ); ?></div>
				<div class="project-card-arrow">
					<svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
				</div>
			</div>
		</a>
		<?php
	}
}
