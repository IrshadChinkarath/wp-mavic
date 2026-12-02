<?php
/**
 * The template for displaying the footer.
 * Contains the closing of the #content div and all content after.
 *
 * @package Seclight
 */
$back_totop_on = seclight_get_opt('back_totop_on', true); 
?>

		</div><!-- #content inner -->
	</div><!-- #content -->
	
	<?php seclight_footer(); ?>
	
	<?php if (isset($back_totop_on) && $back_totop_on) : ?>
        <a href="#" class="ct-scroll-top"><i class="fac fa-arrow-up"></i></a>
    <?php endif; ?>
    
	</div><!-- #page -->
	
	<?php seclight_popup_search(); ?>
	
	<?php seclight_hidden_sidebar(); ?>

	<?php echo seclight_get_opt( 'site_footer_code', '' ); ?>
	
	<?php wp_footer(); ?>
	
	</body>
</html>
