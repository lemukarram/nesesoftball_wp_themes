<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
    /**
    *
    * Hook for Footer Content
    *
    * Hook horseno_footer_content
    *
    * @Hooked horseno_footer_content_cb 10
    *
    */
    if( ! is_404( ) ){
        do_action( 'horseno_footer_content' );
    }
    
    if( !is_404(  ) ) {
        /**
        *
        * Hook for Back to Top Button
        *
        * Hook horseno_back_to_top
        *
        * @Hooked horseno_back_to_top_cb 10
        *
        */
        do_action( 'horseno_back_to_top' );
    }

    wp_footer();
    ?>
</body>
</html>