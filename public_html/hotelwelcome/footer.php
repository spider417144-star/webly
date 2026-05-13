<?php include'admin/config.php'?>
<footer>
	<section class="boldSection btSiteFooterWidgets gutter btDoubleRowPadding">
		<div class="port">
			<div class="boldRow" id="boldSiteFooterWidgetsRow">
			<div class="btBox widget_bt_text_image">
			<div class="widget_sp_image-description">
			<h4><span>Address</span></h4>
								<?php 
	$sql1=mysqli_query($con, "select * from text_change where topic='contactus'");
	$row1=mysqli_fetch_array($sql1);
	
	
	?>
			<p><?php echo $row1['description'];?></p>
</div></div>

<div class="btBox widget_nav_menu">
<h4><span>Rooms</span></h4>
<div class="menu-rooms-footer-menu-container">
<ul id="menu-rooms-footer-menu" class="menu">
	<?php
		
		$sql1=mysqli_query($con, "select * from packages");
		while($row1=mysqli_fetch_array($sql1))
		{
		
		?>
<li id="menu-item-683" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-683">
<a href="roomdetail.php?id=<?php echo $row1['id'];?>"><?php echo $row1['package'];?></a></li>
<?php }?>
</ul></div></div>

<div class="btBox widget_nav_menu"><h4><span>Quick Links</span></h4>
<div class="menu-about-us-menu-container">
<ul id="menu-about-us-menu" class="menu">
<li id="menu-item-665" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-665">
<a href="index.php">Home</a></li>
<li id="menu-item-666" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-666">
<a href="aboutus.php">About Us</a></li>
<li id="menu-item-680" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-680">
<a href="gallery.php">Gallery</a></li>
<li id="menu-item-681" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-681">
<a href="restaurant.php">Restaurant Menu</a></li>
<li id="menu-item-667" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-667">
<a href="facilities.php">Facilities</a></li>
<li id="menu-item-682" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-682">
<a href="place.php">Places Of Interest</a></li>
</ul></div></div>
<div class="btBox widget_bt_text_image"><h4><span>Our Location</span></h4>

<div class="widget_sp_image-description">
<!--<p><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.580639507068!2d75.80724881446461!3d26.916801166395214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db6aa517c3119%3A0xa76807efc4341be!2s9%2C+MI+Road%2C+Jayanti+Market%2C+Pink+City%2C+Jaipur%2C+Rajasthan+302001!5e0!3m2!1sen!2sin!4v1464108338859" width="300" height="250" frameborder="0" style="border:0;"allowfullscreen>
</iframe></p>-->
</div></div>	
			</div>
		</div>
	</section>	<section class="boldSection gutter btSiteFooter btGutter">
		<div class="port">
			<div class="boldRow">
				<div class="rowItem btFooterCopy col-md-6 col-sm-12 btTextLeft">
					<p class="copyLine">Copyright by BoldThemes 2016. All rights reserved.</p>				</div><!-- /copy -->
				<div class="rowItem btFooterMenu col-md-6 col-sm-12 btTextRight">
					<ul id="menu-primary-menu-1" class="menu">
					<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-654">
					Designed & Developed by<a href="#">Adhunik Infosoft & Technologies</a></li>
</ul>				</div>
			</div><!-- /boldRow -->
		</div><!-- /port -->
	</section>

</footer>

