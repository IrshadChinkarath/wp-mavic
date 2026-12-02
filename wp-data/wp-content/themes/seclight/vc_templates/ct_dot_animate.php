<?php
extract(shortcode_atts(array(
    'el_class' => '',
), $atts));
$uqid = uniqid();

?>
<div class="ct-dot-animated <?php echo esc_attr($el_class); ?>">
	<div class="ct-dot-container">
		<div class="ct-dot-item"><span></span></div>
		<div class="ct-dot-item"><span></span></div>
		<div class="ct-dot-item"><span></span></div>
		<div class="ct-dot-item"><span></span></div>
		<div class="ct-dot-item"><span></span></div>
		<div class="ct-dot-item"><span></span></div>
	</div>
</div>