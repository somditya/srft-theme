<?php
/**
 * Functions and definitions
 *
 * Theme function file
 */

// This theme requires WordPress 5.3 or later.
if ( version_compare( $GLOBALS['wp_version'], '5.3', '<' ) ) {
	require get_template_directory() . '/inc/back-compat.php';
}

if ( ! function_exists( 'twenty_twenty_one_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 *
	 * @since Twenty Twenty-One 1.0
	 *
	 * @return void
	 */
	function twenty_twenty_one_setup() {

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * This theme does not use a hard-coded <title> tag in the document head,
		 * WordPress will provide it for us.
		 */
		add_theme_support( 'title-tag' );
		add_theme_support( 'Video' );

		/**
		 * Add post-formats support.
		 */
		add_theme_support(
			'post-formats',
			array(
				'link',
				'aside',
				'gallery',
				'image',
				'quote',
				'status',
				'video',
				'audio',
				'chat',
			)
		);

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1568, 9999 );

		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary menu', 'twentytwentyone' ),
				'footer'  => esc_html__( 'Secondary menu', 'twentytwentyone' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		/*
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		$logo_width  = 300;
		$logo_height = 100;

		add_theme_support(
			'custom-logo',
			array(
				'height'               => $logo_height,
				'width'                => $logo_width,
				'flex-width'           => true,
				'flex-height'          => true,
				'unlink-homepage-logo' => true,
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Add support for Block Styles.
		add_theme_support( 'wp-block-styles' );

		// Add support for full and wide align images.
		add_theme_support( 'align-wide' );

		// Add support for editor styles.
		add_theme_support( 'editor-styles' );
		$background_color = get_theme_mod( 'background_color', 'D1E4DD' );
		if ( 127 > Twenty_Twenty_One_Custom_Colors::get_relative_luminance_from_hex( $background_color ) ) {
			add_theme_support( 'dark-editor-style' );
		}

		$editor_stylesheet_path = './assets/css/style-editor.css';

		// Note, the is_IE global variable is defined by WordPress and is used
		// to detect if the current browser is internet explorer.
		global $is_IE;
		if ( $is_IE ) {
			$editor_stylesheet_path = './assets/css/ie-editor.css';
		}

		// Enqueue editor styles.
		add_editor_style( $editor_stylesheet_path );

		// Add custom editor font sizes.
		add_theme_support(
			'editor-font-sizes',
			array(
				array(
					'name'      => esc_html__( 'Extra small', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XS', 'Font size', 'twentytwentyone' ),
					'size'      => 16,
					'slug'      => 'extra-small',
				),
				array(
					'name'      => esc_html__( 'Small', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'S', 'Font size', 'twentytwentyone' ),
					'size'      => 18,
					'slug'      => 'small',
				),
				array(
					'name'      => esc_html__( 'Normal', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'M', 'Font size', 'twentytwentyone' ),
					'size'      => 20,
					'slug'      => 'normal',
				),
				array(
					'name'      => esc_html__( 'Large', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'L', 'Font size', 'twentytwentyone' ),
					'size'      => 24,
					'slug'      => 'large',
				),
				array(
					'name'      => esc_html__( 'Extra large', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XL', 'Font size', 'twentytwentyone' ),
					'size'      => 40,
					'slug'      => 'extra-large',
				),
				array(
					'name'      => esc_html__( 'Huge', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XXL', 'Font size', 'twentytwentyone' ),
					'size'      => 96,
					'slug'      => 'huge',
				),
				array(
					'name'      => esc_html__( 'Gigantic', 'twentytwentyone' ),
					'shortName' => esc_html_x( 'XXXL', 'Font size', 'twentytwentyone' ),
					'size'      => 144,
					'slug'      => 'gigantic',
				),
			)
		);

		// Custom background color.
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'd1e4dd',
			)
		);

		// Editor color palette.
		$black     = '#000000';
		$dark_gray = '#28303D';
		$gray      = '#39414D';
		$green     = '#D1E4DD';
		$blue      = '#D1DFE4';
		$purple    = '#D1D1E4';
		$red       = '#E4D1D1';
		$orange    = '#E4DAD1';
		$yellow    = '#EEEADD';
		$white     = '#FFFFFF';

		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => esc_html__( 'Black', 'twentytwentyone' ),
					'slug'  => 'black',
					'color' => $black,
				),
				array(
					'name'  => esc_html__( 'Dark gray', 'twentytwentyone' ),
					'slug'  => 'dark-gray',
					'color' => $dark_gray,
				),
				array(
					'name'  => esc_html__( 'Gray', 'twentytwentyone' ),
					'slug'  => 'gray',
					'color' => $gray,
				),
				array(
					'name'  => esc_html__( 'Green', 'twentytwentyone' ),
					'slug'  => 'green',
					'color' => $green,
				),
				array(
					'name'  => esc_html__( 'Blue', 'twentytwentyone' ),
					'slug'  => 'blue',
					'color' => $blue,
				),
				array(
					'name'  => esc_html__( 'Purple', 'twentytwentyone' ),
					'slug'  => 'purple',
					'color' => $purple,
				),
				array(
					'name'  => esc_html__( 'Red', 'twentytwentyone' ),
					'slug'  => 'red',
					'color' => $red,
				),
				array(
					'name'  => esc_html__( 'Orange', 'twentytwentyone' ),
					'slug'  => 'orange',
					'color' => $orange,
				),
				array(
					'name'  => esc_html__( 'Yellow', 'twentytwentyone' ),
					'slug'  => 'yellow',
					'color' => $yellow,
				),
				array(
					'name'  => esc_html__( 'White', 'twentytwentyone' ),
					'slug'  => 'white',
					'color' => $white,
				),
			)
		);

		add_theme_support(
			'editor-gradient-presets',
			array(
				array(
					'name'     => esc_html__( 'Purple to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'purple-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to purple', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'yellow-to-purple',
				),
				array(
					'name'     => esc_html__( 'Green to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $green . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'green-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to green', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $green . ' 100%)',
					'slug'     => 'yellow-to-green',
				),
				array(
					'name'     => esc_html__( 'Red to yellow', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $yellow . ' 100%)',
					'slug'     => 'red-to-yellow',
				),
				array(
					'name'     => esc_html__( 'Yellow to red', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $yellow . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'yellow-to-red',
				),
				array(
					'name'     => esc_html__( 'Purple to red', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $purple . ' 0%, ' . $red . ' 100%)',
					'slug'     => 'purple-to-red',
				),
				array(
					'name'     => esc_html__( 'Red to purple', 'twentytwentyone' ),
					'gradient' => 'linear-gradient(160deg, ' . $red . ' 0%, ' . $purple . ' 100%)',
					'slug'     => 'red-to-purple',
				),
			)
		);

		/*
		* Adds starter content to highlight the theme on fresh sites.
		* This is done conditionally to avoid loading the starter content on every
		* page load, as it is a one-off operation only needed once in the customizer.
		*/
		if ( is_customize_preview() ) {
			require get_template_directory() . '/inc/starter-content.php';
			add_theme_support( 'starter-content', twenty_twenty_one_get_starter_content() );
		}

		// Add support for responsive embedded content.
		add_theme_support( 'responsive-embeds' );

		// Add support for custom line height controls.
		add_theme_support( 'custom-line-height' );

		// Add support for link color control.
		add_theme_support( 'link-color' );

		// Add support for experimental cover block spacing.
		add_theme_support( 'custom-spacing' );

		// Add support for custom units.
		// This was removed in WordPress 5.6 but is still required to properly support WP 5.5.
		add_theme_support( 'custom-units' );

		// Remove feed icon link from legacy RSS widget.
		add_filter( 'rss_widget_feed_link', '__return_empty_string' );
	}
}
add_action( 'after_setup_theme', 'twenty_twenty_one_setup' );

/**
 * Registers widget area.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 *
 * @return void
 */
function twenty_twenty_one_widgets_init() {

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'twentytwentyone' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'twentytwentyone' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'twenty_twenty_one_widgets_init' );

/**
 * Sets the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @global int $content_width Content width.
 *
 * @return void
 */
function twenty_twenty_one_content_width() {
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters( 'twenty_twenty_one_content_width', 750 );
}
add_action( 'after_setup_theme', 'twenty_twenty_one_content_width', 0 );

/**
 * Enqueues scripts and styles.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @global bool       $is_IE
 * @global WP_Scripts $wp_scripts
 *
 * @return void
 */

/*function srfti_scripts() {

	wp_enqueue_style( 'style', get_stylesheet_uri());
  wp_enque_script('jquery');
	wp_enque_script('srfti-counterup', get_template_directory_uri(). '/assets/js/jquery.counterup.js');
	wp_enque_script('srfti-waypoints', get_template_directory_uri(). '/assets/js/jquery.waypoints.js');

} add_action('wp_enqueue_scripts', 'srft_scripts');

*/
 function twenty_twenty_one_scripts() {
	// Note, the is_IE global variable is defined by WordPress and is used
	// to detect if the current browser is internet explorer.
	global $is_IE, $wp_scripts;
	if ( $is_IE ) {
		// If IE 11 or below, use a flattened stylesheet with static values replacing CSS Variables.
		wp_enqueue_style( 'twenty-twenty-one-style', get_template_directory_uri() . '/assets/css/ie.css', array(), wp_get_theme()->get( 'Version' ) );
	} else {
		// If not IE, use the standard stylesheet.
		wp_enqueue_style( 'twenty-twenty-one-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme()->get( 'Version' ) );
	}

	// RTL styles.
	wp_style_add_data( 'twenty-twenty-one-style', 'rtl', 'replace' );

	// Print styles.
	wp_enqueue_style( 'twenty-twenty-one-print-style', get_template_directory_uri() . '/assets/css/print.css', array(), wp_get_theme()->get( 'Version' ), 'print' );

	// Threaded comment reply styles.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Register the IE11 polyfill file.
	wp_register_script(
		'twenty-twenty-one-ie11-polyfills-asset',
		get_template_directory_uri() . '/assets/js/polyfills.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	// Register the IE11 polyfill loader.
	wp_register_script(
		'twenty-twenty-one-ie11-polyfills',
		null,
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_add_inline_script(
		'twenty-twenty-one-ie11-polyfills',
		wp_get_script_polyfill(
			$wp_scripts,
			array(
				'Element.prototype.matches && Element.prototype.closest && window.NodeList && NodeList.prototype.forEach' => 'twenty-twenty-one-ie11-polyfills-asset',
			)
		)
	);

	// Main navigation scripts.
	if ( has_nav_menu( 'primary' ) ) {
		wp_enqueue_script(
			'twenty-twenty-one-primary-navigation-script',
			get_template_directory_uri() . '/assets/js/primary-navigation.js',
			array( 'twenty-twenty-one-ie11-polyfills' ),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}

	// Responsive embeds script.
	wp_enqueue_script(
		'twenty-twenty-one-responsive-embeds-script',
		get_template_directory_uri() . '/assets/js/responsive-embeds.js',
		array( 'twenty-twenty-one-ie11-polyfills' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'twenty_twenty_one_scripts' );

/**
 * Enqueues block editor script.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
 function twentytwentyone_block_editor_script() {

	wp_enqueue_script( 'twentytwentyone-editor', get_theme_file_uri( '/assets/js/editor.js' ), array( 'wp-blocks', 'wp-dom' ), wp_get_theme()->get( 'Version' ), true );
}

add_action( 'enqueue_block_editor_assets', 'twentytwentyone_block_editor_script' );

/**
 * Fixes skip link focus in IE11.
 *
 * This does not enqueue the script because it is tiny and because it is only for IE11,
 * thus it does not warrant having an entire dedicated blocking script being loaded.
 *
 * @since Twenty Twenty-One 1.0
 * @deprecated Twenty Twenty-One 1.9 Removed from wp_print_footer_scripts action.
 *
 * @link https://git.io/vWdr2
 */



function twenty_twenty_one_skip_link_focus_fix() {

	// If SCRIPT_DEBUG is defined and true, print the unminified file.
	if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
		echo '<script>';
		include get_template_directory() . '/assets/js/skip-link-focus-fix.js';
		echo '</script>';
	} else {
		// The following is minified via `npx terser --compress --mangle -- assets/js/skip-link-focus-fix.js`.
		?>
		<script>
		/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",(function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())}),!1);
		</script>
		<?php
	}
}
/* wp_admin_disable_autocomplete*/

function disable_wp_admin_autocomplete() {
?>
<script>
	document.addEventListener ("DOMContentLoaded", function()
{
	var passInput=document.getElementById("user_pass");
	var userInput=document.getElementById("user_login"); 
  if (passInput) passInput.setAttribute("autocomplete", "off");
	if (userInput) userInput.setAttribute("autocomplete", "off");
});
</script>
<?php	
}
add_action ('login_head', 'disable_wp_admin_autocomplete');

remove_action('do_robots', 'do_robots');


function add_search_button_title_script() {
	?>
	<script>
	document.addEventListener("DOMContentLoaded", function () {
			function addSearchButtonTitle() {
					document.querySelectorAll(".is-search-submit").forEach(function (button) {
							if (!button.hasAttribute("title")) {
									button.setAttribute("title", "Search");
							}
					});
			}

			// Run once on page load
			addSearchButtonTitle();

			// Observe DOM changes for dynamically added buttons
			new MutationObserver(function () {
					addSearchButtonTitle();
			}).observe(document.body, { childList: true, subtree: true });
	});
	</script>
	<?php
}
add_action('wp_footer', 'add_search_button_title_script', 100);

function ivory_search_modification() {
	?>
	<script>
	document.addEventListener("DOMContentLoaded", function () {
			// Function to remove type="text/css" from style tags
			function removeStyleType() {
					document.querySelectorAll('style').forEach(function (style) {
							if (style.getAttribute("type") === "text/css") {
									style.removeAttribute("type");
							}
					});
			}

			// Function to add title attribute to search button
			function addSearchButtonTitle() {
					document.querySelectorAll(".is-search-submit").forEach(function (button) {
							if (!button.hasAttribute("title")) {
									button.setAttribute("title", "Search");
							}
					});
			}

		function cleanSearchMarkup() {
    document.querySelectorAll(".is-search-submit").forEach(function (button) {
        let srSpan = button.querySelector(".is-screen-reader-text");
        if (srSpan) {
            srSpan.remove();
        }
        let svg = button.querySelector("svg[aria-label]");
        if (svg) {
            svg.removeAttribute("aria-label");
            svg.setAttribute("aria-hidden", "true");
        }
    });
}

			// Run both functions on page load
			removeStyleType();
			addSearchButtonTitle();
			cleanSearchMarkup();

			// More aggressive MutationObserver to detect all new elements
			const observer = new MutationObserver(function (mutations) {
					mutations.forEach(function (mutation) {
							mutation.addedNodes.forEach(function (node) {
									if (node.nodeType === 1) { // Ensure it's an element node
											if (node.tagName === "STYLE" && node.getAttribute("type") === "text/css") {
													node.removeAttribute("type");
											}
											if (node.classList.contains("is-search-submit")) {
													node.setAttribute("title", "Search");
											}
									}
							});
					});
			});

			observer.observe(document.body, { childList: true, subtree: true });
	});
	</script>
	<?php
}
add_action('wp_footer', 'ivory_search_modification', 100);



function custom_wp_login_form( $args ) {
    $args['value_remember'] = false; // Disable "Remember Me"
    return $args;
}
add_filter( 'login_form_defaults', 'custom_wp_login_form' );

function remove_remember_me_checkbox() {
	echo "<style>#rememberme {display: none !important;}</style>";
}
add_action('login_head', 'remove_remember_me_checkbox');


/* This function helps ContactForm7 name field validation */
function custom_cf7_validate_name($result, $tag) {
	$tag_name = $tag['name'];

	if ($tag_name === 'your-name') {
			$value = isset($_POST[$tag_name]) ? sanitize_text_field($_POST[$tag_name]) : '';

			if (!preg_match("/^[A-Za-z\s]+$/", $value)) {
					$result->invalidate($tag, "Only letters and spaces are allowed in the name field.");
			}
	}

	return $result;
}
add_filter('wpcf7_validate_text', 'custom_cf7_validate_name', 10, 2);
add_filter('wpcf7_validate_text*', 'custom_cf7_validate_name', 10, 2);


/* This function outputs the url and the size of ACF filed document */

function display_selected_documents( $atts ) {

    $atts = shortcode_atts(
        array(
            'id' => '',
        ),
        $atts,
        'selected_document'
    );

    $input_id = absint( $atts['id'] );

    if ( ! $input_id ) {
        return '';
    }

    $file_id       = 0;
    $document_post = null;
    $title         = '';
    $description   = '';

    /*
     * CASE 1:
     * ID is directly a Media Library attachment.
     */
    if ( get_post_type( $input_id ) === 'attachment' ) {

        $file_id = $input_id;

        $title = get_the_title(
            $file_id
        );
    }

    /*
     * CASE 2:
     * ID is a Document CPT post.
     */
    else {

        $document_post = get_post(
            $input_id
        );

        if ( ! $document_post ) {
            return '';
        }

        /*
         * Get the actual attachment ID stored
         * in the ACF "document" field.
         */
        $raw_file = get_post_meta(
            $input_id,
            'document',
            true
        );

        /*
         * Usually your ACF field stores
         * the attachment ID here.
         */
        if ( is_numeric( $raw_file ) ) {

            $file_id = absint(
                $raw_file
            );
        }

        /*
         * Fallback if ACF is returning an array.
         */
        if ( ! $file_id ) {

            $document_file = get_field(
                'document',
                $input_id
            );

            if ( is_array( $document_file ) ) {

                if ( ! empty( $document_file['ID'] ) ) {

                    $file_id = absint(
                        $document_file['ID']
                    );
                }
            }

            elseif ( is_numeric( $document_file ) ) {

                $file_id = absint(
                    $document_file
                );
            }
        }


        $title = get_the_title(
            $input_id
        );

        $description = get_field(
            'document_description',
            $input_id
        );
    }


    /*
     * Make sure the resulting ID
     * is actually an attachment.
     */
    if (
        ! $file_id ||
        get_post_type( $file_id ) !== 'attachment'
    ) {
        return '';
    }


    /*
     * Get file URL.
     */
    $file_url = wp_get_attachment_url(
        $file_id
    );

    if ( ! $file_url ) {
        return '';
    }


    /*
     * Get file size.
     */
    $file_size = '';

    $file_path = get_attached_file(
        $file_id
    );

    if (
        $file_path &&
        file_exists( $file_path )
    ) {

        $bytes = filesize(
            $file_path
        );

        if ( false !== $bytes ) {

            $file_size = size_format(
                $bytes,
                2
            );
        }
    }


    /*
     * If direct attachment has no useful title,
     * use attachment filename.
     */
    if ( ! $title ) {

        $title = get_the_title(
            $file_id
        );
    }


    ob_start();
    ?>

    <a
        class="pdf-download-link"
        href="<?php echo esc_url( $file_url ); ?>"
        target="_blank"
        rel="noopener noreferrer"
        <?php if ( $description ) : ?>
            title="<?php echo esc_attr( $description ); ?>"
        <?php endif; ?>
    >

        <?php echo esc_html( $title ); ?>

        <span
            class="pdf-icon"
            aria-hidden="true"
        ></span>

        <?php if ( $file_size ) : ?>

            <span class="file-size">
                (<?php echo esc_html( $file_size ); ?>)
            </span>

        <?php endif; ?>

        <span
            class="download-icon"
            aria-hidden="true"
        ></span>

        <span class="sr-only">
            <?php
            echo esc_html__(
                'Download PDF, opens in a new tab',
                'srft-theme'
            );
            ?>
        </span>

    </a>

    <?php

    return ob_get_clean();
}

add_shortcode(
    'selected_document',
    'display_selected_documents'
);





// Add custom fields to REST API response
// Add custom fields to REST API response
function add_custom_fields_to_json($data, $post, $request) {
	// Define an array of custom field names you want to include
	$custom_field_names = array(
			'Designation',
			'Department',	
			'Tender-Corrigendum',
			'Tender-Doc',
			'Tender-Extension',
			'Tender-ID',
			'Tender-Submission-Date'
			// Add more custom field names as needed
	);

	// Loop through the custom field names and include their values in the JSON response
	foreach ($custom_field_names as $field_name) {
			$custom_field_value = get_post_meta($post->ID, $field_name, true);
			$data->data[$field_name] = $custom_field_value;
	}

	return $data;
}

function acf_rest_api_init() {
	// Replace 'your_post_type' with your custom post type slug
	$post_types = array( 'document', 'tender', 'vacancy', 'admission' ,'faculty', 'announcement', 'news', 'award' );

	foreach ( $post_types as $post_type ) {
			register_rest_field( $post_type, 'acf', array(
					'get_callback'    => 'acf_rest_api_get_fields',
					'schema'          => null,
			) );
	}
}
add_action( 'rest_api_init', 'acf_rest_api_init' );

function acf_rest_api_get_fields( $object, $field_name, $request ) {
	return get_fields( $object['id'] );
}

add_filter('rest_prepare_post', 'add_custom_fields_to_json', 10, 3);
	
add_filter('acf/settings/remove_wp_meta_box', '__return_true'); /* To enable the default custom field while enabling the ACF features */


function enqueue_recaptcha_script() {
	wp_enqueue_script('google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_recaptcha_script');




/**
 * Enqueues non-latin language styles.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twenty_twenty_one_non_latin_languages() {
	$custom_css = twenty_twenty_one_get_non_latin_css( 'front-end' );

	if ( $custom_css ) {
		wp_add_inline_style( 'twenty-twenty-one-style', $custom_css );
	}
}
add_action( 'wp_enqueue_scripts', 'twenty_twenty_one_non_latin_languages' );

// SVG Icons class.
require get_template_directory() . '/classes/class-twenty-twenty-one-svg-icons.php';

// Custom color classes.
require get_template_directory() . '/classes/class-twenty-twenty-one-custom-colors.php';
new Twenty_Twenty_One_Custom_Colors();

// Enhance the theme by hooking into WordPress.
require get_template_directory() . '/inc/template-functions.php';

// Menu functions and filters.
require get_template_directory() . '/inc/menu-functions.php';

// Custom template tags for the theme.
require get_template_directory() . '/inc/template-tags.php';

// Customizer additions.
require get_template_directory() . '/classes/class-twenty-twenty-one-customize.php';
new Twenty_Twenty_One_Customize();

// Block Patterns.
require get_template_directory() . '/inc/block-patterns.php';

// Block Styles.
require get_template_directory() . '/inc/block-styles.php';

// Dark Mode.
require_once get_template_directory() . '/classes/class-twenty-twenty-one-dark-mode.php';
new Twenty_Twenty_One_Dark_Mode();

/**
 * Enqueues scripts for the customizer preview.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_customize_preview_init() {
	wp_enqueue_script(
		'twentytwentyone-customize-helpers',
		get_theme_file_uri( '/assets/js/customize-helpers.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	wp_enqueue_script(
		'twentytwentyone-customize-preview',
		get_theme_file_uri( '/assets/js/customize-preview.js' ),
		array( 'customize-preview', 'customize-selective-refresh', 'jquery', 'twentytwentyone-customize-helpers' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'customize_preview_init', 'twentytwentyone_customize_preview_init' );

/**
 * Enqueues scripts for the customizer.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_customize_controls_enqueue_scripts() {

	wp_enqueue_script(
		'twentytwentyone-customize-helpers',
		get_theme_file_uri( '/assets/js/customize-helpers.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'customize_controls_enqueue_scripts', 'twentytwentyone_customize_controls_enqueue_scripts' );

/**
 * Calculates classes for the main <html> element.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_the_html_classes() {
	/**
	 * Filters the classes for the main <html> element.
	 *
	 * @since Twenty Twenty-One 1.0
	 *
	 * @param string The list of classes. Default empty string.
	 */
	$classes = apply_filters( 'twentytwentyone_html_classes', '' );
	if ( ! $classes ) {
		return;
	}
	echo 'class="' . esc_attr( $classes ) . '"';
}



function register_custom_menu() {
	register_nav_menu('custom-menu', __('Custom Menu'));
}
add_action('init', 'register_custom_menu');


function add_categories_to_pages() {
	register_taxonomy_for_object_type('category', 'page');
}
add_action('init', 'add_categories_to_pages');

apply_filters( 'loginpress_remember_me', true );

/*function srft_theme_load_theme_textdomain() {
	load_theme_textdomain( 'srft-theme', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'srft_theme_load_theme_textdomain' );
*/
/**
 * Adds "is-IE" class to body if the user is on Internet Explorer.
 *
 * @since Twenty Twenty-One 1.0
 *
 * @return void
 */
function twentytwentyone_add_ie_class() {
	?>
	<script>
	if ( -1 !== navigator.userAgent.indexOf( 'MSIE' ) || -1 !== navigator.appVersion.indexOf( 'Trident/' ) ) {
		document.body.classList.add( 'is-IE' );
	}
	</script>
	<?php
}
add_action( 'wp_footer', 'twentytwentyone_add_ie_class' );

if ( ! function_exists( 'wp_get_list_item_separator' ) ) :
	/**
	 * Retrieves the list item separator based on the locale.
	 *
	 * Added for backward compatibility to support pre-6.0.0 WordPress versions.
	 *
	 * @since 6.0.0
	 */
	function wp_get_list_item_separator() {
		/* translators: Used between list items, there is a space after the comma. */
		return __( ', ', 'twentytwentyone' );
	}
endif;

/*function custom_post_type_news() {
	register_post_type('news', array(
			'labels' => array(
					'name' => __('News'),
					'singular_name' => __('News'),
			),
			'public' => true,
			'has_archive' => true,
			'rewrite' => array('slug' => 'news'),
	));
}
add_action('init', 'custom_post_type_news');*/

add_filter('wpseo_breadcrumb_links', 'custom_menu_based_breadcrumbs');

function custom_menu_based_breadcrumbs($links) {
    $menu_locations = ['primary', 'footer'];
    $menu_locations_array = get_nav_menu_locations();
    $current_id = get_the_ID();
    $custom_breadcrumbs = [];

    // Update the home label based on locale
    $home_text = (get_locale() === 'hi_IN') ? 'घर' : $links[0]['text'];
    $links[0]['text'] = $home_text;

    $menu_item_found = false;

    foreach ($menu_locations as $menu_location) {
        if (!isset($menu_locations_array[$menu_location])) {
            continue;
        }

        $menu_id = $menu_locations_array[$menu_location];
        $menu_items = wp_get_nav_menu_items($menu_id);

        if (!$menu_items) continue;

        // Build lookup for menu items
        $menu_items_by_id = [];
        foreach ($menu_items as $item) {
            $menu_items_by_id[$item->ID] = $item;
        }

        // Find matching menu item
        foreach ($menu_items as $menu_item) {
            if ((int)$menu_item->object_id === $current_id) {
                $menu_item_found = true;
                
                // Recurse up menu parents
                $breadcrumb_stack = [];

                $current_menu_item = $menu_item;
                while ($current_menu_item && $current_menu_item->menu_item_parent != 0) {
                    $parent = $menu_items_by_id[$current_menu_item->menu_item_parent];
                    array_unshift($breadcrumb_stack, [
                        'url' => $parent->url,
                        'text' => $parent->title,
                    ]);
                    $current_menu_item = $parent;
                }

                // Add current item
                $breadcrumb_stack[] = [
                    'url' => '',
                    'text' => $menu_item->title,
                ];

                $custom_breadcrumbs = array_merge($custom_breadcrumbs, $breadcrumb_stack);
                break 2;
            }
        }
    }

    // Handle custom post type "faculty"
    if (get_post_type() === 'faculty') {
        $faculty_page = get_page_by_path('faculty'); 
        $faculty_archive_link = $faculty_page ? get_permalink($faculty_page) : site_url('/faculty/');
        array_unshift($custom_breadcrumbs, [
            'url' => $faculty_archive_link,
            'text' => (get_locale() === 'hi_IN') ? 'प्रशिक्षक' : 'Faculty',
        ]);
        $menu_item_found = true; // Faculty items should show breadcrumbs
    }

    // NEW: Handle pages/posts not found in menu
    if (!$menu_item_found && (is_page() || is_single())) {
        // For pages, check if it has parent pages
        if (is_page()) {
            global $post;
            if ($post->post_parent) {
                // Build hierarchy for pages with parents
                $ancestors = array_reverse(get_post_ancestors($post->ID));
                foreach ($ancestors as $ancestor) {
                    $custom_breadcrumbs[] = [
                        'url' => get_permalink($ancestor),
                        'text' => get_the_title($ancestor),
                    ];
                }
            }
        }
        
        // For single posts, add category if available
        if (is_single() && get_post_type() === 'post') {
            $category = get_the_category();
            if (!empty($category)) {
                $custom_breadcrumbs[] = [
                    'url' => get_category_link($category[0]->term_id),
                    'text' => $category[0]->name,
                ];
            }
        }

        // Add current page/post title
        $custom_breadcrumbs[] = [
            'url' => '',
            'text' => get_the_title(),
        ];
    }

    // NEW: Handle archive pages
    if (is_category() || is_tag() || is_archive()) {
        if (is_category()) {
            $custom_breadcrumbs[] = [
                'url' => '',
                'text' => single_cat_title('', false),
            ];
        } elseif (is_tag()) {
            $custom_breadcrumbs[] = [
                'url' => '',
                'text' => single_tag_title('', false),
            ];
        } elseif (is_author()) {
            $custom_breadcrumbs[] = [
                'url' => '',
                'text' => get_the_author(),
            ];
        } elseif (is_date()) {
            if (is_year()) {
                $custom_breadcrumbs[] = [
                    'url' => '',
                    'text' => get_the_date('Y'),
                ];
            } elseif (is_month()) {
                $custom_breadcrumbs[] = [
                    'url' => get_year_link(get_the_date('Y')),
                    'text' => get_the_date('Y'),
                ];
                $custom_breadcrumbs[] = [
                    'url' => '',
                    'text' => get_the_date('F'),
                ];
            } elseif (is_day()) {
                $custom_breadcrumbs[] = [
                    'url' => get_year_link(get_the_date('Y')),
                    'text' => get_the_date('Y'),
                ];
                $custom_breadcrumbs[] = [
                    'url' => get_month_link(get_the_date('Y'), get_the_date('m')),
                    'text' => get_the_date('F'),
                ];
                $custom_breadcrumbs[] = [
                    'url' => '',
                    'text' => get_the_date('d'),
                ];
            }
        } elseif (is_post_type_archive()) {
            $post_type = get_post_type();
            $post_type_obj = get_post_type_object($post_type);
            $custom_breadcrumbs[] = [
                'url' => '',
                'text' => $post_type_obj->labels->name,
            ];
        }
    }

    // NEW: Handle search results
    if (is_search()) {
        $search_text = (get_locale() === 'hi_IN') ? 'खोज परिणाम' : 'Search Results';
        $custom_breadcrumbs[] = [
            'url' => '',
            'text' => $search_text . ': ' . get_search_query(),
        ];
    }

    // NEW: Handle 404 pages
    if (is_404()) {
        $not_found_text = (get_locale() === 'hi_IN') ? 'पृष्ठ नहीं मिला' : 'Page Not Found';
        $custom_breadcrumbs[] = [
            'url' => '',
            'text' => $not_found_text,
        ];
    }

    // Prepend home
    array_unshift($custom_breadcrumbs, $links[0]);

    return $custom_breadcrumbs;
}

function get_menu_ancestors_excluding_links($menu_item, $menu_items) {
    $ancestors = array();
    while ($menu_item->menu_item_parent != 0) {
        foreach ($menu_items as $item) {
            if ($item->ID == $menu_item->menu_item_parent) {
                $ancestors[] = array(
                    'url' => is_custom_link($item) ? '' : $item->url, // No hyperlink for custom links
                    'text' => $item->title,
                );
                $menu_item = $item;
                break;
            }
        }
    }
    return array_reverse($ancestors);
}

// Helper function to check if a menu item is a custom link
function is_custom_link($menu_item) {
    return $menu_item->type === 'custom';
}

// Convert the Yoast Breadcrumbs output wrapper into an ordered list.
add_filter( 'wpseo_breadcrumb_output_wrapper', function() {
    return 'ol';
} );

// Convert the Yoast Breadcrumbs single items into list items.
add_filter( 'wpseo_breadcrumb_single_link_wrapper', function() {
    return 'li';
} );

add_filter( 'wpseo_breadcrumb_separator', function() {
    return '';
} );

function display_global_latest_date() {
	// Query to get the latest modified post from all post types
	$args = [
			'post_type'      => ['post','document', 'tender', 'vacancy', 'admission' ,'faculty', 'announcement', 'news', 'award', 'photo'], // Add all relevant custom post types here
			'posts_per_page' => 1,
			'orderby'        => 'modified',
			'order'          => 'DESC',
	];

	$query = new WP_Query($args);

	if ($query->have_posts()) {
			$query->the_post();

			// Get the latest modified date
			$latest_date = get_the_modified_date();

			// Reset post data
			wp_reset_postdata();

			// Return the formatted output
			return '<p class="global-latest-date">' . __('Last updated on', 'srft-theme') . ': ' . esc_html($latest_date) . '</p>';
	} else {
			return '<p class="global-latest-date">' . __('No posts available.', 'srft-theme') . '</p>';
	}
}

// Create a shortcode to use this function in posts or pages
add_shortcode('global_latest_date', 'display_global_latest_date');



function get_file_details_by_id() {
	$attachment_id = isset($_GET['attachment_id']) ? intval($_GET['attachment_id']) : 0;
	if (!$attachment_id) {
			wp_send_json_error('Invalid attachment ID');
	}

	$file_details = get_file_details($attachment_id);

	if (!$file_details) {
			wp_send_json_error('Attachment not found');
	}

	wp_send_json_success($file_details);
}
add_action('wp_ajax_get_file_details', 'get_file_details_by_id');
add_action('wp_ajax_nopriv_get_file_details', 'get_file_details_by_id');


function admin_bar(){

  if(is_user_logged_in()){
    add_filter( 'show_admin_bar', '__return_true' , 1000 );
  }
}
add_action('init', 'admin_bar' );

function enqueue_scrollmagic() {
	wp_enqueue_script('gsap', 'https://unpkg.com/gsap@3.9.0/dist/gsap.min.js', array(), null, true);
	wp_enqueue_script('scrollmagic', 'https://unpkg.com/scrollmagic@2.0.7/scrollmagic/minified/ScrollMagic.min.js', array('gsap'), null, true);
	wp_enqueue_script('scrollmagic-gsap', 'https://unpkg.com/scrollmagic@2.0.7/scrollmagic/minified/plugins/animation.gsap.min.js', array('scrollmagic'), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_scrollmagic');


// Function to remove the plugin-specific cookie
function remove_plugin_specific_cookie() {
    // Check if the cookie for the plugin path exists
    if (isset($_COOKIE['wordpress_sec_64791470c9047c046d3c80ab7a1e18c5'])) {
        // Check the path in which the cookie was set
        $plugin_path = '/wp-content/plugins'; // The path where the unwanted cookie is being set
        $admin_path = '/wp-admin'; // The path for the admin panel cookie (we want to keep this intact)

        // Only remove the plugin-specific cookie if we're not in the /wp-admin path
        if (strpos($_SERVER['REQUEST_URI'], $plugin_path) !== false) {
            // Expire the plugin cookie, specifically for the /wp-content/plugins path
            setcookie('wordpress_sec_64791470c9047c046d3c80ab7a1e18c5', '', time() - 3600, '/wp-content/plugins');
        }
    }
}
add_action('init', 'remove_plugin_specific_cookie');


// Add table description as <caption class="sr-only">
add_filter( 'tablepress_table_output', function( $output, $table, $render_options ) {
    
    $heading_id = '';
    
    // 1. Map the table ID to the fixed heading ID on the page.
    switch ( $table['id'] ) {
        case '1':
            $heading_id = 'boys-hostel-heading';
            break;
        case '2':
            $heading_id = 'girls-hostel-heading';
            break;
        case '3':
            $heading_id = 'guest-house-heading';
            break;
    }

    if ( empty( $heading_id ) ) {
        return $output; // Not one of the target tables
    }

    // --- STEP 2: REMOVE UNWANTED CAPTION (CLEANUP) ---
    // Remove the visually hidden caption tag that was added by a previous filter.
    // This targets the first <caption> tag right after the <table> tag.
    $output = preg_replace(
        '/^(<table[^>]*>)\s*<caption[^>]*>[^<]*<\/caption>/i', 
        '$1', // Replace the whole match with just the opening <table> tag.
        $output, 
        1
    );

    // --- STEP 3: ADD ARIA-LABELLED-BY ATTRIBUTE ---
    // Use str_replace to insert the attribute reliably.
    // We target the table's unique ID attribute and insert aria-labelledby right after it.
    $search = 'id="tablepress-' . esc_attr( $table['id'] ) . '-no-2"';
    $replace = $search . ' aria-labelledby="' . esc_attr( $heading_id ) . '"';
    
    // Use str_replace to inject the attribute reliably
    $output = str_replace( $search, $replace, $output );

    return $output;
    
}, 10, 3 );

function set_custom_template($single_template) {
	global $post;

	if ($post->post_type == 'news') {
			$single_template = dirname(__FILE__) . '/single-news.php';
	}

	return $single_template;
}

add_filter('single_template', 'set_custom_template');
add_post_type_support( 'page', 'excerpt' );

function increase_postmeta_form_limit() {
	return 120;
}
add_filter('postmeta_form_limit', 'increase_postmeta_form_limit');


add_filter('render_block_data', function($parsed_block) {
	if (isset($parsed_block['innerContent'])) {
			foreach ($parsed_block['innerContent'] as &$innerContent) {
					if (empty($innerContent)) {
							continue;
					}

					$innerContent = do_shortcode($innerContent);
			}
	}

	if (isset($parsed_block['innerBlocks'])) {
			foreach ($parsed_block['innerBlocks'] as $key => &$innerBlock) {
					if (! empty($innerBlock['innerContent'])) {
							foreach ($innerBlock['innerContent'] as &$innerContent) {
									if (empty($innerContent)) {
											continue;
									}

									$innerContent = do_shortcode($innerContent);
							}
					}
			}
	}

	return $parsed_block;
}, 10, 1);


add_filter( 'nav_menu_link_attributes', function( $atts, $item, $args, $depth ) {
    $current_lang = get_locale(); // 'hi_IN' for Hindi

    if (strpos($current_lang, 'hi') === 0) {
        $atts['lang'] = 'hi';
    } else {
        $atts['lang'] = 'en';
    }

    return $atts;
}, 10, 4 );

// Replace <br> in Contact Form 7 with <br role="presentation">

add_filter('wpcf7_form_elements', function ($content) {
    // Replace all variations of <br>, <br/> and <br /> with <br role="presentation">
    $content = preg_replace('/<br\s*\/?>/i', '<br role="presentation">', $content);
    return $content;
});

// Remove aria-label="Contact form" from Contact Form 7 forms
add_filter('wpcf7_form_elements', function($content) {
    // Remove aria-label from the <form> tag
    $content = preg_replace('/<form([^>]+)aria-label="Contact form"([^>]*)>/', '<form$1$2>', $content);
    return $content;
});

add_filter('wpcf7_form_tag', function($tag) {
    if ($tag['type'] == 'recaptcha') {
        $tag['options'][] = 'theme:dark';
    }
    return $tag;
}, 10, 1);


add_filter('wpcf7_form_elements', function($content) {
    // Remove aria-label attribute entirely
    $content = preg_replace('/aria-label="[^"]*"/', '', $content);
    return $content;
});


add_action('wp_footer', function() {
    ?>
    <script>
    (function() {
        console.log('Persistent attribute fixer loaded');
        
        function fixAriaLabel(form) {
            if (form) {
                var changed = false;
                
                if (form.hasAttribute('aria-label')) {
                    console.log('Removing aria-label');
                    form.removeAttribute('aria-label');
                    changed = true;
                }
                
                if (form.getAttribute('aria-labelledby') !== 'feedback-form-heading') {
                    console.log('Setting aria-labelledby');
                    form.setAttribute('aria-labelledby', 'feedback-form-heading');
                    changed = true;
                }
                
                if (changed) {
                    console.log('Attributes fixed');
                    // Verify
                    console.log('Current aria-label:', form.getAttribute('aria-label'));
                    console.log('Current aria-labelledby:', form.getAttribute('aria-labelledby'));
                }
            }
        }
        
        // Continuously monitor and fix
        function keepFixing() {
            var form = document.querySelector('.wpcf7-form') || 
                       document.querySelector('#wpcf7-f1316-o1 form') ||
                       document.querySelector('form[aria-label]');
            
            if (form) {
                fixAriaLabel(form);
            }
        }
        
        // Create observer for ALL attribute changes
        var observer = new MutationObserver(function(mutations) {
            keepFixing();
        });
        
        // Wait for form to exist, then observe it
        function startWatching() {
            var form = document.querySelector('.wpcf7-form') || 
                       document.querySelector('#wpcf7-f1316-o1 form');
            
            if (form) {
                console.log('Form found, starting persistent monitoring');
                
                // Fix immediately
                fixAriaLabel(form);
                
                // Observe ALL attributes on the form
                observer.observe(form, {
                    attributes: true,
                    attributeOldValue: true
                });
                
                // Also observe the parent container in case form is replaced
                var container = document.querySelector('#wpcf7-f1316-o1');
                if (container) {
                    observer.observe(container, {
                        childList: true,
                        subtree: true,
                        attributes: true
                    });
                }
                
                return true;
            }
            return false;
        }
        
        // Try multiple times
        setTimeout(startWatching, 100);
        setTimeout(startWatching, 500);
        setTimeout(startWatching, 1000);
        
        // On page load
        window.addEventListener('load', startWatching);
        
        // On CF7 events
        document.addEventListener('wpcf7ready', function() {
            console.log('CF7 ready event');
            setTimeout(startWatching, 100);
        });
        
        document.addEventListener('wpcf7mailsent', startWatching);
        document.addEventListener('wpcf7invalid', startWatching);
        document.addEventListener('wpcf7spam', startWatching);
        document.addEventListener('wpcf7mailfailed', startWatching);
        
        // Also run periodically as backup (will stop after successful fix)
        var intervalCount = 0;
        var checkInterval = setInterval(function() {
            keepFixing();
            intervalCount++;
            if (intervalCount > 20) { // Stop after 10 seconds
                clearInterval(checkInterval);
                console.log('Stopped periodic checking');
            }
        }, 500);
    })();
    </script>
    <?php
}, 9999);

function srft_theme_scripts() {
    // Enqueue the lightbox JavaScript file
    wp_enqueue_script(
        'srft-media-lightbox', // A unique handle for your script
        get_template_directory_uri() . '/script/media-lightbox.js', // Path to your JS file
        array('jquery'), // Dependencies (optional, but good practice if you use jQuery)
        '1.0', // Version number
        true // Load in the footer
    );
}
add_action('wp_enqueue_scripts', 'srft_theme_scripts');

wp_enqueue_style( 'srft-media-lightbox-style', get_template_directory_uri() . '/css/media-lightbox.css' );

add_filter( 'big_image_size_threshold', '__return_false' );

// SRFTI Security Patch
add_filter('upload_mimes', function($mimes){
  return [
    'jpg|jpeg'=>'image/jpeg',
    'png'=>'image/png',
    'gif'=>'image/gif',
    'webp'=>'image/webp',
    'pdf'=>'application/pdf',
    'doc'=>'application/msword',
    'docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'xls'=>'application/vnd.ms-excel',
    'xlsx'=>'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'ppt'=>'application/vnd.ms-powerpoint',
    'pptx'=>'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'zip'=>'application/zip'
  ];
});
add_filter('wp_handle_upload_prefilter', function($file){
  $blocked=['html','htm','svg','js','xml'];
  $ext=strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if(in_array($ext,$blocked)){ $file['error']='Blocked file type.'; }
  return $file;
});
//add_filter('acf/update_value', function($value,$post_id,$field){
  //if(is_string($value)){ $value=wp_kses_post($value); }
  //return $value;
//},10,3);



/* ========================================================================
 * SRFTI ACF SECURITY SANITIZATION
 *
 * Security policy:
 *
 * 1. <script> is NOT allowed in normal ACF fields.
 * 2. <script> is allowed ONLY in:
 *       CPT: social
 *       Field: embed_code
 * 3. Even in social/embed_code, only trusted script hosts are permitted.
 * 4. Normal ACF WYSIWYG fields use wp_kses_post().
 * 5. URL fields use esc_url_raw().
 * ===================================================================== */


/**
 * Sanitize ACF values before saving.
 */
function srfti_secure_acf_value( $value, $post_id, $field ) {

    file_put_contents(
        '/tmp/srfti-acf-debug.log',
        date( 'Y-m-d H:i:s' ) .
        ' | ACF FUNCTION CALLED' .
        ' | Field: ' . ( $field['name'] ?? 'UNKNOWN' ) .
        ' | Type: ' . ( $field['type'] ?? 'UNKNOWN' ) .
        ' | Post ID: ' . $post_id .
        ' | Post Type: ' . get_post_type( $post_id ) .
        ' | Value: ' . substr( (string) $value, 0, 1000 ) .
        PHP_EOL,
        FILE_APPEND
    );

    error_log( '========== SRFTI ACF DIAGNOSTIC ==========' );
    error_log( 'FIELD NAME: ' . ( $field['name'] ?? 'UNKNOWN' ) );
    error_log( 'FIELD TYPE: ' . ( $field['type'] ?? 'UNKNOWN' ) );
    error_log( 'POST ID: ' . $post_id );
    error_log( 'POST TYPE: ' . get_post_type( $post_id ) );
    error_log( 'VALUE BEFORE SANITIZATION: ' . substr( (string) $value, 0, 1500 ) );

   //$value = preg_replace( '/(\s[\w:-]+)=&quot;(.*?)&quot;/s', '$1="$2"', $value ); 
   /*
     * ---------------------------------------------------------
     * Ignore empty values
     * ---------------------------------------------------------
     */
    if ( empty( $value ) ) {
        return $value;
    }

   
    /*
     * ---------------------------------------------------------
     * SOCIAL CPT -> embed_code
     *
     * This is the ONLY place where script tags are allowed.
     * ---------------------------------------------------------
     */
    if (
        isset( $field['name'] ) &&
        $field['name'] === 'embed_code' &&
        get_post_type( $post_id ) === 'social'
    ) {

        /*
         * Allowed HTML for social embeds.
         */
        $allowed = array(

            'iframe' => array(
                'src'             => true,
                'width'           => true,
                'height'          => true,
                'style'           => true,
                'scrolling'       => true,
                'frameborder'     => true,
                'allow'            => true,
                'allowfullscreen' => true,
                'title' => true,
                'loading' => true,
            ),

            'blockquote' => array(
                'class'                  => true,
                'data-instgrm-captioned' => true,
                'data-instgrm-permalink' => true,
                'data-instgrm-version'   => true,
                'style'                  => true,
            ),

            'p' => array(
                'lang'  => true,
                'dir'   => true,
                'style' => true,
            ),

            'a' => array(
                'href'   => true,
                'style'  => true,
                'target' => true,
                'rel'    => true,
            ),

            'div' => array(
                'style' => true,
            ),

            /*
             * Script is explicitly allowed here ONLY.
             */
            'script' => array(
                'async'   => true,
                'src'     => true,
                'charset' => true,
            ),

            'svg' => array(
                'width'       => true,
                'height'      => true,
                'viewBox'     => true,
                'version'     => true,
                'xmlns'       => true,
                'xmlns:xlink' => true,
            ),

            'g' => array(
                'stroke'       => true,
                'stroke-width' => true,
                'fill'         => true,
                'fill-rule'    => true,
                'transform'    => true,
            ),

            'path' => array(
                'd' => true,
            ),
        );


        /*
         * First sanitize the HTML structure.
         *
         * wp_kses() will remove attributes/tags not in $allowed.
         */
        
           // Remove incorrectly encoded quotation marks inside HTML attributes.
$value = preg_replace(
    '/(=\s*")&quot;/i',
    '$1',
    $value
);

$value = preg_replace(
    '/&quot;("(?=\s|>))/i',
    '$1',
    $value
);

$value = wp_kses( $value, $allowed );

        error_log( 'AFTER QUOTE NORMALIZATION: ' . substr( $value, 0, 1500 ) );

        $value = wp_kses( $value, $allowed );

        error_log( 'AFTER WP_KSES: ' . substr( $value, 0, 1500 ) );


        /*
         * ---------------------------------------------------------
         * Validate SCRIPT sources
         * ---------------------------------------------------------
         */

        $value = preg_replace_callback(
            '/<script\b([^>]*?)src=["\']([^"\']+)["\']([^>]*)><\/script>/is',
            function ( $match ) {

                $src = trim( $match[2] );

                /*
                 * Convert protocol-relative URL.
                 */
                if ( strpos( $src, '//' ) === 0 ) {
                    $src = 'https:' . $src;
                }

                $host = strtolower(
                    wp_parse_url( $src, PHP_URL_HOST ) ?? ''
                );

                /*
                 * Only these script hosts are allowed.
                 */
                $trusted_hosts = array(
                    'instagram.com',
                    'www.instagram.com',
                    'platform.x.com',
                    'platform.twitter.com',
                );

                if ( ! in_array( $host, $trusted_hosts, true ) ) {
                    return '';
                }

                /*
                 * Return a clean trusted script tag.
                 */
                return '<script async src="' .
                    esc_url( $src ) .
                    '" charset="utf-8"></script>';
            },
            $value
        );


        /*
         * ---------------------------------------------------------
         * Validate IFRAME sources
         * ---------------------------------------------------------
         */

        $value = preg_replace_callback(
            '/<iframe\b([^>]*?)src=["\']([^"\']+)["\']([^>]*)>/i',
            function ( $match ) {

                $src = trim( $match[2] );

                if ( strpos( $src, '//' ) === 0 ) {
                    $src = 'https:' . $src;
                }

                $host = strtolower(
                    wp_parse_url( $src, PHP_URL_HOST ) ?? ''
                );

                $trusted_hosts = array(
                    'facebook.com',
                    'www.facebook.com',
                    'www.linkedin.com',
                    'linkedin.com',
                );

                if ( ! in_array( $host, $trusted_hosts, true ) ) {
                    return '';
                }

                return $match[0];
            },
            $value
        );


        /*
         * ---------------------------------------------------------
         * Validate HREF URLs
         * ---------------------------------------------------------
         */

        $value = preg_replace_callback(
            '/<a\b([^>]*?)href=["\']([^"\']+)["\']([^>]*)>/i',
            function ( $match ) {

                $url = trim( $match[2] );

                if ( strpos( $url, '//' ) === 0 ) {
                    $url = 'https:' . $url;
                }

                $host = strtolower(
                    wp_parse_url( $url, PHP_URL_HOST ) ?? ''
                );

                $trusted_hosts = array(
                    'facebook.com',
                    'www.facebook.com',
                    'instagram.com',
                    'www.instagram.com',
                    'x.com',
                    'www.x.com',
                    'twitter.com',
                    'www.twitter.com',
                    't.co',
                    'linkedin.com',
                    'www.linkedin.com',
                );

                if ( in_array( $host, $trusted_hosts, true ) ) {
                    return $match[0];
                }

                /*
                 * Remove href from untrusted external links.
                 */
                return '<a' . $match[1] . $match[3] . '>';
            },
            $value
        );


        return $value;
    }


    /*
     * ---------------------------------------------------------
     * ALL OTHER ACF FIELDS
     *
     * Script tags are NEVER allowed here.
     * ---------------------------------------------------------
     */

    switch ( $field['type'] ) {

        case 'text':

            return sanitize_text_field( $value );


        case 'textarea':

            /*
             * Removes HTML including <script>.
             */
            return sanitize_textarea_field( $value );


        case 'email':

            return sanitize_email( $value );


        case 'url':

            return esc_url_raw( $value );


        case 'wysiwyg':

            /*
             * wp_kses_post() removes <script>,
             * <iframe>, event handlers, etc.
             */
            return wp_kses_post( $value );


        default:

            /*
             * For string-based ACF fields, allow only normal
             * post HTML. This removes <script>.
             */
            if ( is_string( $value ) ) {
                return wp_kses_post( $value );
            }

            return $value;
    }
}


/*
 * Apply security sanitization to ALL ACF values.
 */
add_filter(
    'acf/update_value',
    'srfti_secure_acf_value',
    20,
    3
);



remove_action('wp_head','wp_generator');
add_filter('the_generator','__return_empty_string');
add_filter('xmlrpc_enabled','__return_false');
add_filter('wp_insert_post_data', function($data){
    if (!empty($data['post_title'])) {
        $data['post_title'] = sanitize_text_field($data['post_title']);
    }
    return $data;
}, 10, 1);
add_filter('the_title', 'esc_html');



/* ========================================================================
 * SRFTI WordPress Security Patch v2.0
 * STQC / CERT-In VAPT Final Remediation
 * Fixes Findings 010, 011, 012 and partially 013
 * ===================================================================== */

/* -----------------------------------------------------------------------
 * 1. Hide WordPress Version (Finding #012)
 * -------------------------------------------------------------------- */
remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');

/* -----------------------------------------------------------------------
 * 2. Remove version query strings from CSS/JS
 * Prevents technology disclosure.
 * -------------------------------------------------------------------- */
function srfti_remove_version_strings( $src ) {
    // The dashboard and block editor need real versions for cache-busting.
    if ( is_admin() ) {
        return $src;
    }
    // Front end: hide the real version but keep cache-busting working.
    return preg_replace_callback(
        '/([?&]ver=)([^&]*)/',
        function ( $m ) {
            return $m[1] . substr( md5( $m[2] . wp_salt() ), 0, 10 );
        },
        $src
    );
}
add_filter('style_loader_src', 'srfti_remove_version_strings', 999);
add_filter('script_loader_src', 'srfti_remove_version_strings', 999);

/* -----------------------------------------------------------------------
 * 3. Disable REST API User Enumeration
 * -------------------------------------------------------------------- */
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'] );
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

/* -----------------------------------------------------------------------
 * 4. Disable XML-RPC
 * -------------------------------------------------------------------- */
add_filter('xmlrpc_enabled', '__return_false');

/* -----------------------------------------------------------------------
 * 5. Restrict Dangerous Upload Types
 * (Extra protection)
 * -------------------------------------------------------------------- */
add_filter('upload_mimes', function($mimes){

    unset($mimes['svg']);
    unset($mimes['html']);
    unset($mimes['htm']);
    unset($mimes['js']);
    unset($mimes['xml']);

    return $mimes;

});

/* -----------------------------------------------------------------------
 * 6. Validate External URLs (Finding #010)
 * Only allow approved domains.
 * -------------------------------------------------------------------- */
function srfti_validate_external_url($value, $post_id, $field){

    if(empty($value)){
        return $value;
    }

    $allowed_domains = [
        'srfti.ac.in',
        'education.gov.in',
        'nfdcindia.com',
        'ftii.ac.in',
        'youtube.com',
        'youtu.be',
        'vimeo.com',
        'pib.gov.in',
        'mygov.in'
    ];

    $host = parse_url($value, PHP_URL_HOST);

    if(!$host){
        return '';
    }

    $host = strtolower(preg_replace('/^www\./','',$host));

    if(!in_array($host,$allowed_domains)){
        wp_die(
            'External URL is not approved for SRFTI website.',
            'Invalid External URL'
        );
    }

    return esc_url_raw($value);
}

//add_filter('acf/update_value/type=url','srfti_validate_external_url',20,3);

/* -----------------------------------------------------------------------
 * 7. Automatically Secure External Links
 * Adds rel and target attributes.
 * -------------------------------------------------------------------- */
/*function srfti_secure_external_links($content){

    return preg_replace_callback(
        '/<a[^>]+href="([^"]+)"[^>]*>/i',
        function($matches){

            $url = $matches[1];

            if(strpos($url, home_url()) === false){

                $tag = $matches[0];

                if(stripos($tag,'target=')===false){
                    $tag = str_replace('<a','<a target="_blank"',$tag);
                }

                if(stripos($tag,'rel=')===false){
                    $tag = str_replace(
                        '<a',
                        '<a rel="noopener noreferrer external"',
                        $tag
                    );
                }

                return $tag;
            }

            return $matches[0];

        },
        $content
    );

}*/

//add_filter('the_content','srfti_secure_external_links');

/* -----------------------------------------------------------------------
 * 8. Sanitize ACF Inputs (Finding #011)
 * -------------------------------------------------------------------- */
function srfti_acf_sanitize($value, $post_id, $field) {

    if (empty($value)) {
        return $value;
    }

    /*
     * ---------------------------------------------------------
     * SOCIAL POST TYPE - EMBED CODE
     * ACF field: embed_code
     * Field type: Text Area
     *
     * Allow only Facebook iframe embeds.
     * ---------------------------------------------------------
     */
    if (
        $field['name'] === 'embed_code' &&
        get_post_type($post_id) === 'social'
    ) {

        $allowed = array(
            'iframe' => array(
                'src'              => true,
                'width'             => true,
                'height'            => true,
                'style'             => true,
                'scrolling'         => true,
                'frameborder'      => true,
                'allowfullscreen'   => true,
                'allow'             => true,
                'title' => true,
                'loading' => true,
            ),
        );

        // Remove all HTML except the allowed iframe attributes.
        $value = wp_kses($value, $allowed);

        /*
         * Allow iframe only from Facebook.
         */
        $value = preg_replace_callback(
            '/<iframe\b([^>]*?)src=["\']([^"\']+)["\']([^>]*)>/i',
            function ($match) {

                $host = strtolower(
                    wp_parse_url($match[2], PHP_URL_HOST) ?? ''
                );

                $trusted_hosts = array(
                    'facebook.com',
                    'www.facebook.com',
                    'www.linkedin.com',
                    'linkedin.com',
                );

                if (in_array($host, $trusted_hosts, true)) {
                    return $match[0];
                }

                // Remove iframe from untrusted domains.
                return '';
            },
            $value
        );

        return $value;
    }


    /*
     * ---------------------------------------------------------
     * OTHER ACF FIELDS
     * ---------------------------------------------------------
     */
    switch ($field['type']) {

        case 'text':
            return sanitize_text_field($value);

        case 'textarea':
            return sanitize_textarea_field($value);

        case 'email':
            return sanitize_email($value);

        case 'url':
            return esc_url_raw($value);

        case 'wysiwyg':
            return wp_kses_post($value);

        default:
            return is_string($value)
                ? wp_kses_post($value)
                : $value;
    }
}

//add_filter(
  //  'acf/update_value',
    //'srfti_acf_sanitize',
    //15,
    //3
//);

/**
 * Secure Social Media Embed Renderer
 *
 * Allows:
 * - Facebook iframe
 * - Instagram blockquote + embed script
 * - X/Twitter blockquote + widgets script
 *
 * The raw ACF field is NOT modified during saving.
 * Security filtering happens before output.
 */
function srfti_render_social_embed($value) {

    if (empty($value) || !is_string($value)) {
        return '';
    }

    /*
     * ---------------------------------------------------------
     * Extract and validate SCRIPT tags
     * ---------------------------------------------------------
     */

    $trusted_scripts = array();

    preg_match_all(
        '/<script\b[^>]*src=["\']([^"\']+)["\'][^>]*><\/script>/is',
        $value,
        $scripts
    );

    if (!empty($scripts[1])) {

        foreach ($scripts[1] as $src) {

            if (strpos($src, '//') === 0) {
                $src = 'https:' . $src;
            }

            $host = strtolower(
                wp_parse_url($src, PHP_URL_HOST) ?? ''
            );

            /*
             * Instagram
             */
            if (
                $host === 'www.instagram.com' ||
                $host === 'instagram.com'
            ) {
                $trusted_scripts[] =
                    '<script async src="' . esc_url($src) . '"></script>';
            }

            /*
             * X
             */
            elseif ($host === 'platform.x.com') {
                $trusted_scripts[] =
                    '<script async src="' . esc_url($src) . '" charset="utf-8"></script>';
            }
        }
    }

    /*
     * Remove ALL script tags from the content.
     * We add back only trusted scripts above.
     */
    $value = preg_replace(
        '/<script\b[^>]*>.*?<\/script>/is',
        '',
        $value
    );


    /*
     * ---------------------------------------------------------
     * Allowed HTML
     * ---------------------------------------------------------
     */

    $allowed = array(

        'iframe' => array(
    'src'             => true,
    'width'           => true,
    'height'          => true,
    'style'           => true,
    'scrolling'       => true,
    'frameborder'     => true,
    'allowfullscreen' => true,
    'allow'           => true,
    'title'           => true,
    'loading'         => true,
),

        'blockquote' => array(
            'class'                  => true,
            'data-instgrm-captioned' => true,
            'data-instgrm-permalink' => true,
            'data-instgrm-version'   => true,
            'style'                  => true,
        ),

        'p' => array(
            'lang'  => true,
            'dir'   => true,
            'style' => true,
        ),

        'a' => array(
            'href'   => true,
            'style'  => true,
            'target' => true,
            'rel'    => true,
        ),

        'div' => array(
            'style' => true,
        ),

        'svg' => array(
            'width'       => true,
            'height'      => true,
            'viewBox'     => true,
            'version'     => true,
            'xmlns'       => true,
            'xmlns:xlink' => true,
        ),

        'g' => array(
            'stroke'       => true,
            'stroke-width' => true,
            'fill'         => true,
            'fill-rule'    => true,
            'transform'    => true,
        ),

        'path' => array(
            'd' => true,
        ),
    );

    /*
     * Sanitize HTML structure.
     */
    $value = wp_kses($value, $allowed);


    /*
     * ---------------------------------------------------------
     * Validate IFRAME sources
     * ---------------------------------------------------------
     */

    $value = preg_replace_callback(
        '/<iframe\b([^>]*?)src=["\']([^"\']+)["\']([^>]*)>/i',
        function ($match) {

            $src = $match[2];

            if (strpos($src, '//') === 0) {
                $src = 'https:' . $src;
            }

            $host = strtolower(
                wp_parse_url($src, PHP_URL_HOST) ?? ''
            );

            /*
 * Allow Facebook and LinkedIn iframe embeds.
 */
if (
    $host === 'facebook.com' ||
    $host === 'www.facebook.com' ||
    $host === 'www.linkedin.com'
) {
    return $match[0];
}

            /*
             * Remove untrusted iframe.
             */
            return '';
        },
        $value
    );


    /*
     * ---------------------------------------------------------
     * Validate HREF URLs
     * ---------------------------------------------------------
     */

    $value = preg_replace_callback(
        '/<a\b([^>]*?)href=["\']([^"\']+)["\']([^>]*)>/i',
        function ($match) {

            $url = $match[2];

            if (strpos($url, '//') === 0) {
                $url = 'https:' . $url;
            }

            $host = strtolower(
                wp_parse_url($url, PHP_URL_HOST) ?? ''
            );

            $trusted_hosts = array(
                'facebook.com',
                'www.facebook.com',
                'instagram.com',
                'www.instagram.com',
                'x.com',
                'www.x.com',
                'twitter.com',
                'www.twitter.com',
                't.co',
				'linkedin.com'
            );

            if (in_array($host, $trusted_hosts, true)) {
                return $match[0];
            }

            /*
             * Remove href from untrusted domains.
             */
            return '<a' . $match[1] . $match[3] . '>';
        },
        $value
    );


    /*
     * ---------------------------------------------------------
     * Add back only trusted social-media scripts
     * ---------------------------------------------------------
     */

    if (!empty($trusted_scripts)) {
        $value .= "\n" . implode("\n", $trusted_scripts);
    }

    return $value;
}



/* -----------------------------------------------------------------------
 * 10. Secure Session Timeout (60 Minutes)
 * -------------------------------------------------------------------- */
/* -----------------------------------------------------------------------
 * WordPress Login Session Timeout - 4 Hours
 * -------------------------------------------------------------------- */
add_filter( 'auth_cookie_expiration', function( $length, $user_id, $remember ) {
    return 4 * HOUR_IN_SECONDS; // 4 hours = 14,400 seconds
}, 99, 3 );

/* -----------------------------------------------------------------------
 * 11. Security Headers from WordPress (Backup)
 * -------------------------------------------------------------------- */
add_action('send_headers', function(){

    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

});

/* -----------------------------------------------------------------------
 * 12. Block Script Tags in Comments
 * -------------------------------------------------------------------- */
add_filter('pre_comment_content', function($content){
    return wp_filter_nohtml_kses($content);
});

/* -----------------------------------------------------------------------
 * 13. Escape Common Theme Outputs
 * Helper functions for templates.
 * -------------------------------------------------------------------- */
function srfti_safe_field($field){
    return esc_html(get_field($field));
}

function srfti_safe_url_field($field){
    return esc_url(get_field($field));
}

/**
 * Automatically strip unapproved href attributes before saving content.
 */
/**
 * Validate external link domains before saving a post in WordPress.
 */
/**
 * Validate external link domains before saving a post in WordPress.
 */

/* =========================================================================
 * SRFTI - Central External Link Domain Whitelist
 *
 * Applies to:
 *   - WordPress post/page/CPT content
 *   - ACF HTML/WYSIWYG fields
 *   - ACF URL fields
 *
 * Allowed:
 *   - Any .in domain
 *   - Approved social/media/reference domains
 *   - Additional domains configured through:
 *       Whitelisted Domains → whitelisted_domain_urls
 *
 * All other external domains are blocked.
 * ========================================================================= */


/**
 * ================================================================
 * Get Additional Whitelisted Domains
 * ================================================================
 *
 * CPT:
 *     whitelisted_domain
 *
 * ACF field:
 *     whitelisted_domain_urls
 *
 * The ACF field is a TEXTAREA and can contain one domain per line:
 *
 *     https://example.com
 *     https://example.org
 *     https://abc.gov.uk
 *
 * It can also contain comma-separated domains:
 *
 *     https://example.com, https://example.org, https://abc.gov.uk
 *
 * The function returns hostnames:
 *
 *     array(
 *         'example.com',
 *         'example.org',
 *         'abc.gov.uk'
 *     )
 */
function srfti_get_custom_whitelisted_domains() {

    $domains = array();

    /*
     * Get all published Whitelisted Domain posts.
     */
    $posts = get_posts(
        array(
            'post_type'      => 'whitelisted_domain',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        )
    );

    if ( empty( $posts ) ) {
        return $domains;
    }

    foreach ( $posts as $post_id ) {

        /*
         * Get the ACF textarea.
         */
        $value = get_field(
            'whitelisted_domain_urls',
            $post_id
        );

        if (
            empty( $value ) ||
            ! is_string( $value )
        ) {
            continue;
        }

        /*
         * Split domains by:
         *
         * - New line
         * - Comma
         */
        $urls = preg_split(
            '/[\r\n,]+/',
            $value
        );

        foreach ( $urls as $url ) {

            $url = trim( $url );

            if ( empty( $url ) ) {
                continue;
            }

            /*
             * Allow entries such as:
             *
             * example.com
             *
             * by converting them internally to:
             *
             * https://example.com
             */
            if (
                ! preg_match(
                    '#^https?://#i',
                    $url
                )
            ) {
                $url = 'https://' . $url;
            }

            /*
             * Parse URL.
             */
            $parsed = wp_parse_url( $url );

            if ( empty( $parsed['host'] ) ) {
                continue;
            }

            /*
             * Get hostname.
             */
            $host = strtolower(
                trim( $parsed['host'] )
            );

            /*
             * Remove www.
             */
            $host = preg_replace(
                '/^www\./i',
                '',
                $host
            );

            /*
             * Only accept valid hostname characters.
             */
            if (
                preg_match(
                    '/^[a-z0-9.-]+$/i',
                    $host
                )
            ) {
                $domains[] = $host;
            }
        }
    }

    /*
     * Remove duplicate domains.
     */
    return array_unique( $domains );
}


/**
 * ================================================================
 * Check Custom Whitelisted Domain
 * ================================================================
 *
 * Allows:
 *
 *     example.com
 *     www.example.com
 *     sub.example.com
 *
 * when:
 *
 *     example.com
 *
 * is present in the ACF whitelist.
 */
function srfti_is_custom_whitelisted_domain( $host ) {

    if ( empty( $host ) ) {
        return false;
    }

    $host = strtolower(
        trim( $host )
    );

    /*
     * Remove www.
     */
    $host = preg_replace(
        '/^www\./i',
        '',
        $host
    );

    $custom_domains =
        srfti_get_custom_whitelisted_domains();

    if ( empty( $custom_domains ) ) {
        return false;
    }

    foreach ( $custom_domains as $allowed_domain ) {

        /*
         * Exact match.
         *
         * example.com
         */
        if (
            $host === $allowed_domain
        ) {
            return true;
        }

        /*
         * Subdomain match.
         *
         * sub.example.com
         *
         * This does NOT match:
         *
         * evil-example.com
         */
        if (
            substr(
                $host,
                -strlen( '.' . $allowed_domain )
            ) === '.' . $allowed_domain
        ) {
            return true;
        }
    }

    return false;
}


/**
 * ================================================================
 * Check whether a hostname is allowed.
 * ================================================================
 */
function srfti_is_allowed_link_host( $host ) {

    if ( empty( $host ) ) {
        return false;
    }

    $host = strtolower(
        trim( $host )
    );

    /*
     * Remove www.
     */
    $host = preg_replace(
        '/^www\./i',
        '',
        $host
    );


    /**
     * ------------------------------------------------------------
     * 1. Allow ALL .in domains.
     * ------------------------------------------------------------
     *
     * This automatically includes:
     *
     * .gov.in
     * .ac.in
     * .res.in
     * .nic.in
     * .edu.in
     *
     * Examples:
     *
     * india.gov.in
     * srfti.ac.in
     * example.in
     */
    if (
        $host === 'in' ||
        str_ends_with( $host, '.in' )
    ) {
        return true;
    }


    /**
     * ------------------------------------------------------------
     * 2. Permanently trusted external domains.
     * ------------------------------------------------------------
     */
    $allowed_domains = array(

        'facebook.com',
        'instagram.com',
        'x.com',
        'twitter.com',
        'linkedin.com',

        'youtube.com',
        'youtu.be',
        'vimeo.com',
        'player.vimeo.com',

        'wikipedia.org',

        'nfdcindia.com',

        /*
         * Add permanently trusted domains here if required.
         */
    );


    /*
     * Exact match for permanently trusted domains.
     */
    if (
        in_array(
            $host,
            $allowed_domains,
            true
        )
    ) {
        return true;
    }


    /**
     * ------------------------------------------------------------
     * 3. Additional domains configured from ACF.
     * ------------------------------------------------------------
     */
    if (
        srfti_is_custom_whitelisted_domain( $host )
    ) {
        return true;
    }


    /*
     * Everything else is blocked.
     */
    return false;
}


/**
 * ================================================================
 * Validate a URL against the SRFTI external-link whitelist.
 * ================================================================
 */
function srfti_validate_whitelisted_url( $url ) {

    $url = trim(
        html_entity_decode(
            $url,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        )
    );

    if ( empty( $url ) ) {
        return false;
    }


    /**
     * ------------------------------------------------------------
     * Allow relative URLs and page anchors.
     * ------------------------------------------------------------
     *
     * Examples:
     *
     * /about-us/
     * /contact/
     * #contact
     */
    if (
        strpos( $url, '/' ) === 0 ||
        strpos( $url, '#' ) === 0
    ) {
        return true;
    }


    /**
     * ------------------------------------------------------------
     * Only HTTP/HTTPS links are considered.
     * ------------------------------------------------------------
     */
    $parsed = wp_parse_url( $url );

    if ( empty( $parsed['host'] ) ) {
        return false;
    }


    /*
     * Reject non-HTTP/HTTPS schemes.
     *
     * This blocks:
     *
     * javascript:
     * data:
     * vbscript:
     * file:
     * etc.
     */
    if (
        ! empty( $parsed['scheme'] ) &&
        ! in_array(
            strtolower( $parsed['scheme'] ),
            array(
                'http',
                'https',
            ),
            true
        )
    ) {
        return false;
    }


    /*
     * Check hostname against central whitelist.
     */
    return srfti_is_allowed_link_host(
        $parsed['host']
    );
}


/**
 * ================================================================
 * Validate every <a href=""> in HTML content.
 * ================================================================
 *
 * Used for:
 *
 * - WordPress post content
 * - WordPress page content
 * - CPT content
 * - ACF HTML/WYSIWYG fields
 */
function srfti_validate_html_links( $content ) {

    if (
        empty( $content ) ||
        ! is_string( $content )
    ) {
        return $content;
    }


    /*
     * Find every href attribute.
     */
    preg_match_all(
        '/<a\b[^>]*\bhref\s*=\s*([\'"])(.*?)\1[^>]*>/is',
        $content,
        $matches
    );


    if ( empty( $matches[2] ) ) {
        return $content;
    }


    foreach ( $matches[2] as $href ) {

        if (
            ! srfti_validate_whitelisted_url( $href )
        ) {

            $parsed = wp_parse_url(
                html_entity_decode(
                    $href,
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                )
            );

            $host = ! empty( $parsed['host'] )
                ? strtolower( $parsed['host'] )
                : 'invalid URL';


            wp_die(
                sprintf(
                    '<strong>Security Block:</strong><br><br>
                    The link domain <code>%s</code> is not permitted on the SRFTI website.<br><br>
                    Only approved <code>.in</code> domains, trusted external platforms, and administrator-approved additional domains are allowed.',
                    esc_html( $host )
                ),
                'Unauthorized Link Domain',
                array(
                    'back_link' => true,
                )
            );
        }
    }


    return $content;
}


/**
 * ================================================================
 * Validate links in WordPress post/page/CPT content.
 * ================================================================
 */
add_filter(
    'wp_insert_post_data',
    function( $data, $postarr ) {

        if (
            ! empty( $data['post_content'] )
        ) {

            $data['post_content'] =
                srfti_validate_html_links(
                    wp_unslash(
                        $data['post_content']
                    )
                );
        }

        return $data;
    },
    20,
    2
);


/**
 * ================================================================
 * Validate links in ACF fields.
 * ================================================================
 *
 * Important:
 *
 * The Social CPT "embed_code" field is excluded because
 * its script/embed security is handled separately.
 */
function srfti_acf_link_whitelist(
    $value,
    $post_id,
    $field
) {

    if ( empty( $value ) ) {
        return $value;
    }


    /*
     * Do not interfere with the special Social embed_code field.
     */
    if (
        'social' === get_post_type( $post_id ) &&
        isset( $field['name'] ) &&
        'embed_code' === $field['name']
    ) {
        return $value;
    }


    /**
     * ------------------------------------------------------------
     * ACF URL field.
     * ------------------------------------------------------------
     */
    if (
        isset( $field['type'] ) &&
        'url' === $field['type']
    ) {

        if (
            ! srfti_validate_whitelisted_url(
                $value
            )
        ) {

            $parsed = wp_parse_url(
                $value
            );

            $host = ! empty( $parsed['host'] )
                ? strtolower( $parsed['host'] )
                : 'invalid URL';


            wp_die(
                sprintf(
                    '<strong>Security Block:</strong><br><br>
                    The URL domain <code>%s</code> is not permitted on the SRFTI website.',
                    esc_html( $host )
                ),
                'Unauthorized External URL',
                array(
                    'back_link' => true,
                )
            );
        }


        return esc_url_raw(
            $value
        );
    }


    /**
     * ------------------------------------------------------------
     * ACF HTML/String fields.
     * ------------------------------------------------------------
     */
    if (
        is_string( $value ) &&
        stripos( $value, '<a' ) !== false
    ) {

        srfti_validate_html_links(
            $value
        );
    }


    return $value;
}


add_filter(
    'acf/update_value',
    'srfti_acf_link_whitelist',
    25,
    3
);

/**
 * SRFTI Cookie Consent Assets
 */

function srfti_cookie_assets() {

    wp_enqueue_style(
        'srfti-cookie-consent',
        get_template_directory_uri() . '/assets/css/cookie-consent.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'srfti-cookie-consent',
        get_template_directory_uri() . '/assets/js/cookie-consent.js',
        array(),
        time(), // <-- Change '1.0' to time() temporarily
        true
    );

    if ( function_exists('pll_current_language') ) {

        wp_localize_script(
            'srfti-cookie-consent',
            'srftiCookie',
            array(
                'language' => pll_current_language(),
                'policyURL' => home_url('/website-policy/#cookie-policy')
            )
        );

    }

}

add_action('wp_enqueue_scripts', 'srfti_cookie_assets');

/**
 * Set default Google Consent Mode state for Site Kit
 * Must load at priority 1 to appear before Site Kit's scripts
 */
function srfti_default_consent_mode() {
    ?>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    
    // Check if the user already saved a preference
    var savedConsent = localStorage.getItem('srfti_cookie_consent');
    var isGranted = false;
    
    if (savedConsent) {
        try {
            var prefs = JSON.parse(savedConsent);
            isGranted = prefs.optional === true;
        } catch(e) {}
    }

    // Tell Site Kit/Google to deny tracking unless previously granted
    gtag('consent', 'default', {
        'analytics_storage': isGranted ? 'granted' : 'denied',
        'ad_storage': isGranted ? 'granted' : 'denied',
        'ad_user_data': isGranted ? 'granted' : 'denied',
        'ad_personalization': isGranted ? 'granted' : 'denied',
        'wait_for_update': 500
    });
    </script>
    <?php
}
add_action( 'wp_head', 'srfti_default_consent_mode', 1 );
add_filter('acf/settings/remove_wp_meta_box', '__return_false');

add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-image');
    wp_deregister_style('wp-block-image');
}, 100);