</div><!-- /pageWrap -->

			<script>
			
				//var yahoo_map = {"yahoo-0": "\uf056", "yahoo-1": "\uf00e", "yahoo-2": "\uf073", "yahoo-3": "\uf01e", "yahoo-4": "\uf01e", "yahoo-5": "\uf017", "yahoo-6": "\uf017", "yahoo-7": "\uf017", "yahoo-8": "\uf015", "yahoo-9": "\uf01a", "yahoo-10": "\uf015", "yahoo-11": "\uf01a", "yahoo-12": "\uf01a", "yahoo-13": "\uf01b", "yahoo-14": "\uf00a", "yahoo-15": "\uf064", "yahoo-16": "\uf01b", "yahoo-17": "\uf015", "yahoo-18": "\uf017", "yahoo-19": "\uf063", "yahoo-20": "\uf014", "yahoo-21": "\uf021", "yahoo-22": "\uf062", "yahoo-23": "\uf050", "yahoo-24": "\uf050", "yahoo-25": "\uf076", "yahoo-26": "\uf013", "yahoo-27": "\uf031", "yahoo-28": "\uf002", "yahoo-29": "\uf031", "yahoo-30": "\uf002", "yahoo-31": "\uf02e", "yahoo-32": "\uf00d", "yahoo-33": "\uf083", "yahoo-34": "\uf00c", "yahoo-35": "\uf017", "yahoo-36": "\uf072", "yahoo-37": "\uf00e", "yahoo-38": "\uf00e", "yahoo-39": "\uf00e", "yahoo-40": "\uf01a", "yahoo-41": "\uf064", "yahoo-42": "\uf01b", "yahoo-43": "\uf064", "yahoo-44": "\uf00c", "yahoo-45": "\uf00e", "yahoo-46": "\uf01b", "yahoo-47": "\uf00e", "yahoo-3200": "\uf077"};

				var yahoo_map = {"yahoo-0": "\uea02", "yahoo-1": "\ue9cd", "yahoo-2": "\ue9f3", "yahoo-3": "\ue9d2", "yahoo-4": "\ue9d2", "yahoo-5": "\ue9cc", "yahoo-6": "\ue9cc", "yahoo-7": "\ue9cc", "yahoo-8": "\ue9d6", "yahoo-9": "\ue9cc", "yahoo-10": "\ue9d6", "yahoo-11": "\ue9cc", "yahoo-12": "\ue9cc", "yahoo-13": "\ue9cf" ,"yahoo-14": "\ue9d0", "yahoo-15": "\ue9cf", "yahoo-16": "\ue9cf", "yahoo-17": "\ue9d6", "yahoo-18": "\ue9cc", "yahoo-19": "\ue9e0", "yahoo-20": "\ue9e0", "yahoo-21": "\ue9d5", "yahoo-22": "\ue9c9", "yahoo-23": "\ue9f3", "yahoo-24": "\ue9f3", "yahoo-25": "\uea12", "yahoo-26": "\ue9dc", "yahoo-27": "\ue9cb", "yahoo-28": "\ue9ca", "yahoo-29": "\ue9cb", "yahoo-30": "\ue9ca", "yahoo-31": "\ue9e4", "yahoo-32": "\ue9e5", "yahoo-33": "\ue9cb", "yahoo-34": "\ue9ca", "yahoo-35": "\ue9cc", "yahoo-36": "\uea0f", "yahoo-37": "\ue9cd", "yahoo-38": "\ue9cd", "yahoo-39": "\ue9cd", "yahoo-40": "\ue9cc", "yahoo-41": "\ue9cf", "yahoo-42": "\ue9cf", "yahoo-43": "\ue9cf", "yahoo-44": "\ue9ca", "yahoo-45": "\ue9cd", "yahoo-46": "\ue9cf", "yahoo-47": "\ue9cd", "yahoo-3200": "\ue9ef"};
				
				(function( $ ) {
					$( document ).ready(function() {
						$.simpleWeather({
							location: '34.0600102, -118.2291214',
							woeid: '',
							unit: 'c',
							success: function( weather ) {
																	$( '#weather573c64e3de7ce .btIconWidgetTitle' ).html( 'Today' );
									$( '#weather573c64e3de7ce .btIcoHolder' ).attr( 'data-ico-wi', yahoo_map[ 'yahoo-' + weather.todayCode ] );
									$( '#weather573c64e3de7ce .btIconWidgetText' ).html( weather.low + '/' + weather.high + '&deg;' + weather.units.temp );
															}
						});
					});
				})( jQuery );
			</script>
					<script>
			
				//var yahoo_map = {"yahoo-0": "\uf056", "yahoo-1": "\uf00e", "yahoo-2": "\uf073", "yahoo-3": "\uf01e", "yahoo-4": "\uf01e", "yahoo-5": "\uf017", "yahoo-6": "\uf017", "yahoo-7": "\uf017", "yahoo-8": "\uf015", "yahoo-9": "\uf01a", "yahoo-10": "\uf015", "yahoo-11": "\uf01a", "yahoo-12": "\uf01a", "yahoo-13": "\uf01b", "yahoo-14": "\uf00a", "yahoo-15": "\uf064", "yahoo-16": "\uf01b", "yahoo-17": "\uf015", "yahoo-18": "\uf017", "yahoo-19": "\uf063", "yahoo-20": "\uf014", "yahoo-21": "\uf021", "yahoo-22": "\uf062", "yahoo-23": "\uf050", "yahoo-24": "\uf050", "yahoo-25": "\uf076", "yahoo-26": "\uf013", "yahoo-27": "\uf031", "yahoo-28": "\uf002", "yahoo-29": "\uf031", "yahoo-30": "\uf002", "yahoo-31": "\uf02e", "yahoo-32": "\uf00d", "yahoo-33": "\uf083", "yahoo-34": "\uf00c", "yahoo-35": "\uf017", "yahoo-36": "\uf072", "yahoo-37": "\uf00e", "yahoo-38": "\uf00e", "yahoo-39": "\uf00e", "yahoo-40": "\uf01a", "yahoo-41": "\uf064", "yahoo-42": "\uf01b", "yahoo-43": "\uf064", "yahoo-44": "\uf00c", "yahoo-45": "\uf00e", "yahoo-46": "\uf01b", "yahoo-47": "\uf00e", "yahoo-3200": "\uf077"};

				var yahoo_map = {"yahoo-0": "\uea02", "yahoo-1": "\ue9cd", "yahoo-2": "\ue9f3", "yahoo-3": "\ue9d2", "yahoo-4": "\ue9d2", "yahoo-5": "\ue9cc", "yahoo-6": "\ue9cc", "yahoo-7": "\ue9cc", "yahoo-8": "\ue9d6", "yahoo-9": "\ue9cc", "yahoo-10": "\ue9d6", "yahoo-11": "\ue9cc", "yahoo-12": "\ue9cc", "yahoo-13": "\ue9cf" ,"yahoo-14": "\ue9d0", "yahoo-15": "\ue9cf", "yahoo-16": "\ue9cf", "yahoo-17": "\ue9d6", "yahoo-18": "\ue9cc", "yahoo-19": "\ue9e0", "yahoo-20": "\ue9e0", "yahoo-21": "\ue9d5", "yahoo-22": "\ue9c9", "yahoo-23": "\ue9f3", "yahoo-24": "\ue9f3", "yahoo-25": "\uea12", "yahoo-26": "\ue9dc", "yahoo-27": "\ue9cb", "yahoo-28": "\ue9ca", "yahoo-29": "\ue9cb", "yahoo-30": "\ue9ca", "yahoo-31": "\ue9e4", "yahoo-32": "\ue9e5", "yahoo-33": "\ue9cb", "yahoo-34": "\ue9ca", "yahoo-35": "\ue9cc", "yahoo-36": "\uea0f", "yahoo-37": "\ue9cd", "yahoo-38": "\ue9cd", "yahoo-39": "\ue9cd", "yahoo-40": "\ue9cc", "yahoo-41": "\ue9cf", "yahoo-42": "\ue9cf", "yahoo-43": "\ue9cf", "yahoo-44": "\ue9ca", "yahoo-45": "\ue9cd", "yahoo-46": "\ue9cf", "yahoo-47": "\ue9cd", "yahoo-3200": "\ue9ef"};
				
				(function( $ ) {
					$( document ).ready(function() {
						$.simpleWeather({
							location: '36.600742, -121.886325',
							woeid: '',
							unit: 'c',
							success: function( weather ) {
																	$( '#weather573c64e3de927 .btIconWidgetTitle' ).html( 'Tomorrow' );
									$( '#weather573c64e3de927 .btIcoHolder' ).attr( 'data-ico-wi', yahoo_map[ 'yahoo-' + weather.forecast[1].code ] );
									$( '#weather573c64e3de927 .btIconWidgetText' ).html( weather.forecast[1].low + '/' + weather.forecast[1].high + '&deg;' + weather.units.temp );
															}
						});
					});
				})( jQuery );
			</script>
		<script type='text/javascript' src='wp-includes/js/comment-reply.min3428.js?ver=4.5.2'></script>
