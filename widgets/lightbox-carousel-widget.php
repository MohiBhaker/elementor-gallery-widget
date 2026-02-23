<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Elementor_Lightbox_Carousel_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lightbox_carousel';
	}

	public function get_title() {
		return esc_html__( 'Lightbox Carousel', 'elementor-gallery-widget' );
	}

	public function get_icon() {
		return 'eicon-lightbox'; // Changed icon to represent lightbox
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
			'media_type',
			[
				'label' => esc_html__( 'Media Type', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'image',
				'options' => [
					'image' => esc_html__( 'Image', 'elementor-gallery-widget' ),
					'video' => esc_html__( 'Video', 'elementor-gallery-widget' ),
				],
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__( 'Image / Thumbnail', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'dynamic' => [
					'active' => true,
				],
			]
		);

		$repeater->add_control(
			'video_file',
			[
				'label' => esc_html__( 'Video File', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'media_type' => 'video',
				'condition' => [
					'media_type' => 'video',
				],
				'dynamic' => [
					'active' => true,
				],
			]
		);

		$repeater->add_control(
			'video_external_url', // Optional fallback if they want to use external links, but user asked for upload option. Stick to upload mainly for now or offer both? User said "video upload option".
			[
				'label' => esc_html__( 'External Video URL (Optional)', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'elementor-gallery-widget' ),
				'condition' => [
					'media_type' => 'video',
					'video_file[url]!' => '', // Show if video file IS NOT set? complex condition. Let's just keep it simple with file upload as requested.
				],
				// Actually, for lightbox, usually we just need a URL. If they upload a file, we get the URL.
			]
		);


		$this->add_control(
			'carousel_items',
			[
				'label' => esc_html__( 'Carousel Items', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'media_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'media_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'media_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'media_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'media_type' => 'image', 'image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
				'title_field' => '{{{ media_type }}}',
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
				'label' => esc_html__( 'Items Style', 'elementor-gallery-widget' ),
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
				'label' => esc_html__( 'Custom Item Width', 'elementor-gallery-widget' ),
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
				'label' => esc_html__( 'Item Height', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [ 'min' => 50, 'max' => 800 ],
				],
				'selectors' => [
					'{{WRAPPER}} .smooth-carousel-item a, {{WRAPPER}} .smooth-carousel-item img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_gap',
			[
				'label' => esc_html__( 'Gap Between Items', 'elementor-gallery-widget' ),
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
					'{{WRAPPER}} .smooth-carousel-item a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		
		$this->add_control(
			'play_icon_color',
			[
				'label' => esc_html__( 'Play Icon Color', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .play-icon i' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'show_video_controls',
			[
				'label' => esc_html__( 'Show Video Controls', 'elementor-gallery-widget' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'elementor-gallery-widget' ),
				'label_off' => esc_html__( 'Hide', 'elementor-gallery-widget' ),
				'return_value' => 'yes',
				'default' => 'yes',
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
		$items = $settings['carousel_items'];

		if ( empty( $items ) ) {
			return;
		}

		// 1. Ensure we have a base sequence long enough
		$base_sequence = $items;
		while ( count( $base_sequence ) < 12 ) {
			$base_sequence = array_merge( $base_sequence, $items );
		}

		$item_count_sequence = count( $base_sequence );

		// 2. Duplicate BOTH sets for the seamless loop
		$items_extended = array_merge( $base_sequence, $base_sequence );
		
		// ID for lightbox grouping
		$widget_id = $this->get_id();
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
				flex-shrink: 0; 
				flex-grow: 0;
				transition: all 0.5s ease;
				position: relative;
				display: block; /* Ensure anchor or div behaves as block */
			}
			
			.smooth-carousel-item a {
				display: block;
				width: 100%;
				height: 100%;
				position: relative;
				overflow: hidden; /* For border radius on image */
			}
			
			.smooth-carousel-item img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
			}
			
			.video-wrapper {
				width: 100%;
				height: 100%;
				position: relative;
				cursor: pointer;
				display: block;
				background-color: #000;
			}
			
			.video-wrapper .video-thumbnail {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
				position: relative;
				z-index: 2;
			}
			
			.video-wrapper .video-player {
				position: absolute;
				top: 0;
				left: 0;
				width: 100%;
				height: 100%;
				object-fit: cover;
				background-color: #000;
				opacity: 0;
				z-index: 1;
				pointer-events: none;
			}
			
			.video-wrapper.playing .video-thumbnail,
			.video-wrapper.playing .play-icon {
				opacity: 0;
				pointer-events: none;
			}
			
			.video-wrapper.playing .video-player {
				opacity: 1;
				z-index: 3;
				pointer-events: auto;
			}
			
			.play-icon {
				position: absolute;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
				font-size: 30px;
				color: #fff;
				opacity: 0.8;
				pointer-events: none;
				z-index: 4;
				text-shadow: 0 0 10px rgba(0,0,0,0.5);
				transition: opacity 0.3s ease;
			}
			
			.video-thumbnail {
				transition: opacity 0.3s ease;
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
			/* Only pause if we want interaction. Usually yes. */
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
				<?php foreach ( $items_extended as $item ) : 
					$media_type = $item['media_type'];
					$img_url = isset($item['image']['url']) ? $item['image']['url'] : '';
					
					// Determine content to show in lightbox
					$lightbox_content = $img_url; // Default to image
					$is_video = false;
					
					if ( 'video' === $media_type ) {
						$is_video = true;
						if ( ! empty( $item['video_file']['url'] ) ) {
							$lightbox_content = $item['video_file']['url'];
						}
					}
					
					?>
					<div class="smooth-carousel-item" data-media-type="<?php echo esc_attr( $media_type ); ?>">
						<?php if ( $img_url && ! $is_video ) : ?>
							<!-- Image item with lightbox -->
							<a href="<?php echo esc_url( $img_url ); ?>" 
							   data-elementor-open-lightbox="yes" 
							   data-elementor-lightbox-slideshow="<?php echo esc_attr( $widget_id ); ?>"
							   >
								<img src="<?php echo esc_url( $img_url ); ?>" alt="Carousel Item">
							</a>
						<?php elseif ( $img_url && $is_video ) : ?>
							<!-- Video with poster image -->
							<div class="video-wrapper" data-video-url="<?php echo esc_url( $lightbox_content ); ?>">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="Video Thumbnail" class="video-thumbnail">
								<div class="play-icon">
									<i class="eicon-play" aria-hidden="true"></i>
								</div>
								<video src="<?php echo esc_url( $lightbox_content ); ?>" 
									   class="video-player"
									   <?php echo ( 'yes' === $settings['show_video_controls'] ) ? 'controls' : ''; ?>
									   preload="metadata"
									   playsinline>
								</video>
							</div>
						<?php elseif ( $is_video && ! empty( $item['video_file']['url'] ) ) : ?>
							<!-- Video without poster - show video element -->
							<div class="video-wrapper" data-video-url="<?php echo esc_url( $lightbox_content ); ?>">
								<video src="<?php echo esc_url( $item['video_file']['url'] ); ?>" 
									   muted 
									   loop 
									   playsinline 
									   onmouseover="this.play()" 
									   onmouseout="this.pause()" 
									   class="video-thumbnail"
									   style="width: 100%; height: 100%; object-fit: cover; display: block;">
								</video>
								<div class="play-icon">
									<i class="eicon-play" aria-hidden="true"></i>
								</div>
								<video src="<?php echo esc_url( $lightbox_content ); ?>" 
									   class="video-player"
									   <?php echo ( 'yes' === $settings['show_video_controls'] ) ? 'controls' : ''; ?>
									   preload="metadata"
									   playsinline>
								</video>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>


		<script>
		(function($) {
			function initLightboxCarousel<?php echo $widget_id; ?>() {
				var widgetId = '<?php echo $widget_id; ?>';
				var $widget = $('.elementor-element-' + widgetId);
				var $track = $widget.find('.smooth-carousel-track');
				
				// Handle video wrapper clicks
				$widget.find('.smooth-carousel-item .video-wrapper').off('click').on('click', function(e) {
					e.preventDefault();
					e.stopPropagation();
					
					var $wrapper = $(this);
					var $thumbnail = $wrapper.find('.video-thumbnail');
					var $playIcon = $wrapper.find('.play-icon');
					var $player = $wrapper.find('.video-player');
					
					// Toggle between thumbnail and player using class
					if ($wrapper.hasClass('playing')) {
						// Video is playing, pause it
						$player[0].pause();
						$wrapper.removeClass('playing');
						
						// Resume carousel animation
						$track.css('animation-play-state', 'running');
					} else {
						// Ensure controls are visible
						$player.attr('controls', 'controls');
						
						// Wait for video to actually start playing before switching visibility
						$player.one('playing', function() {
							$wrapper.addClass('playing');
							// Pause carousel animation
							$track.css('animation-play-state', 'paused');
						});
						
						// Start playing
						var playPromise = $player[0].play();
						
						if (playPromise !== undefined) {
							playPromise.catch(function(error) {
								console.log('Video play failed:', error);
								$wrapper.removeClass('playing');
							});
						}
					}
				});
				
				// Handle video ended event
				$widget.find('.smooth-carousel-item .video-player').off('ended').on('ended', function() {
					var $player = $(this);
					var $wrapper = $player.closest('.video-wrapper');
					
					// Return to thumbnail view
					$wrapper.removeClass('playing');
					
					// Resume carousel animation
					$track.css('animation-play-state', 'running');
				});
			}
			
			// Initialize on document ready
			$(document).ready(function() {
				initLightboxCarousel<?php echo $widget_id; ?>();
			});
			
			// Re-initialize when Elementor frontend loads (for editor preview)
			$(window).on('elementor/frontend/init', function() {
				initLightboxCarousel<?php echo $widget_id; ?>();
			});
		})(jQuery);
		</script>
		<?php
	}
}
