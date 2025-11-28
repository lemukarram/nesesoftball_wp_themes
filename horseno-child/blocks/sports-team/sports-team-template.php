<?php
/**
 * Template for the Sports Teams block.
 * Expects $attributes with:
 * - teams: array of { teamImage, teamName, teamDescription }
 * - columns: number (Bootstrap columns per row, default 3)
 * - cardMaxWidth: string (e.g., "400px") for optional max width per card
 */

$teams         = isset( $attributes['teams'] ) && is_array( $attributes['teams'] ) ? $attributes['teams'] : array();
$columns       = isset( $attributes['columns'] ) && is_numeric( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;
$card_max_w    = isset( $attributes['cardMaxWidth'] ) ? trim( $attributes['cardMaxWidth'] ) : '';

$columns       = max( 1, min( 4, $columns ) ); // clamp 1–4 to keep layout tidy
$col_class     = 12 / $columns;                // 1 => 12, 2 => 6, 3 => 4, 4 => 3
$col_class     = in_array( $col_class, array( 12, 6, 4, 3 ), true ) ? $col_class : 4;

if ( empty( $teams ) ) {
    return;
}
?>

<div class="row g-3">
    <?php foreach ( $teams as $team ) :
        $teamImage       = isset( $team['teamImage'] ) ? $team['teamImage'] : '';
        $teamName        = isset( $team['teamName'] ) ? $team['teamName'] : '';
        $teamDescription = isset( $team['teamDescription'] ) ? $team['teamDescription'] : '';

        $card_style = '';
        if ( $card_max_w !== '' ) {
            $card_style = 'max-width:' . esc_attr( $card_max_w ) . ';margin-left:auto;margin-right:auto;';
        }
    ?>
        <div class="col-12 col-md-<?php echo esc_attr( $col_class ); ?>">
            <div class="card h-100 text-center shadow-sm" style="<?php echo esc_attr( $card_style ); ?>">
                <?php if ( $teamImage ) : ?>
                    <img
                        src="<?php echo esc_url( $teamImage ); ?>"
                        class="card-img-top img-fluid"
                        alt="<?php echo esc_attr( $teamName ); ?>"
                        loading="lazy"
                    >
                <?php endif; ?>

                <div class="card-body">
                    <?php if ( $teamName ) : ?>
                        <h5 class="card-title mb-2"><?php echo esc_html( $teamName ); ?></h5>
                    <?php endif; ?>

                    <?php if ( $teamDescription ) : ?>
                        <p class="card-text text-muted mb-0"><?php echo esc_html( $teamDescription ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>