<script type='text/javascript' src='wp-content/plugins/contact-form-7/includes/js/jquery.form.mind03d.js?ver=3.51.0-2014.06.20'></script>
<script type='text/javascript'>
/* <![CDATA[ */
var _wpcf7 = {"loaderUrl":"http:\/\/hotel.bold-themes.com\/summer\/wp-content\/plugins\/contact-form-7\/images\/ajax-loader.gif","recaptchaEmpty":"Please verify that you are not a robot.","sending":"Sending ...","jqueryUi":"1"};
/* ]]> */
</script>
<script type='text/javascript' src='wp-content/plugins/contact-form-7/includes/js/scriptsc1f9.js?ver=4.4.2'></script>
<script type='text/javascript'>
/* <![CDATA[ */
var wc_add_to_cart_params = {"ajax_url":"\/summer\/wp-admin\/admin-ajax.php","wc_ajax_url":"\/summer\/?wc-ajax=%%endpoint%%","i18n_view_cart":"View Cart","cart_url":"http:\/\/hotel.bold-themes.com\/summer\/shop\/cart\/","is_cart":"","cart_redirect_after_add":"no"};
/* ]]> */
</script>
<script type='text/javascript' src='wp-content/plugins/woocommerce/assets/js/frontend/add-to-cart.min4468.js?ver=2.5.5'></script>
<script type='text/javascript' src='wp-content/plugins/woocommerce/assets/js/jquery-blockui/jquery.blockUI.min44fd.js?ver=2.70'></script>
<script type='text/javascript'>
/* <![CDATA[ */
var woocommerce_params = {"ajax_url":"\/summer\/wp-admin\/admin-ajax.php","wc_ajax_url":"\/summer\/?wc-ajax=%%endpoint%%"};
/* ]]> */
</script>
<script type='text/javascript' src='wp-content/plugins/woocommerce/assets/js/frontend/woocommerce.min4468.js?ver=2.5.5'></script>
<script type='text/javascript' src='wp-content/plugins/woocommerce/assets/js/jquery-cookie/jquery.cookie.min330a.js?ver=1.4.1'></script>
<script type='text/javascript'>
/* <![CDATA[ */
var wc_cart_fragments_params = {"ajax_url":"\/summer\/wp-admin\/admin-ajax.php","wc_ajax_url":"\/summer\/?wc-ajax=%%endpoint%%","fragment_name":"wc_fragments"};
/* ]]> */
</script>
<script type='text/javascript' src='wp-content/plugins/woocommerce/assets/js/frontend/cart-fragments.min4468.js?ver=2.5.5'></script>
<script type='text/javascript' src='wp-content/themes/hotelcalifornia/js/footer.misc3428.js?ver=4.5.2'></script>
<script type='text/javascript' src='wp-includes/js/jquery/ui/core.mine899.js?ver=1.11.4'></script>
<script type='text/javascript' src='wp-includes/js/jquery/ui/datepicker.mine899.js?ver=1.11.4'></script>
<script type='text/javascript' src='wp-includes/js/jquery/ui/widget.mine899.js?ver=1.11.4'></script>
<script type='text/javascript' src='wp-includes/js/jquery/ui/button.mine899.js?ver=1.11.4'></script>
<script type='text/javascript' src='wp-includes/js/jquery/ui/spinner.mine899.js?ver=1.11.4'></script>
<script type='text/javascript' src='wp-includes/js/wp-embed.min3428.js?ver=4.5.2'></script>
<script type='text/javascript' src='wp-content/plugins/hotelcalifornia/jquery.simpleWeather.min3428.js?ver=4.5.2'></script>
<script type='text/javascript' src='https://maps.googleapis.com/maps/api/js?v&amp;sensor=false&amp;ver=4.5.2'></script>
<script type='text/javascript' src='wp-content/plugins/hotelcalifornia/bt_gmap3428.js?ver=4.5.2'></script>
<script type='text/javascript' src='wp-content/plugins/hotelcalifornia/bt_parallax3428.js?ver=4.5.2'></script>
</body>

<!-- Mirrored from hotel.bold-themes.com/summer/ by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 18 May 2016 12:52:42 GMT -->
</html>