<?php
/**
 * Login form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/global/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @package 	WooCommerce/Templates
 * @version     9.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( is_user_logged_in() ) {
	return;
}

?>
<form class="woocommerce-form woocommerce-form-login login" method="post" <?php if( $hidden ) { echo 'style="display:none;"'; } ?>>
	<div class="row">
		<div class="col-lg-4">
		

			<?php do_action( 'woocommerce_login_form_start' ); ?>
			<div class="form-group">
				<label><?php echo esc_html__( 'Username or email *', 'horseno' );?></label>
				<input placeholder="<?php esc_html_e( 'Username or email', 'horseno' ); ?>" type="text" class="form-control" name="username" id="username" autocomplete="username" />
			</div>
			<div class="form-group">
				<label><?php echo esc_html__( 'Password *', 'horseno' );?></label>
				<input placeholder="<?php esc_html_e( 'Password', 'horseno' ); ?>" class="form-control" type="password" name="password" id="password" autocomplete="current-password" />
			</div>
			<div class="clear"></div>

			<?php do_action( 'woocommerce_login_form' ); ?>

		    <div class="form-group">
				<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" />
	            <label for="rememberme" class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
					<?php esc_html_e( 'Remember me', 'horseno' ); ?>
	                <span class="checkmark"></span>
	            </label>
		    </div>
			<div class="form-group">
				<button type="submit" class="woocommerce-button button woocommerce-form-login__submit vs-btn shadow-none" name="login" value="<?php esc_attr_e( 'Login', 'horseno' ); ?>"><?php esc_html_e( 'Login', 'horseno' ); ?></button>
		        <?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ) ?>" />
				<p class="lost_password fs-xs mt-2 mb-0">
					<a class="btn-inline text-reset" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'horseno' ); ?></a>
				</p>
			</div>

			<div class="clear"></div>

			<?php do_action( 'woocommerce_login_form_end' ); ?>
		</div>
	</div>
</form>