<?php
/**
 * Demo catalogue seeding via WP-CLI: wp b2b seed
 *
 * @package b2b-catalog
 */

defined( 'ABSPATH' ) || exit;

/**
 * Seeds categories, products, images, pages and menus.
 */
class B2B_Seed_Command {

	/**
	 * Create the full demo catalogue.
	 *
	 * ## EXAMPLES
	 *
	 *     wp b2b seed
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Associative args.
	 */
	public function __invoke( $args, $assoc_args ) {
		unset( $args, $assoc_args );

		if ( ! function_exists( 'imagecreatetruecolor' ) ) {
			WP_CLI::error( 'The GD extension is required to generate placeholder images.' );
		}

		$this->cleanup_legacy();
		$this->seed_company();
		$this->seed_categories();
		$pages = $this->seed_pages();
		$this->seed_products();
		$this->seed_menus( $pages );
		$this->seed_settings( $pages );

		flush_rewrite_rules( false );
		WP_CLI::success( 'Zoriko catalogue seeded. Products: ' . b2b_product_count() );
	}

	/**
	 * Remove the old demo catalogue, taxonomy terms and generated images.
	 */
	private function cleanup_legacy() {
		$products = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);

		foreach ( $products as $product_id ) {
			$images = array( (int) get_post_thumbnail_id( $product_id ) );
			$gallery = get_post_meta( $product_id, '_b2b_gallery', true );
			if ( is_array( $gallery ) ) {
				$images = array_merge( $images, array_map( 'absint', $gallery ) );
			}
			foreach ( array_unique( array_filter( $images ) ) as $image_id ) {
				wp_delete_attachment( $image_id, true );
			}
			wp_delete_post( $product_id, true );
		}

