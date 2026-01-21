<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="IE Psicologias - Imergir para Emergir. Psicologia baseada em evidências.">
    <?php 
    $favicon = ie_get_setting('images.favicon', '');
    if ($favicon): 
    ?>
    <link rel="icon" href="<?php echo esc_url($favicon); ?>" type="image/x-icon">
    <?php endif; ?>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php 
$logo = ie_get_setting('images.logo', '');
$menu_items = ie_get_setting('menu', [
    ['label' => 'Proposta', 'url' => '#proposta'],
    ['label' => 'Serviços', 'url' => '#frentes'],
    ['label' => 'Método', 'url' => '#metodo'],
    ['label' => 'Sobre', 'url' => '#sobre'],
    ['label' => 'Contato', 'url' => '#contato']
]);
?>

<header class="site-header" id="site-header">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
        <?php if ($logo): ?>
            <img src="<?php echo esc_url($logo); ?>" alt="IE Psicologias" style="height: 40px; width: auto;">
        <?php else: ?>
            <span>ie</span>psicologias
        <?php endif; ?>
    </a>
    <nav class="nav-links">
        <?php foreach ($menu_items as $item): ?>
            <a href="<?php echo esc_attr($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
        <?php endforeach; ?>
    </nav>
</header>
