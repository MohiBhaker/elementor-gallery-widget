<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Fanned_Gallery_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'fanned_gallery';
	}

	public function get_title() {
		return esc_html__( 'Fanned Gallery', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-image-rollover';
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
			'title',
			[
				'label' => esc_html__( 'Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'A place to display your masterpiece', 'elementor-gallery-widget' ),
			]
		);

		$this->add_control(
			'subtext',
			[
				'label' => esc_html__( 'Subtext', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Artists can display their masterpieces, and buyers can discover and purchase works that resonate with them.', 'elementor-gallery-widget' ),
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'item_title',
			[
				'label' => esc_html__( 'Title', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Item Title', 'elementor-gallery-widget' ),
				'label_block' => true,
			]
		);

		$repeater->add_control(
			'item_score',
			[
				'label' => esc_html__( 'Score/Rating', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '8.6', 'elementor-gallery-widget' ),
			]
		);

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

		$this->add_control(
			'gallery_items',
			[
				'label' => esc_html__( 'Gallery Images (Exactly 5 recommended)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'item_title' => 'The Crown', 'item_score' => '8.6', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'item_title' => 'Stranger Things', 'item_score' => '9.1', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'item_title' => 'The Witcher', 'item_score' => '8.2', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'item_title' => 'Breaking Bad', 'item_score' => '9.5', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'item_title' => 'Dark', 'item_score' => '8.8', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
				'title_field' => 'Gallery Item',
			]
		);

		$this->end_controls_section();

		// Style Tab - Title
		$this->start_controls_section(
			'section_style_title',
			[
				'label' => esc_html__( 'Title', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Text Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .fanned-hero-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .fanned-hero-title',
			]
		);

		$this->add_responsive_control(
			'title_margin',
			[
				'label' => esc_html__( 'Margin Bottom', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'selectors' => [
					'{{WRAPPER}} .fanned-hero-title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Subtext
		$this->start_controls_section(
			'section_style_subtext',
			[
				'label' => esc_html__( 'Subtext', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'subtext_color',
			[
				'label' => esc_html__( 'Text Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .fanned-subtext' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'subtext_typography',
				'selector' => '{{WRAPPER}} .fanned-subtext',
			]
		);

		$this->add_responsive_control(
			'subtext_max_width',
			[
				'label' => esc_html__( 'Max Width', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .fanned-subtext' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		// Style Tab - Gallery
		$this->start_controls_section(
			'section_style_gallery',
			[
				'label' => esc_html__( 'Gallery Items', 'elementor-gallery-widget' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'item_width',
			[
				'label' => esc_html__( 'Item Width', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 100, 'max' => 500 ],
				],
				'selectors' => [
					'{{WRAPPER}} .gallery-item' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'container_height',
			[
				'label' => esc_html__( 'Container Height', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'range' => [
					'px' => [ 'min' => 200, 'max' => 800 ],
				],
				'selectors' => [
					'{{WRAPPER}} .gallery-container' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'item_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors' => [
					'{{WRAPPER}} .gallery-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'mobile_animation',
			[
				'label' => esc_html__( 'Mobile Animation', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'swipe',
				'options' => [
					'swipe' => esc_html__( 'Horizontal Swipe', 'elementor-gallery-widget' ),
					'shuffle' => esc_html__( 'Card Shuffle', 'elementor-gallery-widget' ),
				],
				'prefix_class' => 'fanned-mobile-',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items = $settings['gallery_items'];

		if ( empty( $items ) ) {
			return;
		}
		?>
		<style>
			.gallery-container {
				position: relative;
				height: 500px;
				width: 100%;
				display: flex;
				justify-content: center;
				align-items: center;
				margin-bottom: 40px;
			}

			.gallery-item {
				position: absolute;
				width: 240px;
				aspect-ratio: 0.75 / 1;
				border-radius: 20px;
				overflow: hidden;
				box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
				background: #1a1a1a;
				transform-origin: center bottom;
				opacity: 0;
				transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1),
					z-index 0s,
					opacity 0.6s ease;
			}

			.gallery-item img {
				width: 100%;
				height: 100%;
				object-fit: cover;
			}

			.item-badge {
				position: absolute;
				top: 15px;
				right: 15px;
				background: rgba(255, 255, 255, 0.2);
				backdrop-filter: blur(10px);
				-webkit-backdrop-filter: blur(10px);
				color: #fff;
				padding: 4px 12px;
				border-radius: 20px;
				font-size: 14px;
				font-weight: 600;
				border: 1px solid rgba(255, 255, 255, 0.1);
				z-index: 2;
				box-shadow: 0 4px 10px rgba(0,0,0,0.2);
			}

			.item-overlay {
				position: absolute;
				bottom: 0;
				left: 0;
				width: 100%;
				padding: 40px 20px 20px;
				background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 60%, transparent 100%);
				color: #fff;
				z-index: 2;
			}

			.item-card-title {
				margin: 0;
				font-size: 18px;
				font-weight: 500;
				letter-spacing: 0.5px;
			}

			@keyframes fanOut1 { 0% { transform: translate(0, 0) rotate(0); opacity: 0; } 100% { transform: translate(-180%, 30px) rotate(-15deg); opacity: 1; } }
			@keyframes fanOut2 { 0% { transform: translate(0, 0) rotate(0); opacity: 0; } 100% { transform: translate(-90%, 10px) rotate(-7deg); opacity: 1; } }
			@keyframes fanOut3 { 0% { transform: translate(0, 0) rotate(0); opacity: 0; } 100% { transform: translate(0, -10px) rotate(0); opacity: 1; } }
			@keyframes fanOut4 { 0% { transform: translate(0, 0) rotate(0); opacity: 0; } 100% { transform: translate(90%, 10px) rotate(7deg); opacity: 1; } }
			@keyframes fanOut5 { 0% { transform: translate(0, 0) rotate(0); opacity: 0; } 100% { transform: translate(180%, 30px) rotate(15deg); opacity: 1; } }

			.{{WRAPPER}} .item-0 { animation: fanOut1 1.2s cubic-bezier(0.23, 1, 0.32, 1) 0.2s forwards; z-index: 10; }
			.{{WRAPPER}} .item-1 { animation: fanOut2 1.2s cubic-bezier(0.23, 1, 0.32, 1) 0.3s forwards; z-index: 20; }
			.{{WRAPPER}} .item-2 { animation: fanOut3 1.2s cubic-bezier(0.23, 1, 0.32, 1) 0.4s forwards; z-index: 30; }
			.{{WRAPPER}} .item-3 { animation: fanOut4 1.2s cubic-bezier(0.23, 1, 0.32, 1) 0.5s forwards; z-index: 20; }
			.{{WRAPPER}} .item-4 { animation: fanOut5 1.2s cubic-bezier(0.23, 1, 0.32, 1) 0.6s forwards; z-index: 10; }

			.fanned-hero-title {
				font-weight: 800;
				line-height: 1.1;
				letter-spacing: -0.04em;
				opacity: 0;
				transform: translateY(30px);
				animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) forwards;
				text-align: center;
			}

			.fanned-subtext {
				text-align: center;
				margin: 0 auto;
				opacity: 0;
				transform: translateY(20px);
				animation: fadeInUp 0.8s cubic-bezier(0.23, 1, 0.32, 1) 1s forwards;
			}

			@keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

			@media (max-width: 1024px) {
				/* Default Swipe Styles */
				.fanned-mobile-swipe .gallery-container { 
					height: auto; 
					display: flex;
					overflow-x: auto;
					scroll-snap-type: x mandatory;
					padding: 40px 20px;
					gap: 15px;
					justify-content: flex-start;
					-ms-overflow-style: none;
					scrollbar-width: none;
				}
				.fanned-mobile-swipe .gallery-container::-webkit-scrollbar { display: none; }
				.fanned-mobile-swipe .gallery-item { 
					position: relative; 
					flex: 0 0 80%;
					width: auto;
					scroll-snap-align: center;
					animation: none !important;
					opacity: 1;
					transform: none !important;
				}
				.fanned-mobile-swipe .item-0 { transform: rotate(-5deg) translateY(10px) !important; }
				.fanned-mobile-swipe .item-1 { transform: rotate(-2deg) translateY(5px) !important; }
				.fanned-mobile-swipe .item-2 { transform: rotate(0deg) !important; }
				.fanned-mobile-swipe .item-3 { transform: rotate(2deg) translateY(5px) !important; }
				.fanned-mobile-swipe .item-4 { transform: rotate(5deg) translateY(10px) !important; }

				/* Shuffle Styles */
				.fanned-mobile-shuffle .gallery-container {
					height: 480px;
					position: relative;
					overflow: visible;
					cursor: grab;
					perspective: 1000px;
					touch-action: none;
				}
				.fanned-mobile-shuffle .gallery-container:active {
					cursor: grabbing;
				}
				.fanned-mobile-shuffle .gallery-item {
					position: absolute;
					top: 50%;
					left: 50%;
					transform: translate(-50%, -50%);
					transition: transform 0.4s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.4s ease;
					animation: none !important;
					opacity: 1;
					width: 280px;
					z-index: 1;
					pointer-events: none;
					user-select: none;
				}
				.fanned-mobile-shuffle .gallery-item.dragging {
					transition: none;
				}
				.fanned-mobile-shuffle .gallery-item:last-child {
					pointer-events: auto;
				}
				.fanned-mobile-shuffle .gallery-item.shuffling {
					transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1), opacity 0.4s ease;
					opacity: 0 !important;
					pointer-events: none;
				}
			}
		</style>

		<div class="fanned-gallery-wrapper {{WRAPPER}}">
			<h1 class="fanned-hero-title"><?php echo esc_html( $settings['title'] ); ?></h1>
			
			<div class="gallery-container">
				<?php foreach ( $items as $index => $item ) : ?>
					<div class="gallery-item item-<?php echo esc_attr( $index ); ?>">
						<?php if ( ! empty( $item['item_score'] ) ) : ?>
							<div class="item-badge"><?php echo esc_html( $item['item_score'] ); ?></div>
						<?php endif; ?>
						
						<img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="<?php echo esc_attr( $item['item_title'] ); ?>">

						<div class="item-overlay">
							<h3 class="item-card-title"><?php echo esc_html( $item['item_title'] ); ?></h3>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<p class="fanned-subtext"><?php echo esc_html( $settings['subtext'] ); ?></p>
		</div>
		<script>
			(function() {
				function initShuffle($scope) {
					const wrapper = $scope ? $scope[0] : document.querySelector('.{{WRAPPER}}');
					if (!wrapper) return;
					
					const mainWidget = wrapper.closest('.elementor-widget-fanned_gallery');
					const isShuffleMode = mainWidget && mainWidget.classList.contains('fanned-mobile-shuffle');
					if (!isShuffleMode && !wrapper.classList.contains('fanned-mobile-shuffle')) return;

					const container = wrapper.querySelector('.gallery-container');
					if (!container) return;

					// Reset state if re-initializing
					let items = Array.from(container.querySelectorAll('.gallery-item'));
					let isAnimating = false;
					let startX = null, startY = null, moveX = 0, moveY = 0;
					let rotation = 0;
					let startTime = 0;

					function updateStack() {
						items.forEach((item, i) => {
							const depth = items.length - 1 - i;
							item.style.zIndex = i;
							
							if (depth === 0) {
								item.style.transform = 'translate(-50%, -50%) scale(1) rotate(0deg)';
								item.style.opacity = '1';
								item.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.4)';
								item.style.pointerEvents = 'auto';
							} else {
								const rot = (depth % 2 === 0 ? 1 : -1) * (depth * 4);
								const xOff = (depth % 2 === 0 ? 1 : -1) * (depth * 10);
								const yOff = depth * 8;
								item.style.transform = `translate(calc(-50% + ${xOff}px), calc(-50% + ${yOff}px)) scale(${1 - depth * 0.05}) rotate(${rot}deg)`;
								item.style.opacity = depth > 3 ? '0' : '1';
								item.style.boxShadow = 'none';
								item.style.pointerEvents = 'none';
							}
						});
					}

					function swipeOut(direction) {
						if (isAnimating) return;
						isAnimating = true;

						const topItem = items[items.length - 1];
						const flyX = direction * window.innerWidth * 1.2;
						const flyRot = direction * 20;

						topItem.classList.add('shuffling');
						topItem.style.transform = `translate(calc(-50% + ${flyX}px), calc(-50% - 50px)) rotate(${flyRot}deg)`;
						topItem.style.opacity = '0';

						setTimeout(() => {
							topItem.classList.remove('shuffling');
							topItem.style.transform = ''; 
							items.unshift(items.pop());
							updateStack();
							setTimeout(() => { isAnimating = false; }, 300);
						}, 400);
					}

					function handleStart(e) {
						if (isAnimating) return;
						const touch = e.type.includes('touch') ? e.touches[0] : e;
						startX = touch.clientX;
						startY = touch.clientY;
						startTime = Date.now();
						moveX = 0;
						moveY = 0;
						
						const topItem = items[items.length - 1];
						topItem.style.transition = 'none';
						topItem.classList.add('dragging');
					}

					function handleMove(e) {
						if (isAnimating || startX === null) return;
						const touch = e.type.includes('touch') ? e.touches[0] : e;
						moveX = touch.clientX - startX;
						moveY = touch.clientY - startY;
						rotation = moveX / 15;

						const topItem = items[items.length - 1];
						topItem.style.transform = `translate(calc(-50% + ${moveX}px), calc(-50% + ${moveY}px)) rotate(${rotation}deg)`;
						
						if (e.cancelable) e.preventDefault();
					}

					function handleEnd() {
						if (isAnimating || startX === null) return;
						const topItem = items[items.length - 1];
						topItem.classList.remove('dragging');
						topItem.style.transition = '';

						const duration = Date.now() - startTime;
						const velocity = Math.abs(moveX) / duration;

						if (Math.abs(moveX) > 80 || (velocity > 0.5 && Math.abs(moveX) > 20)) {
							swipeOut(moveX >= 0 ? 1 : -1);
						} else if (Math.abs(moveX) < 10 && Math.abs(moveY) < 10) {
							// It was a click/tap
							swipeOut(1);
						} else {
							// Snap back
							topItem.style.transform = 'translate(-50%, -50%) scale(1) rotate(0deg)';
						}

						startX = null;
						startY = null;
					}

					updateStack();

					container.addEventListener('mousedown', handleStart);
					window.addEventListener('mousemove', handleMove);
					window.addEventListener('mouseup', handleEnd);

					container.addEventListener('touchstart', handleStart, { passive: false });
					container.addEventListener('touchmove', handleMove, { passive: false });
					container.addEventListener('touchend', handleEnd);
				}

				// Elementor Frontend Init
				window.addEventListener('elementor/frontend/init', () => {
					elementorFrontend.hooks.addAction('frontend/element_ready/fanned_gallery.default', initShuffle);
				});

				// Fallback for non-elementor or initial load
				if (document.readyState === 'loading') {
					document.addEventListener('DOMContentLoaded', () => initShuffle());
				} else {
					initShuffle();
				}
			})();
		</script>
		<?php
	}
}
