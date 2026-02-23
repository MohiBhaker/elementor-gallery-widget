<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Tabbed_Gallery_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'tabbed_gallery';
	}

	public function get_title() {
		return esc_html__( 'Tabbed Gallery Pro', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		// Content Tab - Projects
		$this->start_controls_section(
			'section_projects',
			[
				'label' => esc_html__( 'Projects Gallery', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'title',
			[
				'label' => esc_html__( 'Project Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Dazzle House Salon', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Project Description', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Complete Digital Makeover: Website & Brand Design for The Dazzle House', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'category_label',
			[
				'label' => esc_html__( 'Category Names (Comma Separated)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Graphic Design', 'elementor-gallery-widget' ),
				'placeholder' => 'Creative, Design, Arts',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'category_id',
			[
				'label' => esc_html__( 'Category IDs (Comma Separated Slugs)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( 'Use lowercase slugs separated by commas.', 'elementor-gallery-widget' ),
				'default' => 'graphic-design',
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Project Image', 'elementor-gallery-widget' ),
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
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'projects',
			[
				'label' => esc_html__( 'Projects List', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'title' => 'Project 1', 'category_label' => 'Graphic Design', 'category_id' => 'graphic-design' ],
					[ 'title' => 'Project 2', 'category_label' => 'Web Design', 'category_id' => 'web-design' ],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();

		// Content Tab - Layout
		$this->start_controls_section(
			'section_layout',
			[
				'label' => esc_html__( 'Layout Options', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout_type',
			[
				'label' => esc_html__( 'Layout Type', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => [
					'grid' => esc_html__( 'Grid', 'elementor-gallery-widget' ),
					'masonry' => esc_html__( 'Masonry', 'elementor-gallery-widget' ),
				],
				'prefix_class' => 'gallery-layout-',
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label' => esc_html__( 'Columns', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '3',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
				'selectors' => [
					'{{WRAPPER}}.gallery-layout-grid .project-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
					'{{WRAPPER}}.gallery-layout-masonry .project-grid' => 'column-count: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			'column_gap',
			[
				'label' => esc_html__( 'Gap', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 0, 'max' => 100 ],
				],
				'default' => [ 'size' => 40 ],
				'selectors' => [
					'{{WRAPPER}}.gallery-layout-grid .project-grid' => 'gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.gallery-layout-masonry .project-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}.gallery-layout-masonry .project-card' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Filter Bar
		$this->start_controls_section(
			'section_style_filter',
			[
				'label' => esc_html__( 'Filter Bar', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'filter_active_bg',
			[
				'label' => esc_html__( 'Active Tab Background', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ff6b00',
				'selectors' => [
					'{{WRAPPER}} .filter-btn.active' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'filter_active_text',
			[
				'label' => esc_html__( 'Active Tab Text', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .filter-btn.active' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Project Cards
		$this->start_controls_section(
			'section_style_cards',
			[
				'label' => esc_html__( 'Project Cards', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'project_title_typography',
				'label' => esc_html__( 'Title Typography', 'elementor-gallery-widget' ),
				'selector' => '{{WRAPPER}} .project-title',
			]
		);

		$this->add_control(
			'arrow_color',
			[
				'label' => esc_html__( 'Arrow Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ff6b00',
				'selectors' => [
					'{{WRAPPER}} .project-arrow' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$projects = $settings['projects'];

		if ( empty( $projects ) ) {
			return;
		}

		$categories = [];
		foreach ( $projects as $project ) {
			$ids = array_map( 'trim', explode( ',', $project['category_id'] ) );
			$labels = array_map( 'trim', explode( ',', $project['category_label'] ) );
			foreach ( $ids as $index => $id ) {
				if ( ! empty( $id ) && ! isset( $categories[ $id ] ) ) {
					$label = isset( $labels[ $index ] ) ? $labels[ $index ] : ucfirst( $id );
					$categories[ $id ] = $label;
				}
			}
		}
		?>
		<style>
			.filter-container {
				display: flex;
				justify-content: center;
				gap: 15px;
				margin-bottom: 60px;
				flex-wrap: wrap;
			}

			.filter-btn {
				border: none;
				padding: 12px 30px;
				border-radius: 4px;
				font-size: 1.1rem;
				font-weight: 700;
				cursor: pointer;
				transition: all 0.3s ease;
				background: #f5f5f5;
				color: #333;
			}

			.filter-btn.active {
				background: #ff6b00;
				color: #ffffff;
			}

			.project-grid {
				width: 100%;
			}

			/* Grid Layout */
			.gallery-layout-grid .project-grid {
				display: grid;
				grid-template-columns: repeat(3, 1fr);
				gap: 40px;
			}

			/* Masonry Layout */
			.gallery-layout-masonry .project-grid {
				column-count: 3;
				column-gap: 40px;
			}

			.gallery-layout-masonry .project-card {
				break-inside: avoid;
				margin-bottom: 40px;
			}

			.project-card {
				display: flex;
				flex-direction: column;
				gap: 20px;
				opacity: 1;
				transform: scale(1);
				transition: opacity 0.5s cubic-bezier(0.23, 1, 0.32, 1), transform 0.5s cubic-bezier(0.23, 1, 0.32, 1);
				text-decoration: none;
				color: inherit;
			}

			.project-card.hidden { display: none; opacity: 0; transform: scale(0.9); }

			.project-image-wrap {
				width: 100%;
				border-radius: 24px;
				overflow: hidden;
				background: #f1f3f5;
				aspect-ratio: 4 / 3;
			}

			.project-image-wrap img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
				transition: transform 0.5s ease;
			}

			.project-card:hover .project-image-wrap img {
				transform: scale(1.05);
			}

			.project-info {
				display: flex;
				flex-direction: column;
				gap: 12px;
			}

			.project-title {
				font-size: 2rem;
				font-weight: 800;
				color: #1a1a1a;
				margin: 0;
				line-height: 1.1;
			}

			.project-description {
				font-size: 1.1rem;
				font-weight: 500;
				color: #444;
				line-height: 1.4;
			}

			.project-arrow {
				width: 50px;
				height: 50px;
				background: #ff6b00;
				border-radius: 50%;
				display: flex;
				justify-content: center;
				align-items: center;
				margin-top: 10px;
				transition: transform 0.3s ease;
			}

			.project-card:hover .project-arrow {
				transform: translateX(10px);
			}

			.project-arrow svg {
				width: 20px;
				height: 20px;
				fill: #fff;
			}
		</style>

		<div class="tabs-section" id="tabs-<?php echo esc_attr( $this->get_id() ); ?>">
			<div class="filter-container">
				<button class="filter-btn active" data-filter="all"><?php esc_html_e( 'All', 'elementor-gallery-widget' ); ?></button>
				<?php foreach ( $categories as $id => $label ) : ?>
					<button class="filter-btn" data-filter="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>

			<div class="project-grid">
				<?php foreach ( $projects as $index => $project ) : 
					$project_cat_ids = array_map( 'trim', explode( ',', $project['category_id'] ) );
					$data_categories = implode( ' ', $project_cat_ids );
					$target = $project['link']['is_external'] ? ' target="_blank"' : '';
				?>
					<a href="<?php echo esc_url( $project['link']['url'] ); ?>" class="project-card" data-category="<?php echo esc_attr( $data_categories ); ?>"<?php echo $target; ?>>
						<div class="project-image-wrap">
							<img src="<?php echo esc_url( $project['image']['url'] ); ?>" alt="<?php echo esc_attr( $project['title'] ); ?>">
						</div>
						<div class="project-info">
							<h3 class="project-title"><?php echo esc_html( $project['title'] ); ?></h3>
							<div class="project-description"><?php echo esc_html( $project['description'] ); ?></div>
							<div class="project-arrow">
								<svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<script>
			(function() {
				const widgetId = 'tabs-<?php echo esc_attr( $this->get_id() ); ?>';
				const container = document.getElementById(widgetId);
				if (!container) return;

				const filterBtns = container.querySelectorAll('.filter-btn');
				const projectCards = container.querySelectorAll('.project-card');

				filterBtns.forEach(btn => {
					btn.addEventListener('click', (e) => {
						e.preventDefault();
						filterBtns.forEach(b => b.classList.remove('active'));
						btn.classList.add('active');

						const filter = btn.getAttribute('data-filter');

						projectCards.forEach((card, index) => {
							const categories = (card.getAttribute('data-category') || '').split(' ');
							if (filter === 'all' || categories.includes(filter)) {
								card.classList.remove('hidden');
								setTimeout(() => {
									card.style.transitionDelay = `${index * 50}ms`;
									card.style.opacity = '1';
									card.style.transform = 'scale(1)';
								}, 10);
							} else {
								card.style.transitionDelay = '0ms';
								card.style.opacity = '0';
								card.style.transform = 'scale(0.9)';
								setTimeout(() => {
									card.classList.add('hidden');
								}, 400);
							}
						});
					});
				});
			})();
		</script>
		<?php
	}
}
