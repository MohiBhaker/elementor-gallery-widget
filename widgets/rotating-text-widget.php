<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Rotating_Text_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'rotating-text';
	}

	public function get_title() {
		return esc_html__( 'Rotating Text', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-animation-text';
	}

	public function get_categories() {
		return [ 'bestbrandify' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Content', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'text',
			[
				'label' => esc_html__( 'Text', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Rotating Text', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'text_background_image',
			[
				'label' => esc_html__( 'Item Background Image', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => '',
				],
			]
		);

		$repeater->add_control(
			'text_background_size',
			[
				'label' => esc_html__( 'Background Size', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => [
					'cover' => esc_html__( 'Cover', 'elementor-gallery-widget' ),
					'contain' => esc_html__( 'Contain', 'elementor-gallery-widget' ),
					'auto' => esc_html__( 'Auto', 'elementor-gallery-widget' ),
				],
				'condition' => [
					'text_background_image[url]!' => '',
				],
			]
		);

		$repeater->add_control(
			'text_background',
			[
				'label' => esc_html__( 'Item Background Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rotating-text-item-{{ID}}' => 'background-color: {{VALUE}};',
				],
			]
		);

		$repeater->add_control(
			'text_border_color',
			[
				'label' => esc_html__( 'Item Border Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rotating-text-item-{{ID}}' => 'border: 1px solid {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'texts',
			[
				'label' => esc_html__( 'Rotating Texts', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'text' => 'React', 'text_background' => '#00FFFF', 'text_border_color' => '#FFFFFF' ],
					[ 'text' => 'Bits' ],
					[ 'text' => 'Is' ],
					[ 'text' => 'Cool!' ],
				],
				'title_field' => '{{{ text }}}',
			]
		);

		$this->add_control(
			'show_corner_accents',
			[
				'label' => esc_html__( 'Show Corner Accents', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'elementor-gallery-widget' ),
				'label_off' => esc_html__( 'Hide', 'elementor-gallery-widget' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'split_by',
			[
				'label' => esc_html__( 'Split By', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'characters',
				'options' => [
					'characters' => esc_html__( 'Characters', 'elementor-gallery-widget' ),
					'words' => esc_html__( 'Words', 'elementor-gallery-widget' ),
					'lines' => esc_html__( 'Lines', 'elementor-gallery-widget' ),
				],
			]
		);

		$this->add_control(
			'rotation_interval',
			[
				'label' => esc_html__( 'Rotation Interval (ms)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 2000,
				'min' => 500,
				'max' => 10000,
				'step' => 100,
			]
		);

		$this->add_control(
			'stagger_duration',
			[
				'label' => esc_html__( 'Stagger Duration (s)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 0.025,
				'min' => 0,
				'max' => 1,
				'step' => 0.005,
			]
		);

		$this->add_control(
			'stagger_from',
			[
				'label' => esc_html__( 'Stagger From', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'first',
				'options' => [
					'first' => esc_html__( 'First', 'elementor-gallery-widget' ),
					'last' => esc_html__( 'Last', 'elementor-gallery-widget' ),
					'center' => esc_html__( 'Center', 'elementor-gallery-widget' ),
					'random' => esc_html__( 'Random', 'elementor-gallery-widget' ),
				],
			]
		);

		$this->end_controls_section();

		// Style Section
		$this->start_controls_section(
			'section_style',
			[
				'label' => esc_html__( 'Style', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label' => esc_html__( 'Alignment', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'elementor-gallery-widget' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'elementor-gallery-widget' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'elementor-gallery-widget' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .rotating-text-container' => 'justify-content: {{VALUE}};',
					'{{WRAPPER}} .rotating-text-content' => 'justify-content: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'typography',
				'selector' => '{{WRAPPER}} .rotating-text-container',
			]
		);

		$this->add_control(
			'text_color_global',
			[
				'label' => esc_html__( 'Text Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .rotating-text-element' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'main_background',
				'label' => esc_html__( 'Global Background', 'elementor-gallery-widget' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .rotating-text-container',
			]
		);

		$this->add_responsive_control(
			'main_padding',
			[
				'label' => esc_html__( 'Padding', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors' => [
					'{{WRAPPER}} .rotating-text-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'main_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .rotating-text-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$texts_data = [];
		foreach ( $settings['texts'] as $index => $item ) {
			$texts_data[] = [
				'text'   => isset( $item['text'] ) ? $item['text'] : '',
				'id'     => $item['_id'], 
				'bg'     => isset( $item['text_background'] ) ? $item['text_background'] : '',
				'border' => isset( $item['text_border_color'] ) ? $item['text_border_color'] : '',
				'image'  => isset( $item['text_background_image']['url'] ) ? $item['text_background_image']['url'] : '',
				'size'   => isset( $item['text_background_size'] ) ? $item['text_background_size'] : 'cover',
			];
		}

		if ( empty( $texts_data ) ) {
			return;
		}

		$widget_id = $this->get_id();
		$config = [
			'texts' => $texts_data,
			'rotationInterval' => $settings['rotation_interval'],
			'staggerDuration' => $settings['stagger_duration'],
			'staggerFrom' => $settings['stagger_from'],
			'splitBy' => $settings['split_by'],
			'showAccents' => $settings['show_corner_accents'] === 'yes',
		];
		?>
		<style>
			.rotating-text-container {
				display: flex;
				position: relative;
				overflow: hidden;
				min-height: 1.5em; 
				justify-content: center; /* Default center */
				align-items: center;
				width: 100%;
			}

			.rotating-text-content {
				display: grid;
				grid-template-areas: "stack";
				width: 100%;
				justify-content: inherit;
				align-items: center;
				position: relative;
			}

			.rotating-text-wrapper {
				grid-area: stack;
				display: flex;
				flex-wrap: wrap;
				width: 100%;
				justify-content: inherit;
				align-items: center;
				transition: opacity 0.4s ease;
				padding: 15px 30px;
				box-sizing: border-box;
				position: relative;
				background-repeat: no-repeat;
				background-position: center;
			}

			/* Corner Accents */
			.rotating-text-accent {
				position: absolute;
				width: 6px;
				height: 6px;
				background: #fff;
				border: 1px solid #000;
				z-index: 5;
			}
			.accent-tl { top: -3px; left: -3px; }
			.accent-tr { top: -3px; right: -3px; }
			.accent-bl { bottom: -3px; left: -3px; }
			.accent-br { bottom: -3px; right: -3px; }

			.rotating-text-wrapper.exit {
				opacity: 0;
				pointer-events: none;
			}

			.text-rotate-sr-only {
				position: absolute;
				width: 1px;
				height: 1px;
				padding: 0;
				margin: -1px;
				overflow: hidden;
				clip: rect(0, 0, 0, 0);
				white-space: nowrap;
				border: 0;
			}

			.text-rotate-word {
				display: inline-flex;
				align-items: center;
				white-space: pre; /* Crucial for space preservation */
			}

			.text-rotate-lines {
				display: flex;
				flex-direction: column;
				width: 100%;
			}

			.rotating-text-element {
				display: inline-block;
				opacity: 0;
				transform: translateY(100%);
				transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.4s ease;
			}

			.active .rotating-text-element {
				opacity: 1;
				transform: translateY(0);
			}

			.exit .rotating-text-element {
				opacity: 0;
				transform: translateY(-120%);
			}

			.text-rotate-space {
				white-space: pre;
				display: inline-block;
			}
		</style>

		<div id="rotating-text-<?php echo esc_attr( $widget_id ); ?>" class="rotating-text-container" data-config='<?php echo esc_attr( json_encode( $config ) ); ?>'>
			<span class="text-rotate-sr-only"><?php echo esc_html( $texts_data[0]['text'] ); ?></span>
			<div class="rotating-text-content" aria-hidden="true"></div>
		</div>

		<script>
		(function($) {
			const initWidget = function($scope) {
				console.log('Rotating Text: Initializing widget', $scope.data('id'));
				const $container = $scope.find('.rotating-text-container');
				if (!$container.length) {
					console.error('Rotating Text: Container not found');
					return;
				}
				
				// Clear existing state for live preview support
				const oldInterval = $container.data('interval-id');
				if (oldInterval) {
					console.log('Rotating Text: Clearing old interval');
					clearInterval(oldInterval);
				}

				const config = $container.data('config');
				console.log('Rotating Text Config:', config);
				
				const $content = $container.find('.rotating-text-content');
				$content.empty(); // Clear content for re-init
				
				let currentIndex = 0;

				function splitText(text, splitBy) {
					if (!text) return [{ parts: [''], needsSpace: false }];
					if (splitBy === 'characters') {
						const words = text.split(' ');
						return words.map((word, i) => ({
							parts: Array.from(word),
							needsSpace: i !== words.length - 1
						}));
					} else if (splitBy === 'words') {
						return [{ parts: text.split(' '), needsSpace: false }];
					} else if (splitBy === 'lines') {
						return [{ parts: [text], needsSpace: false }];
					}
					return [{ parts: [text], needsSpace: false }];
				}

				function getStaggerDelay(index, total, staggerFrom, staggerDuration) {
					if (staggerFrom === 'first') return index * staggerDuration;
					if (staggerFrom === 'last') return (total - 1 - index) * staggerDuration;
					if (staggerFrom === 'center') return Math.abs(Math.floor(total / 2) - index) * staggerDuration;
					if (staggerFrom === 'random') return Math.random() * total * staggerDuration;
					return index * staggerDuration;
				}

				function updateText() {
					if (!config.texts || !config.texts.length) {
						console.warn('Rotating Text: No texts found in config');
						return;
					}
					
					const itemData = config.texts[currentIndex];
					console.log('Rotating Text: Updating to index', currentIndex, itemData.text);
					
					const words = splitText(itemData.text, config.splitBy);
					
					const $newWrapper = $('<div></div>')
						.addClass('rotating-text-wrapper')
						.addClass(config.splitBy === 'lines' ? 'text-rotate-lines' : 'text-rotate')
						.addClass('rotating-text-item-' + itemData.id);
					
					// Apply Inline Styles from Repeater
					if (itemData.bg) $newWrapper.css('background-color', itemData.bg);
					if (itemData.border) $newWrapper.css('border', '1px solid ' + itemData.border);
					if (itemData.image) $newWrapper.css('background-image', 'url(' + itemData.image + ')');
					if (itemData.size) $newWrapper.css('background-size', itemData.size);

					if (config.showAccents) {
						$newWrapper.append('<div class="rotating-text-accent accent-tl"></div>');
						$newWrapper.append('<div class="rotating-text-accent accent-tr"></div>');
						$newWrapper.append('<div class="rotating-text-accent accent-bl"></div>');
						$newWrapper.append('<div class="rotating-text-accent accent-br"></div>');
					}
					
					let totalParts = 0;
					if (config.splitBy === 'characters') {
						words.forEach(w => totalParts += w.parts.length);
					} else if (config.splitBy === 'words') {
						totalParts = words[0].parts.length;
					} else {
						totalParts = (words[0] && words[0].parts) ? words[0].parts.length : 1;
					}

					let globalPartIndex = 0;
					words.forEach((wordObj, wordIdx) => {
						const $wordSpan = $('<span></span>').addClass('text-rotate-word');
						
						if (config.splitBy === 'characters') {
							wordObj.parts.forEach((part, partIdx) => {
								const delay = getStaggerDelay(globalPartIndex, totalParts, config.staggerFrom, config.staggerDuration);
								const $partSpan = $('<span></span>')
									.addClass('rotating-text-element')
									.text(part)
									.css('transition-delay', delay + 's');
								
								$wordSpan.append($partSpan);
								globalPartIndex++;
							});
						} else {
							wordObj.parts.forEach((part, partIdx) => {
								const delay = getStaggerDelay(globalPartIndex, totalParts, config.staggerFrom, config.staggerDuration);
								const $partSpan = $('<span></span>')
									.addClass('rotating-text-element')
									.text(part)
									.css('transition-delay', delay + 's');
								
								$wordSpan.append($partSpan);
								globalPartIndex++;
							});
						}
						
						$newWrapper.append($wordSpan);
						if (wordObj.needsSpace) {
							$newWrapper.append($('<span>&nbsp;</span>').addClass('text-rotate-space'));
						}
					});

					// Handle Outgoing
					const $oldWrapper = $content.children().not('.exit');
					$oldWrapper.addClass('exit');
					
					// Add new
					$content.append($newWrapper);
					
					// Trigger Entrance
					setTimeout(() => {
						$newWrapper.addClass('active');
					}, 50);

					// Remove old after transition
					setTimeout(() => {
						$oldWrapper.remove();
					}, 1000);

					currentIndex = (currentIndex + 1) % config.texts.length;
				}

				updateText();
				const interval = setInterval(updateText, config.rotationInterval);
				$container.data('interval-id', interval);

				// Elementor Live Preview Hook
				if (window.elementor) {
					$container.on('remove', () => {
						console.log('Rotating Text: Widget removed, clearing interval');
						clearInterval(interval);
					});
				}
			};

			$(window).on('elementor/frontend/init', function() {
				elementorFrontend.hooks.addAction('frontend/element_ready/rotating-text.default', initWidget);
			});
		})(jQuery);
		</script>
		<?php
	}
}
