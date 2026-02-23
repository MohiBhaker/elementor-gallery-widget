<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Section_Tabs_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'section_tabs';
	}

	public function get_title() {
		return esc_html__( 'Section Tabs Pro', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		// Content Tab
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Tabs Configuration', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'tab_title',
			[
				'label' => esc_html__( 'Tab Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Tab #1', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'template_id',
			[
				'label' => esc_html__( 'Select Template', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $this->get_elementor_templates(),
				'default' => '0',
				'label_block' => true,
				'description' => esc_html__( 'Create your layout in Templates > Saved Templates first.', 'elementor-gallery-widget' ),
			]
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Tabs List', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'tab_title' => 'Tab #1' ],
					[ 'tab_title' => 'Tab #2' ],
					[ 'tab_title' => 'Tab #3' ],
				],
				'title_field' => '{{{ tab_title }}}',
			]
		);

		$this->end_controls_section();

		// Style Tab - Headers
		$this->start_controls_section(
			'section_style_headers',
			[
				'label' => esc_html__( 'Tab Headers', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'active_bg',
			[
				'label' => esc_html__( 'Active Background (Pill)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ff6b00',
				'selectors' => [
					'{{WRAPPER}} .tab-header-btn.active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'active_text_color',
			[
				'label' => esc_html__( 'Active Text Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .tab-header-btn.active' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'inactive_bg',
			[
				'label' => esc_html__( 'Inactive Background', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#f1f3f5',
				'selectors' => [
					'{{WRAPPER}} .tab-header-btn' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'inactive_text_color',
			[
				'label' => esc_html__( 'Inactive Text Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#444444',
				'selectors' => [
					'{{WRAPPER}} .tab-header-btn' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'tab_gap',
			[
				'label' => esc_html__( 'Gap Between Tabs', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 0, 'max' => 50 ],
				],
				'default' => [ 'size' => 12 ],
				'selectors' => [
					'{{WRAPPER}} .tab-header-container' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function get_elementor_templates() {
		$templates = get_posts( [
			'post_type' => 'elementor_library',
			'posts_per_page' => -1,
		] );

		$options = [ '0' => esc_html__( 'Select a template', 'elementor-gallery-widget' ) ];

		if ( ! empty( $templates ) && ! is_wp_error( $templates ) ) {
			foreach ( $templates as $template ) {
				$options[ $template->ID ] = $template->post_title;
			}
		}

		return $options;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$tabs = $settings['tabs'];

		if ( empty( $tabs ) ) {
			return;
		}

		$widget_id = 'section-tabs-' . $this->get_id();
		?>
		<style>
			{{WRAPPER}} .tab-header-container {
				display: flex;
				justify-content: center;
				gap: 12px;
				margin-bottom: 40px;
				flex-wrap: wrap;
			}

			{{WRAPPER}} .tab-header-btn {
				border: none;
				padding: 15px 35px;
				border-radius: 4px;
				font-size: 1.1rem;
				font-weight: 700;
				cursor: pointer;
				transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
				background: #f1f3f5;
				color: #444444;
			}

			{{WRAPPER}} .tab-header-btn.active {
				background: #ff6b00;
				color: #ffffff;
			}

			{{WRAPPER}} .tab-content-container {
				width: 100%;
				position: relative;
			}

			{{WRAPPER}} .tab-content-item {
				display: none;
				opacity: 0;
				transition: opacity 0.5s ease;
			}

			{{WRAPPER}} .tab-content-item.active {
				display: block;
				opacity: 1;
			}
		</style>

		<div class="section-tabs-wrapper" id="<?php echo esc_attr( $widget_id ); ?>">
			<!-- Tab Headers -->
			<div class="tab-header-container">
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<button class="tab-header-btn <?php echo ( 0 === $index ) ? 'active' : ''; ?>" data-tab="<?php echo esc_attr( $index ); ?>">
						<?php echo esc_html( $tab['tab_title'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<!-- Tab Contents -->
			<div class="tab-content-container">
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<div class="tab-content-item <?php echo ( 0 === $index ) ? 'active' : ''; ?>" id="tab-content-<?php echo esc_attr( $index ); ?>">
						<?php
						if ( ! empty( $tab['template_id'] ) && '0' !== $tab['template_id'] ) {
							echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $tab['template_id'] );
						} else {
							echo '<div style="padding: 40px; border: 2px dashed #ccc; text-align: center; color: #999;">' . esc_html__( 'Please select a template for this tab.', 'elementor-gallery-widget' ) . '</div>';
						}
						?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<script>
			(function() {
				const wrapperId = '<?php echo esc_attr( $widget_id ); ?>';
				const wrapper = document.getElementById(wrapperId);
				if (!wrapper) return;

				const btns = wrapper.querySelectorAll('.tab-header-btn');
				const contents = wrapper.querySelectorAll('.tab-content-item');

				btns.forEach(btn => {
					btn.addEventListener('click', () => {
						const target = btn.getAttribute('data-tab');

						// Toggle Buttons
						btns.forEach(b => b.classList.remove('active'));
						btn.classList.add('active');

						// Toggle Contents
						contents.forEach(content => {
							content.classList.remove('active');
							content.style.opacity = '0';
						});

						const targetContent = wrapper.querySelector('#tab-content-' + target);
						if (targetContent) {
							targetContent.classList.add('active');
							setTimeout(() => {
								targetContent.style.opacity = '1';
							}, 10);
						}
					});
				});
			})();
		</script>
		<?php
	}
}
