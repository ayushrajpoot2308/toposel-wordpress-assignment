<?php
/*
Template Name: Mobile Home
*/
get_header();
?>
<div class="announcement">
<?php the_field('announcement_text'); ?>
</div>

<section class="hero">
<?php $hero = get_field('hero_image'); ?>
<img src="<?php echo $hero['url']; ?>" width="100%">

<h2><?php the_field('hero_heading'); ?></h2>
<p><?php the_field('hero_subheading'); ?></p>

<a href="<?php the_field('hero_button_link'); ?>">
<?php the_field('hero_button_text'); ?>
</a>
</section>

<section class="brands">
<?php if(get_field('brand_logo_1')): ?>
<img src="<?php echo get_field('brand_logo_1')['url']; ?>">
<?php endif; ?>

<?php if(get_field('brand_logo_2')): ?>
<img src="<?php echo get_field('brand_logo_2')['url']; ?>">
<?php endif; ?>

<?php if(get_field('brand_logo_3')): ?>
<img src="<?php echo get_field('brand_logo_3')['url']; ?>">
<?php endif; ?>
</section>

<h2 style="text-align:center">New Arrivals</h2>
<section class="new-arrivals">

<?php
$cat = get_field('new_arrivals_category');

$args = [
'post_type'=>'product',
'posts_per_page'=>2,
'tax_query'=>[
[
'taxonomy'=>'product_cat',
'field'=>'term_id',
'terms'=>$cat
]
]
];

$q = new WP_Query($args);

while($q->have_posts()):
$q->the_post();
global $product;
?>

<div>
<?php echo woocommerce_get_product_thumbnail(); ?>
<h4><?php the_title(); ?></h4>
<p><?php echo $product->get_price_html(); ?></p>
</div>

<?php endwhile; wp_reset_postdata(); ?>

</section>

<?php get_footer(); ?>