		foreach ( array( 'product_category', 'brand' ) as $taxonomy ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
					'fields'     => 'ids',
				)
			);
			if ( is_wp_error( $terms ) ) {
				continue;
			}
			foreach ( $terms as $term_id ) {
				wp_delete_term( (int) $term_id, $taxonomy );
			}
		}

		WP_CLI::log( 'Old catalogue cleared.' );
	}

	/**
	 * Company information and logo.
	 */
	private function seed_company() {
		$company = b2b_company_defaults();

		$logo_id = $this->create_logo();
		if ( $logo_id ) {
			$company['logo'] = $logo_id;
		}

		update_option( 'b2b_company', $company );
		WP_CLI::log( 'Company info ready.' );
	}

	/**
	 * Generate the Zoriko wordmark logo and attach it.
	 *
	 * @return int Attachment ID.
	 */
	private function create_logo() {
		// Prefer the real brand logo when it is present in the project root.
		$real_logo = 'D:/wordpress-B2B/zoriko-logo.png';
		if ( is_file( $real_logo ) ) {
			$real_bits = file_get_contents( $real_logo ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( $real_bits ) {
				return $this->attach_image( 'zoriko-logo.png', $real_bits, 'image/png', 'Zoriko Gifting and Manufacturing logo' );
			}
		}

		$width  = 720;
		$height = 180;
		$image  = imagecreatetruecolor( $width, $height );
		imagealphablending( $image, false );
		imagesavealpha( $image, true );
		$transparent = imagecolorallocatealpha( $image, 0, 0, 0, 127 );
		imagefilledrectangle( $image, 0, 0, $width, $height, $transparent );
		imagealphablending( $image, true );

		$red  = imagecolorallocate( $image, 240, 69, 69 );
		$ink  = imagecolorallocate( $image, 23, 24, 28 );
		$white = imagecolorallocate( $image, 255, 255, 255 );

		// Rounded red square.
		$box = 124;
		$bx  = 18;
		$by  = 28;
		$r   = 30;
		$this->rounded_rect( $image, $bx, $by, $bx + $box, $by + $box, $r, $red );

		// White star.
		$this->draw_star( $image, $bx + (int) ( $box / 2 ), $by + (int) ( $box / 2 ) + 2, 42, 18, $white );

		$bold = $this->font( true );

		if ( $bold ) {
			$word   = 'ZORIKO.IN';
			$size   = 62;
			$baseline = 108;
			imagettftext( $image, $size, 0, 170, $baseline, $ink, $bold, $word );
			$box_w  = imagettfbbox( $size, 0, $bold, $word );
			$word_w = abs( $box_w[2] - $box_w[0] );
			imagettftext( $image, 13, 0, 174 + $word_w, 86, $red, $bold, 'TM' );
			imagettftext( $image, 17, 0, 174, 146, $red, $bold, 'GIFTING & MANUFACTURING' );
		} else {
			imagestring( $image, 5, 170, 60, 'ZORIKO.IN', $ink );
			imagestring( $image, 2, 174, 120, 'GIFTING & MANUFACTURING', $red );
		}

		ob_start();
		imagepng( $image );
		$bits = ob_get_clean();
		imagedestroy( $image );

		return $this->attach_image( 'zoriko-logo.png', $bits, 'image/png', 'Zoriko Gifting and Manufacturing logo' );
	}

	/**
	 * Categories.
	 */
	private function seed_categories() {
		$categories = array(
			'apparels'            => array(
				'name'        => 'Apparels',
				'description' => 'Logo-printed T-shirts, polo shirts and corporate uniforms in cotton and dry-fit fabrics.',
			),
			'caps'                => array(
				'name'        => 'Caps',
				'description' => 'Sports caps, baseball caps and promotional headwear with embroidery or printing.',
			),
			'pens'                => array(
				'name'        => 'Pens',
				'description' => 'Metal and plastic promotional pens for corporate gifting, events and dealer kits.',
			),
			'keychains'           => array(
				'name'        => 'Keychains',
				'description' => 'Metal and leather keychains with laser engraving, embossing and custom shapes.',
			),
			'bottles-sippers'     => array(
				'name'        => 'Bottles & Sippers',
				'description' => 'Stainless steel bottles, vacuum flasks and plastic sippers for staff and gifting.',
			),
			'sports-items'        => array(
				'name'        => 'Sports Items',
				'description' => 'Cricket, badminton and fitness items for schools, clubs and corporate sports days.',
			),
			'corporate-gift-sets' => array(
				'name'        => 'Corporate Gift Sets',
				'description' => 'Curated welcome kits, festive hampers and executive gift sets in branded packaging.',
			),
			'household-utility'   => array(
				'name'        => 'Household & Utility',
				'description' => 'Plastic and steel household, kitchen and utility products for bulk and retail buyers.',
			),
		);

		foreach ( $categories as $slug => $data ) {
			$existing = term_exists( $slug, 'product_category' );
			if ( $existing ) {
				$term_id = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
				wp_update_term( $term_id, 'product_category', $data );
			} else {
				$created = wp_insert_term( $data['name'], 'product_category', array( 'slug' => $slug, 'description' => $data['description'] ) );
				$term_id = is_wp_error( $created ) ? 0 : (int) $created['term_id'];
			}

			if ( $term_id ) {
				update_term_meta( $term_id, '_b2b_seo_title', $data['name'] . ' — Custom Branding & Bulk Supply | Zoriko' );
				update_term_meta( $term_id, '_b2b_seo_description', b2b_trim_text( $data['description'] . ' Send a direct enquiry for MOQ, branding and bulk pricing.' ) );
			}
		}

		WP_CLI::log( 'Categories ready.' );
	}

	/**
	 * Create pages.
	 *
	 * @return array<string,int>
	 */
	private function seed_pages() {
		$about = <<<'HTML'
<p>ZORIKO.IN is a Mumbai-based gifting and manufacturing company. We supply logo-branded apparel, caps, pens, keychains, bottles and sports items, along with corporate gift sets and plastic-steel household and utility products. Our customers are HR and admin teams, marketing agencies, schools, dealers and procurement departments across India.</p>
<h2>One partner for branded merchandise</h2>
<p>Most gifting projects involve several products, a logo, a deadline and a budget. We handle sourcing, sampling, branding and dispatch under one roof so you are not chasing five different vendors for one welcome kit.</p>
<ul>
<li><strong>Custom branding</strong> — screen printing, embroidery, laser engraving, UV printing and embossing.</li>
<li><strong>Bulk pricing</strong> — rates are structured for 50, 500 or 5,000 pieces, with clear MOQs.</li>
<li><strong>Sampling</strong> — approve a physical or digital proof before bulk production starts.</li>
<li><strong>Pan-India delivery</strong> — dispatch to one office or multiple locations with tracking.</li>
</ul>
<h2>What we supply</h2>
<p>Our catalogue covers polo and round-neck T-shirts, sports and baseball caps, metal and plastic pens, metal and leather keychains, stainless steel bottles and sippers, cricket and badminton items, ready-to-gift corporate sets, and steel and plastic household products. If you cannot find a product, share the reference and quantity — we will source it.</p>
<h2>How we work</h2>
<p>Send an enquiry with the product, quantity, branding requirement and delivery city. Our sales team replies within one business day with availability, a bulk quote and the production timeline. For repeat programmes, we can hold agreed pricing and schedule staggered dispatches.</p>
<p>Call or WhatsApp <strong>+91 8779117994</strong> · Email <a href="mailto:zorikosales@gmail.com">zorikosales@gmail.com</a> · Zoriko.in</p>
HTML;

		$contact = <<<'HTML'
<p>Tell us what you need — product, quantity, branding and delivery city. Our team replies within one business day with availability, bulk pricing and the production timeline.</p>
<p>For urgent requirements, call or WhatsApp <strong>+91 8779117994</strong>. We are available Monday to Saturday, 9:30 am to 7:00 pm IST.</p>
HTML;

		$privacy = <<<'HTML'
<p>This privacy policy explains what information ZORIKO.IN collects when you use this website, why we collect it and how we handle it.</p>
<h2>Information we collect</h2>
<p>When you submit an enquiry we collect the name, company, phone number, email address, quantity and message you provide, along with the product you enquired about. We also record basic technical information such as the page you submitted from and an anonymised hash of your IP address for spam prevention.</p>
<h2>How we use it</h2>
<ul>
<li>To respond to your enquiry and prepare a quotation.</li>
<li>To contact you about your requirement by phone, WhatsApp or email.</li>
<li>To prevent spam and abuse of the enquiry form.</li>
<li>To keep a record of business correspondence for accounting and follow-up.</li>
</ul>
<p>We do not sell your personal information. We do not process payments on this website and we do not collect card details.</p>
<h2>Cookies and analytics</h2>
<p>This website uses only essential cookies required for security and normal operation. We do not load third-party advertising or tracking scripts.</p>
<h2>Retention</h2>
<p>Enquiry records are retained for as long as needed to serve your requirement and meet statutory obligations. You can ask us to delete your enquiry data by writing to <a href="mailto:zorikosales@gmail.com">zorikosales@gmail.com</a>.</p>
<h2>Your rights</h2>
<p>You may request access to, correction of, or deletion of the personal information you have shared with us. Contact us at <a href="mailto:zorikosales@gmail.com">zorikosales@gmail.com</a> or call +91 8779117994.</p>
<h2>Updates</h2>
<p>We may update this policy from time to time. The current version is always published on this page.</p>
HTML;

		$pages = array();

		$pages['home'] = $this->page(
			'home',
			'Home',
			'',
			'',
			'ZORIKO.IN — Corporate Gifting & Custom Merchandise Manufacturer',
			'Custom apparel, caps, pens, keychains, bottles, sports items, corporate gift sets and household products with logo branding. Bulk pricing and pan-India delivery.'
		);

		$pages['about'] = $this->page(
			'about',
			'About Us',
			$about,
			'',
			'About ZORIKO.IN — Gifting & Manufacturing',
			'Mumbai-based gifting and manufacturing partner for branded apparel, caps, pens, keychains, bottles, sports items, gift sets and household products.'
		);

		$pages['contact'] = $this->page(
			'contact',
			'Contact Us',
			$contact,
			'page-contact.php',
			'Contact ZORIKO.IN — Bulk Quotes & Custom Branding',
			'Talk to our team about bulk pricing, logo branding, samples and delivery. Call or WhatsApp +91 8779117994 or send an enquiry.'
		);

		$pages['privacy'] = $this->page(
			'privacy-policy',
			'Privacy Policy',
			$privacy,
			'',
			'Privacy Policy — ZORIKO.IN',
			'How ZORIKO.IN collects, uses and protects the information you share through website enquiries.'
		);

		WP_CLI::log( 'Pages ready.' );
		return $pages;
	}

	/**
	 * Create or update a page.
	 *
	 * @param string $slug     Slug.
	 * @param string $title    Title.
	 * @param string $content  Content.
	 * @param string $template Page template.
	 * @param string $seo_title SEO title.
	 * @param string $seo_desc  SEO description.
	 * @return int
	 */
	private function page( $slug, $title, $content, $template = '', $seo_title = '', $seo_desc = '' ) {
		$existing = $this->find_post( $slug, 'page' );
		$data     = array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		);

		if ( $existing ) {
			$data['ID'] = $existing->ID;
			$id         = wp_update_post( $data );
			$id         = is_wp_error( $id ) ? $existing->ID : $id;
		} else {
			$menu_order = 'home' === $slug ? 1 : 10;
			$data['menu_order'] = $menu_order;
			$id = wp_insert_post( $data );
		}

		if ( is_wp_error( $id ) || ! $id ) {
			WP_CLI::error( 'Could not create page: ' . $slug );
		}

		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
		if ( $seo_title ) {
			update_post_meta( $id, '_b2b_seo_title', $seo_title );
		}
		if ( $seo_desc ) {
			update_post_meta( $id, '_b2b_seo_description', $seo_desc );
		}

		return (int) $id;
	}

	/**
	 * Create products with images and metadata.
	 */
	private function seed_products() {
		$products = $this->product_data();
		$index    = 0;

		foreach ( $products as $product ) {
			$index++;
			$existing = $this->find_post( $product['slug'], 'product' );

			$content = $this->product_content( $product );

			$post_data = array(
				'post_title'     => $product['title'],
				'post_name'      => $product['slug'],
				'post_content'   => $content,
				'post_excerpt'   => $product['excerpt'],
				'post_status'    => 'publish',
				'post_type'      => 'product',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			);

			if ( $existing ) {
				$post_data['ID'] = $existing->ID;
				$post_id         = wp_update_post( $post_data );
				$post_id         = is_wp_error( $post_id ) ? $existing->ID : $post_id;
			} else {
				$post_id = wp_insert_post( $post_data );
			}

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				WP_CLI::warning( 'Skipped product: ' . $product['title'] );
				continue;
			}

			wp_set_object_terms( $post_id, array( $product['category'] ), 'product_category' );

			update_post_meta( $post_id, '_b2b_customization', $product['customization'] );
			update_post_meta( $post_id, '_b2b_moq', $product['moq'] );
			update_post_meta( $post_id, '_b2b_unit', $product['unit'] );
			update_post_meta( $post_id, '_b2b_material', $product['material'] );
			update_post_meta( $post_id, '_b2b_origin', $product['origin'] );
			update_post_meta( $post_id, '_b2b_specs', $product['specs'] );

			if ( $product['featured'] ) {
				update_post_meta( $post_id, '_b2b_featured', '1' );
			} else {
				delete_post_meta( $post_id, '_b2b_featured' );
			}

			$main_id = $this->product_image( $product, $index, 'main' );
			if ( $main_id ) {
				set_post_thumbnail( $post_id, $main_id );
			}

			$has_real_photo = is_file( 'D:/wordpress-B2B/generated/' . $product['slug'] . '.jpg' );
			if ( $has_real_photo ) {
				// Real photo is the thumbnail; no generated detail placeholder needed.
				update_post_meta( $post_id, '_b2b_gallery', array() );
			} else {
				$detail_id = $this->product_image( $product, $index, 'detail' );
				if ( $detail_id ) {
					update_post_meta( $post_id, '_b2b_gallery', array( $detail_id ) );
				}
			}
		}

		WP_CLI::log( 'Products ready: ' . $index );
	}

	/**
	 * Build product content HTML.
	 *
	 * @param array $product Product data.
	 * @return string
	 */
	private function product_content( $product ) {
		$list = '';
		foreach ( $product['features'] as $feature ) {
			$list .= '<li>' . esc_html( $feature ) . '</li>';
		}

		return '<p>' . esc_html( $product['intro'] ) . '</p>' .
			'<h2>Key features</h2><ul>' . $list . '</ul>' .
			'<h2>Customisation</h2><p>' . esc_html( $product['customization'] ) . '</p>' .
			'<h2>Bulk orders</h2><p>Send your quantity, branding requirement and delivery city. We will confirm stock, sampling time and bulk pricing within one business day. Custom packaging and multi-location dispatch are available on request.</p>';
	}

	/**
	 * Seed product definitions.
	 *
	 * @return array
	 */
	private function product_data() {
		return array(
			array(
				'slug'          => 'premium-polo-tshirt',
				'title'         => 'Premium Polo T-Shirt',
				'category'      => 'apparels',
				'excerpt'       => 'Cotton piqué polo with a ribbed collar and two-button placket, ready for embroidery or screen printing.',
				'intro'         => 'A smart-casual polo built for corporate uniforms, events and dealer kits. The 220 GSM cotton piqué holds its shape through repeated washes and gives embroidery a clean, premium finish.',
				'features'      => array( '220 GSM cotton piqué', 'Ribbed collar and cuffs', 'Two-button placket with spare button', 'Side vents for comfort', 'Unisex sizes S to XXL' ),
				'customization' => 'Chest logo embroidery, screen-printed back, woven neck label and individual poly bag with your branding.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Cotton piqué',
				'origin'        => 'India',
				'featured'      => true,
				'badge'         => 'ZR-01',
				'specs'         => array(
					array( 'key' => 'Fabric', 'value' => '220 GSM cotton piqué' ),
					array( 'key' => 'Fit', 'value' => 'Regular, unisex' ),
					array( 'key' => 'Sizes', 'value' => 'S, M, L, XL, XXL' ),
					array( 'key' => 'Collar', 'value' => 'Ribbed knit' ),
					array( 'key' => 'Branding', 'value' => 'Embroidery / screen print' ),
					array( 'key' => 'Packing', 'value' => 'Individual poly bag' ),
				),
			),
			array(
				'slug'          => 'dry-fit-round-neck-tshirt',
				'title'         => 'Dry-Fit Round Neck T-Shirt',
				'category'      => 'apparels',
				'excerpt'       => 'Lightweight moisture-wicking round-neck tee for sports days, marathons and staff uniforms.',
				'intro'         => 'A quick-dry polyester tee that keeps its colour and print through active use. The soft, breathable knit is a practical choice for large staff teams and outdoor events.',
				'features'      => array( '160 GSM polyester dry-fit knit', 'Moisture-wicking and quick-dry', 'Ribbed round neck', 'Double-needle hem', 'Sizes XS to XXL' ),
				'customization' => 'Full-colour sublimation, screen printing or chest embroidery. Name and number printing available for events.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Polyester dry-fit',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-02',
				'specs'         => array(
					array( 'key' => 'Fabric', 'value' => '160 GSM polyester' ),
					array( 'key' => 'Finish', 'value' => 'Moisture-wicking' ),
					array( 'key' => 'Sizes', 'value' => 'XS to XXL' ),
					array( 'key' => 'Neck', 'value' => 'Ribbed round neck' ),
					array( 'key' => 'Branding', 'value' => 'Sublimation / screen print' ),
					array( 'key' => 'Packing', 'value' => 'Individual poly bag' ),
				),
			),
			array(
				'slug'          => 'sports-cap',
				'title'         => 'Sports Cap',
				'category'      => 'caps',
				'excerpt'       => 'Six-panel cotton twill sports cap with an adjustable strap and curved visor.',
				'intro'         => 'A comfortable everyday cap for sports events, promotions and staff uniforms. The structured front panel gives embroidered logos a clean, readable shape.',
				'features'      => array( 'Six-panel cotton twill construction', 'Curved visor with matching trim', 'Adjustable metal buckle strap', 'Embroidered eyelets', 'One size fits most' ),
				'customization' => 'Front embroidery, side and back embroidery, woven patch or screen-printed logo.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Cotton twill',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-03',
				'specs'         => array(
					array( 'key' => 'Fabric', 'value' => 'Cotton twill' ),
					array( 'key' => 'Panels', 'value' => '6' ),
					array( 'key' => 'Closure', 'value' => 'Adjustable metal buckle' ),
					array( 'key' => 'Size', 'value' => 'One size fits most' ),
					array( 'key' => 'Branding', 'value' => 'Embroidery / patch' ),
					array( 'key' => 'Packing', 'value' => '25 pieces per carton' ),
				),
			),
			array(
				'slug'          => 'corporate-baseball-cap',
				'title'         => 'Corporate Baseball Cap',
				'category'      => 'caps',
				'excerpt'       => 'Heavy brushed-cotton baseball cap with a structured crown and premium metal closure.',
				'intro'         => 'A heavier, premium cap for corporate giveaways, dealer kits and outdoor campaigns. The brushed cotton finish and metal closure lift it above a standard promotional cap.',
				'features'      => array( 'Heavy brushed cotton', 'Structured six-panel crown', 'Premium metal slide closure', 'Pre-curved visor', 'Sweatband for comfort' ),
				'customization' => '3D puff embroidery, flat embroidery, leather patch or woven label on the front and back.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Brushed cotton',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-04',
				'specs'         => array(
					array( 'key' => 'Fabric', 'value' => 'Heavy brushed cotton' ),
					array( 'key' => 'Panels', 'value' => '6, structured' ),
					array( 'key' => 'Closure', 'value' => 'Metal slide buckle' ),
					array( 'key' => 'Size', 'value' => 'Adjustable' ),
					array( 'key' => 'Branding', 'value' => '3D embroidery / leather patch' ),
					array( 'key' => 'Packing', 'value' => '25 pieces per carton' ),
				),
			),
			array(
				'slug'          => 'metal-ball-pen',
				'title'         => 'Metal Ball Pen',
				'category'      => 'pens',
				'excerpt'       => 'Brass-body twist ball pen with a smooth lacquer finish and laser-engraved logo.',
				'intro'         => 'A solid metal pen that feels right in the hand and keeps your logo visible on every desk. The twist mechanism and refillable cartridge make it a lasting corporate gift.',
				'features'      => array( 'Brass body with lacquer finish', 'Smooth twist mechanism', 'Refillable blue ink cartridge', 'Chrome trim and clip', 'Presentation box available' ),
				'customization' => 'Laser engraving on the barrel, UV colour printing or a debossed logo on the gift box.',
				'moq'           => '100',
				'unit'          => 'pieces',
				'material'      => 'Brass',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-05',
				'specs'         => array(
					array( 'key' => 'Body', 'value' => 'Brass with lacquer' ),
					array( 'key' => 'Mechanism', 'value' => 'Twist action' ),
					array( 'key' => 'Ink', 'value' => 'Blue, refillable' ),
					array( 'key' => 'Length', 'value' => '138 mm' ),
					array( 'key' => 'Branding', 'value' => 'Laser engraving / UV print' ),
					array( 'key' => 'Packing', 'value' => 'Individual gift box' ),
				),
			),
			array(
				'slug'          => 'plastic-promotional-pen',
				'title'         => 'Plastic Promotional Pen',
				'category'      => 'pens',
				'excerpt'       => 'Lightweight ABS push-button pen for high-volume events, schools and dealer distribution.',
				'intro'         => 'An affordable, reliable pen for large giveaways where quantity matters. The smooth barrel gives printed logos good visibility without a premium price.',
				'features'      => array( 'Durable ABS plastic body', 'Push-button mechanism', 'Comfortable rubber grip', 'Blue or black ink', 'Wide colour range' ),
				'customization' => 'Screen printing on the barrel, clip printing or full-wrap digital print for larger orders.',
				'moq'           => '200',
				'unit'          => 'pieces',
				'material'      => 'ABS plastic',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-06',
				'specs'         => array(
					array( 'key' => 'Body', 'value' => 'ABS plastic' ),
					array( 'key' => 'Mechanism', 'value' => 'Push button' ),
					array( 'key' => 'Grip', 'value' => 'Rubberised' ),
					array( 'key' => 'Ink', 'value' => 'Blue / black' ),
					array( 'key' => 'Branding', 'value' => 'Screen print' ),
					array( 'key' => 'Packing', 'value' => '50 pieces per box' ),
				),
			),
			array(
				'slug'          => 'metal-keychain',
				'title'         => 'Metal Keychain',
				'category'      => 'keychains',
				'excerpt'       => 'Zinc-alloy keychain with a polished finish, split ring and optional custom shape.',
				'intro'         => 'A sturdy metal keychain that works as a small, useful gift for clients, dealers and event visitors. The weight and finish make it feel more considered than a plastic token.',
				'features'      => array( 'Zinc-alloy body', 'Polished chrome or matte finish', 'Sturdy split ring', 'Standard or custom die shape', 'Velvet pouch available' ),
				'customization' => 'Laser engraving, soft enamel colour fill, UV print or a die-struck logo on both sides.',
				'moq'           => '100',
				'unit'          => 'pieces',
				'material'      => 'Zinc alloy',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-07',
				'specs'         => array(
					array( 'key' => 'Material', 'value' => 'Zinc alloy' ),
					array( 'key' => 'Finish', 'value' => 'Chrome / matte' ),
					array( 'key' => 'Size', 'value' => '40 × 28 mm (standard)' ),
					array( 'key' => 'Ring', 'value' => 'Split ring' ),
					array( 'key' => 'Branding', 'value' => 'Engraving / enamel' ),
					array( 'key' => 'Packing', 'value' => 'Poly bag / velvet pouch' ),
				),
			),
			array(
				'slug'          => 'leather-keychain',
				'title'         => 'Leather Keychain',
				'category'      => 'keychains',
				'excerpt'       => 'PU leather and metal keychain with a debossed or embossed logo for premium gifting.',
				'intro'         => 'A softer, more premium keychain for executive gift sets and festive hampers. The stitched leather tab carries a debossed logo neatly and pairs well with diaries and pens.',
				'features'      => array( 'PU leather tab with stitching', 'Metal split ring and clasp', 'Slim, pocket-friendly profile', 'Available in tan, black and navy', 'Gift pouch available' ),
				'customization' => 'Debossing, foil embossing or a small metal plate with laser engraving.',
				'moq'           => '100',
				'unit'          => 'pieces',
				'material'      => 'PU leather and metal',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-08',
				'specs'         => array(
					array( 'key' => 'Material', 'value' => 'PU leather, metal' ),
					array( 'key' => 'Colours', 'value' => 'Tan, black, navy' ),
					array( 'key' => 'Size', 'value' => '75 × 20 mm' ),
					array( 'key' => 'Hardware', 'value' => 'Split ring and clasp' ),
					array( 'key' => 'Branding', 'value' => 'Deboss / foil emboss' ),
					array( 'key' => 'Packing', 'value' => 'Poly bag / gift pouch' ),
				),
			),
			array(
				'slug'          => 'stainless-steel-bottle-750ml',
				'title'         => 'Stainless Steel Bottle 750 ml',
				'category'      => 'bottles-sippers',
				'excerpt'       => 'Single-wall stainless steel bottle with a leak-proof cap and laser-engraved logo.',
				'intro'         => 'A durable daily-use bottle for staff, gyms and corporate gifting. The food-grade stainless steel body resists odour and the wide mouth makes cleaning easy.',
				'features'      => array( 'Food-grade 304 stainless steel', '750 ml capacity', 'Leak-proof screw cap', 'Wide mouth for ice and cleaning', 'Powder-coated colour options' ),
				'customization' => 'Laser engraving, UV print or a printed sleeve. Individual gift boxes available.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => '304 stainless steel',
				'origin'        => 'India',
				'featured'      => true,
				'badge'         => 'ZR-09',
				'specs'         => array(
					array( 'key' => 'Capacity', 'value' => '750 ml' ),
					array( 'key' => 'Material', 'value' => '304 stainless steel' ),
					array( 'key' => 'Finish', 'value' => 'Powder-coated' ),
					array( 'key' => 'Cap', 'value' => 'Leak-proof screw cap' ),
					array( 'key' => 'Branding', 'value' => 'Laser engraving / UV print' ),
					array( 'key' => 'Packing', 'value' => 'Individual box' ),
				),
			),
			array(
				'slug'          => 'plastic-sipper-bottle-600ml',
				'title'         => 'Plastic Sipper Bottle 600 ml',
				'category'      => 'bottles-sippers',
				'excerpt'       => 'BPA-free plastic sipper with a flip-top lid and carry loop for schools and sports.',
				'intro'         => 'A lightweight sipper bottle for school kits, sports events and staff welcome packs. The flip-top lid opens one-handed and the carry loop clips easily to a bag.',
				'features'      => array( 'BPA-free PP / Tritan body', '600 ml capacity', 'Flip-top leak-resistant lid', 'Carry loop', 'Transparent and solid colour options' ),
				'customization' => 'Screen printing or UV print on the body, lid and carry loop.',
				'moq'           => '100',
				'unit'          => 'pieces',
				'material'      => 'BPA-free plastic',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-10',
				'specs'         => array(
					array( 'key' => 'Capacity', 'value' => '600 ml' ),
					array( 'key' => 'Material', 'value' => 'BPA-free PP / Tritan' ),
					array( 'key' => 'Lid', 'value' => 'Flip-top' ),
					array( 'key' => 'Loop', 'value' => 'Integrated carry loop' ),
					array( 'key' => 'Branding', 'value' => 'Screen / UV print' ),
					array( 'key' => 'Packing', 'value' => '50 pieces per carton' ),
				),
			),
			array(
				'slug'          => 'leather-cricket-ball',
				'title'         => 'Leather Cricket Ball',
				'category'      => 'sports-items',
				'excerpt'       => 'Alum-tanned leather cricket ball with a hand-stitched seam for clubs, schools and tournaments.',
				'intro'         => 'A properly constructed cricket ball for practice and club matches. The alum-tanned leather and hand-stitched seam hold their shape and provide consistent bounce.',
				'features'      => array( 'Alum-tanned leather cover', 'Hand-stitched seam', 'Cork and wool core', '156 g match weight', 'Available in red and white' ),
				'customization' => 'Logo stamping or foil print on the ball, plus branded team packaging for tournaments.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Leather',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-11',
				'specs'         => array(
					array( 'key' => 'Weight', 'value' => '156 g' ),
					array( 'key' => 'Cover', 'value' => 'Alum-tanned leather' ),
					array( 'key' => 'Core', 'value' => 'Cork and wool' ),
					array( 'key' => 'Seam', 'value' => 'Hand-stitched' ),
					array( 'key' => 'Colour', 'value' => 'Red / white' ),
					array( 'key' => 'Branding', 'value' => 'Logo stamp / foil print' ),
				),
			),
			array(
				'slug'          => 'badminton-racket-set',
				'title'         => 'Badminton Racket Set',
				'category'      => 'sports-items',
				'excerpt'       => 'Two aluminium rackets, three shuttles and a carry cover for corporate sports days.',
				'intro'         => 'A ready-to-play badminton set for employee engagement, school programmes and family events. The lightweight rackets suit beginners and casual players.',
				'features'      => array( 'Two aluminium shaft rackets', 'Three nylon shuttles', 'Zip carry cover', 'Cushioned grips', 'Suitable for indoor and outdoor play' ),
				'customization' => 'Logo print on the carry cover, racket shaft and gift box.',
				'moq'           => '25',
				'unit'          => 'sets',
				'material'      => 'Aluminium and nylon',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-12',
				'specs'         => array(
					array( 'key' => 'Contents', 'value' => '2 rackets, 3 shuttles' ),
					array( 'key' => 'Racket', 'value' => 'Aluminium shaft' ),
					array( 'key' => 'Shuttle', 'value' => 'Nylon' ),
					array( 'key' => 'Cover', 'value' => 'Zip carry bag' ),
					array( 'key' => 'Branding', 'value' => 'Print on cover' ),
					array( 'key' => 'Packing', 'value' => '10 sets per carton' ),
				),
			),
			array(
				'slug'          => '3-in-1-kettle-mug-gift-set',
				'title'         => '3-in-1 Kettle & Mug Gift Set',
				'category'      => 'corporate-gift-sets',
				'excerpt'       => 'Electric kettle with two ceramic mugs in a branded gift box — a practical festive gift.',
				'intro'         => 'A useful kitchen gift for Diwali, onboarding and client appreciation. The set combines a compact electric kettle with two mugs and ships in a presentation box that can carry your logo.',
				'features'      => array( '1.2 litre electric kettle', 'Two 300 ml ceramic mugs', 'Stainless steel heating base', 'Auto shut-off and boil-dry protection', 'Printed gift box' ),
				'customization' => 'Logo print on the kettle, mugs and gift box. Ribbon and greeting card inserts available.',
				'moq'           => '25',
				'unit'          => 'sets',
				'material'      => 'Steel, plastic and ceramic',
				'origin'        => 'India',
				'featured'      => true,
				'badge'         => 'ZR-13',
				'specs'         => array(
					array( 'key' => 'Kettle capacity', 'value' => '1.2 litres' ),
					array( 'key' => 'Mugs', 'value' => '2 × 300 ml ceramic' ),
					array( 'key' => 'Power', 'value' => '1200 W' ),
					array( 'key' => 'Safety', 'value' => 'Auto shut-off' ),
					array( 'key' => 'Branding', 'value' => 'Print on box / products' ),
					array( 'key' => 'Packing', 'value' => 'Individual gift box' ),
				),
			),
			array(
				'slug'          => 'executive-gift-set',
				'title'         => 'Executive Gift Set',
				'category'      => 'corporate-gift-sets',
				'excerpt'       => 'A4 diary, metal pen, keychain and steel bottle packed in a premium branded box.',
				'intro'         => 'A complete welcome or appreciation kit for managers, clients and delegates. Every item can carry the same logo, giving the set a consistent, considered look.',
				'features'      => array( 'A4 PU diary, 160 pages', 'Metal ball pen', 'Metal keychain', '750 ml steel bottle', 'Rigid presentation box with foam insert' ),
				'customization' => 'Logo on the diary, pen, keychain, bottle and box lid. Custom box colour and insert layout available.',
				'moq'           => '25',
				'unit'          => 'sets',
				'material'      => 'PU, metal and steel',
				'origin'        => 'India',
				'featured'      => true,
				'badge'         => 'ZR-14',
				'specs'         => array(
					array( 'key' => 'Contents', 'value' => 'Diary, pen, keychain, bottle' ),
					array( 'key' => 'Diary', 'value' => 'A4 PU, 160 pages' ),
					array( 'key' => 'Bottle', 'value' => '750 ml stainless steel' ),
					array( 'key' => 'Box', 'value' => 'Rigid gift box' ),
					array( 'key' => 'Branding', 'value' => 'Logo on all items' ),
					array( 'key' => 'Packing', 'value' => 'Individual gift box' ),
				),
			),
			array(
				'slug'          => 'stainless-steel-lunch-box',
				'title'         => 'Stainless Steel Lunch Box',
				'category'      => 'household-utility',
				'excerpt'       => 'Three-tier stainless steel lunch box with a clip-lock lid and insulated outer cover.',
				'intro'         => 'A practical lunch box for staff canteens, school kits and household retail. The three compartments keep food separate and the outer cover helps hold temperature.',
				'features'      => array( 'Three stainless steel compartments', 'Clip-lock lid', 'Insulated fabric outer cover', 'Leak-resistant individual containers', 'Easy to clean' ),
				'customization' => 'Logo print on the outer cover, lid and packaging.',
				'moq'           => '50',
				'unit'          => 'pieces',
				'material'      => 'Stainless steel',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-15',
				'specs'         => array(
					array( 'key' => 'Compartments', 'value' => '3' ),
					array( 'key' => 'Material', 'value' => 'Food-grade stainless steel' ),
					array( 'key' => 'Lid', 'value' => 'Clip-lock' ),
					array( 'key' => 'Cover', 'value' => 'Insulated fabric' ),
					array( 'key' => 'Branding', 'value' => 'Print on cover' ),
					array( 'key' => 'Packing', 'value' => 'Individual box' ),
				),
			),
			array(
				'slug'          => 'plastic-storage-container-set',
				'title'         => 'Plastic Storage Container Set',
				'category'      => 'household-utility',
				'excerpt'       => 'Set of three airtight BPA-free storage containers for kitchen and household use.',
				'intro'         => 'A stackable storage set for kitchen staples, snacks and household retail shelves. The airtight lids and clear bodies make contents easy to identify.',
				'features'      => array( 'Set of three containers (500, 1000, 1500 ml)', 'BPA-free food-grade plastic', 'Airtight clip lids', 'Stackable design', 'Clear body with measurement marks' ),
				'customization' => 'Logo print on lids, bodies and shrink-pack labels.',
				'moq'           => '100',
				'unit'          => 'sets',
				'material'      => 'BPA-free plastic',
				'origin'        => 'India',
				'featured'      => false,
				'badge'         => 'ZR-16',
				'specs'         => array(
					array( 'key' => 'Set', 'value' => '500 + 1000 + 1500 ml' ),
					array( 'key' => 'Material', 'value' => 'BPA-free PP' ),
					array( 'key' => 'Lid', 'value' => 'Airtight clip lock' ),
					array( 'key' => 'Stackable', 'value' => 'Yes' ),
					array( 'key' => 'Branding', 'value' => 'Print on lid / body' ),
					array( 'key' => 'Packing', 'value' => 'Shrink pack' ),
				),
			),
		);
	}

	/**
	 * Generate and attach a product image.
	 *
	 * @param array  $product Product.
	 * @param int    $index   Index.
	 * @param string $variant Main or detail.
	 * @return int
	 */
	private function product_image( $product, $index, $variant ) {
		// Prefer a real product photo when one is present in generated/.
		if ( 'main' === $variant ) {
			$real_photo = 'D:/wordpress-B2B/generated/' . $product['slug'] . '.jpg';
			if ( is_file( $real_photo ) ) {
				$real_bits = file_get_contents( $real_photo ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				if ( $real_bits ) {
					return $this->attach_image( 'zoriko-' . $product['slug'] . '-main.jpg', $real_bits, 'image/jpeg', $product['title'] );
				}
			}
		}

		$size  = 1200;
		$image = imagecreatetruecolor( $size, $size );

		$bg     = imagecolorallocate( $image, 255, 247, 245 );
		$soft   = imagecolorallocate( $image, 255, 235, 232 );
		$white  = imagecolorallocate( $image, 255, 255, 255 );
		$accent = imagecolorallocate( $image, 240, 69, 69 );
		$ink    = imagecolorallocate( $image, 23, 24, 28 );
		$muted  = imagecolorallocate( $image, 122, 124, 132 );
		$hairline = imagecolorallocate( $image, 233, 226, 224 );

		imagefilledrectangle( $image, 0, 0, $size, $size, $bg );

		// Soft coral shapes.
		imagefilledellipse( $image, 1010, 130, 520, 520, $soft );
		imagesetthickness( $image, 3 );
		imageellipse( $image, 1010, 130, 640, 640, $hairline );
		imagefilledellipse( $image, 1080, 1010, 230, 230, $accent );

		$bold = $this->font( true );
		$reg  = $this->font( false );

		if ( $bold ) {
			imagettftext( $image, 20, 0, 90, 126, $accent, $bold, $this->product_category_label( $product['category'] ) );
		}
		imagefilledrectangle( $image, 90, 150, 196, 158, $accent );

		$title = $product['title'];
		$lines = $bold ? $this->wrap_text( $title, $bold, 62, 820 ) : array( $title );
		$y     = 260;
		foreach ( array_slice( $lines, 0, 3 ) as $line ) {
			if ( $bold ) {
				imagettftext( $image, 62, 0, 88, $y, $ink, $bold, $line );
			} else {
				imagestring( $image, 5, 90, $y - 30, $line, $ink );
			}
			$y += 86;
		}

		if ( 'detail' === $variant ) {
			$bullets = array( 'Bulk & project pricing', 'Logo printing & engraving', 'Pan-India delivery' );
			$y       = max( 560, $y + 40 );
			foreach ( $bullets as $bullet ) {
				if ( $bold ) {
					imagefilledellipse( $image, 104, $y - 10, 14, 14, $accent );
					imagettftext( $image, 30, 0, 130, $y, $ink, $bold, $bullet );
				}
				$y += 62;
			}
			if ( $bold ) {
				imagettftext( $image, 18, 0, 90, 1100, $muted, $bold, 'GET THE BEST PRICE AT ZORIKO.IN' );
			}
		} else {
			$badge = $product['badge'];
			if ( $bold ) {
				$badge_box = imagettfbbox( 22, 0, $bold, $badge );
				$badge_w   = abs( $badge_box[2] - $badge_box[0] ) + 40;
				$this->rounded_rect( $image, 1080 - $badge_w, 82, 1116, 130, 12, $accent );
				imagettftext( $image, 22, 0, 1100 - $badge_w, 115, $white, $bold, $badge );

				$number = str_pad( (string) $index, 2, '0', STR_PAD_LEFT );
				imagettftext( $image, 200, 0, 840, 1010, $hairline, $bold, $number );
			}
		}

		if ( $bold ) {
			imagettftext( $image, 22, 0, 90, 1120, $ink, $bold, 'ZORIKO.IN' );
			imagettftext( $image, 15, 0, 92, 1152, $accent, $bold, 'GIFTING & MANUFACTURING' );
			imagettftext( $image, 16, 0, 820, 1120, $muted, $bold, 'GET BEST PRICE' );
		}

		ob_start();
		imagejpeg( $image, null, 90 );
		$bits = ob_get_clean();
		imagedestroy( $image );

		$filename = 'zoriko-' . $product['slug'] . '-' . $variant . '.jpg';

		return $this->attach_image( $filename, $bits, 'image/jpeg', $product['title'] . ( 'detail' === $variant ? ' — branding and supply details' : '' ) );
	}

	/**
	 * Category label.
	 *
	 * @param string $slug Slug.
	 * @return string
	 */
	private function product_category_label( $slug ) {
		$labels = array(
			'apparels'            => 'APPARELS',
			'caps'                => 'CAPS',
			'pens'                => 'PENS',
			'keychains'           => 'KEYCHAINS',
			'bottles-sippers'     => 'BOTTLES & SIPPERS',
			'sports-items'        => 'SPORTS ITEMS',
			'corporate-gift-sets' => 'CORPORATE GIFT SETS',
			'household-utility'   => 'HOUSEHOLD & UTILITY',
		);

		return $labels[ $slug ] ?? 'CORPORATE GIFTING';
	}

	/**
	 * Wrap text to a pixel width using the TTF font.
	 *
	 * @param string $text  Text.
	 * @param string $font  Font path.
	 * @param int    $size  Font size.
	 * @param int    $width Max width.
	 * @return string[]
	 */
	private function wrap_text( $text, $font, $size, $width ) {
		$words = preg_split( '/\s+/', $text );
		$lines = array();
		$line  = '';

		foreach ( $words as $word ) {
			$candidate = trim( $line . ' ' . $word );
			$box       = imagettfbbox( $size, 0, $font, $candidate );
			$line_w    = abs( $box[2] - $box[0] );
			if ( $line_w > $width && '' !== $line ) {
				$lines[] = $line;
				$line    = $word;
			} else {
				$line = $candidate;
			}
		}

		if ( $line ) {
			$lines[] = $line;
		}

		return $lines;
	}

	/**
	 * Draw a filled rounded rectangle.
	 *
	 * @param GdImage $image  Image.
	 * @param int     $x1     Left.
	 * @param int     $y1     Top.
	 * @param int     $x2     Right.
	 * @param int     $y2     Bottom.
	 * @param int     $radius Corner radius.
	 * @param int     $color  Colour.
	 */
	private function rounded_rect( $image, $x1, $y1, $x2, $y2, $radius, $color ) {
		$radius = max( 0, min( $radius, (int) ( ( $x2 - $x1 ) / 2 ), (int) ( ( $y2 - $y1 ) / 2 ) ) );
		imagefilledrectangle( $image, $x1 + $radius, $y1, $x2 - $radius, $y2, $color );
		imagefilledrectangle( $image, $x1, $y1 + $radius, $x2, $y2 - $radius, $color );
		if ( $radius > 0 ) {
			$d = $radius * 2;
			imagefilledellipse( $image, $x1 + $radius, $y1 + $radius, $d, $d, $color );
			imagefilledellipse( $image, $x2 - $radius, $y1 + $radius, $d, $d, $color );
			imagefilledellipse( $image, $x1 + $radius, $y2 - $radius, $d, $d, $color );
			imagefilledellipse( $image, $x2 - $radius, $y2 - $radius, $d, $d, $color );
		}
	}

	/**
	 * Draw a filled five-point star.
	 *
	 * @param GdImage $image Image.
	 * @param int     $cx    Centre X.
	 * @param int     $cy    Centre Y.
	 * @param int     $outer Outer radius.
	 * @param int     $inner Inner radius.
	 * @param int     $color Colour.
	 */
	private function draw_star( $image, $cx, $cy, $outer, $inner, $color ) {
		$points = array();
		for ( $i = 0; $i < 10; $i++ ) {
			$radius = ( 0 === $i % 2 ) ? $outer : $inner;
			$angle  = deg2rad( -90 + ( $i * 36 ) );
			$points[] = (int) round( $cx + $radius * cos( $angle ) );
			$points[] = (int) round( $cy + $radius * sin( $angle ) );
		}
		imagefilledpolygon( $image, $points, $color );
	}

	/**
	 * Path to a usable TrueType font.
	 *
	 * @param bool $bold Bold variant.
	 * @return string Empty when none.
	 */
	private function font( $bold = false ) {
		$candidates = $bold
			? array( 'C:/Windows/Fonts/segoeuib.ttf', 'C:/Windows/Fonts/arialbd.ttf' )
			: array( 'C:/Windows/Fonts/segoeui.ttf', 'C:/Windows/Fonts/arial.ttf' );

		foreach ( $candidates as $font ) {
			if ( is_file( $font ) ) {
				return $font;
			}
		}

		return '';
	}

	/**
	 * Save bytes to uploads and create an attachment.
	 *
	 * @param string $filename File name.
	 * @param string $bits     Binary data.
	 * @param string $mime     Mime type.
	 * @param string $alt      Alt text.
	 * @return int
	 */
	private function attach_image( $filename, $bits, $mime, $alt ) {
		$upload = wp_upload_bits( $filename, null, $bits );
		if ( ! empty( $upload['error'] ) ) {
			WP_CLI::warning( 'Image upload failed: ' . $upload['error'] );
			return 0;
		}

		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => $mime,
				'post_title'     => sanitize_text_field( $alt ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$upload['file']
		);

		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
		wp_update_attachment_metadata( $attachment_id, $metadata );
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );

		return (int) $attachment_id;
	}

	/**
	 * Menus and menu locations.
	 *
	 * @param array<string,int> $pages Page IDs.
	 */
	private function seed_menus( $pages ) {
		$primary = $this->menu( 'Primary Menu', 'primary', array(
			array( 'title' => 'Home', 'object_id' => $pages['home'], 'type' => 'page' ),
			array( 'title' => 'Products', 'url' => get_post_type_archive_link( 'product' ), 'type' => 'custom' ),
			array( 'title' => 'About Us', 'object_id' => $pages['about'], 'type' => 'page' ),
			array( 'title' => 'Contact', 'object_id' => $pages['contact'], 'type' => 'page' ),
		) );

		$footer = $this->menu( 'Footer Menu', 'footer', array(
			array( 'title' => 'All Products', 'url' => get_post_type_archive_link( 'product' ), 'type' => 'custom' ),
			array( 'title' => 'About Us', 'object_id' => $pages['about'], 'type' => 'page' ),
			array( 'title' => 'Contact', 'object_id' => $pages['contact'], 'type' => 'page' ),
			array( 'title' => 'Privacy Policy', 'object_id' => $pages['privacy'], 'type' => 'page' ),
		) );

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $primary;
		$locations['footer']  = $footer;
		set_theme_mod( 'nav_menu_locations', $locations );

		WP_CLI::log( 'Menus ready.' );
	}

	/**
	 * Create a menu with items, replacing existing items.
	 *
	 * @param string $name     Menu name.
	 * @param string $location Location slug.
	 * @param array  $items    Items.
	 * @return int
	 */
	private function menu( $name, $location, $items ) {
		unset( $location );
		$menu = wp_get_nav_menu_object( $name );
		if ( $menu ) {
			$menu_id = (int) $menu->term_id;
			$existing = wp_get_nav_menu_items( $menu_id );
			if ( $existing ) {
				foreach ( $existing as $item ) {
					wp_delete_post( $item->ID, true );
				}
			}
		} else {
			$menu_id = wp_create_nav_menu( $name );
		}

		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return 0;
		}

		foreach ( $items as $item ) {
			$args = array(
				'menu-item-title'  => $item['title'],
				'menu-item-status' => 'publish',
			);
			if ( 'page' === $item['type'] ) {
				$args['menu-item-object-id'] = $item['object_id'];
				$args['menu-item-object']    = 'page';
				$args['menu-item-type']      = 'post_type';
			} else {
				$args['menu-item-url']  = $item['url'];
				$args['menu-item-type'] = 'custom';
			}
			wp_update_nav_menu_item( $menu_id, 0, $args );
		}

		return (int) $menu_id;
	}

	/**
	 * Site settings, front page and cleanup.
	 *
	 * @param array<string,int> $pages Page IDs.
	 */
	private function seed_settings( $pages ) {
		update_option( 'blogname', b2b_get_company( 'company_name' ) );
		update_option( 'blogdescription', b2b_get_company( 'tagline' ) );
		update_option( 'timezone_string', 'Asia/Kolkata' );
		update_option( 'date_format', 'd M Y' );
		update_option( 'time_format', 'g:i a' );
		update_option( 'start_of_week', 1 );
		update_option( 'permalink_structure', '/%postname%/' );
		update_option( 'posts_per_page', 12 );
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		update_option( 'users_can_register', 0 );
		update_option( 'blog_public', 1 );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['home'] );
		update_option( 'page_for_posts', 0 );
		update_option( 'wp_page_for_privacy_policy', $pages['privacy'] );

		// Remove WordPress default content.
		foreach ( array( 'hello-world', 'sample-page' ) as $slug ) {
			foreach ( array( 'post', 'page' ) as $type ) {
				$post = $this->find_post( $slug, $type );
				if ( $post ) {
					wp_delete_post( $post->ID, true );
				}
			}
		}

		WP_CLI::log( 'Site settings ready.' );
	}

	/**
	 * Find a post by slug and type.
	 *
	 * @param string $slug Slug.
	 * @param string $type Post type.
	 * @return WP_Post|null
	 */
	private function find_post( $slug, $type ) {
		$posts = get_posts(
			array(
				'name'           => $slug,
				'post_type'      => $type,
				'post_status'    => array( 'publish', 'draft', 'private', 'pending' ),
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);

		return $posts ? $posts[0] : null;
	}
}
