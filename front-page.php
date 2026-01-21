<?php 
get_header(); 

// Get settings
$settings = ie_get_settings();
$hero_image = ie_get_setting('images.hero', '');
$hero_bg_image = ie_get_setting('images.heroBg', '');
$hero_bg_opacity = ie_get_setting('hero.bgOpacity', '75');
$founder_image = ie_get_setting('images.founder', '');
$office_image = ie_get_setting('images.office', '');
?>

<!-- HERO SECTION -->
<section class="hero<?php echo $hero_bg_image ? ' has-bg-image' : ''; ?>"<?php if ($hero_bg_image): ?> style="background-image: url(<?php echo esc_url($hero_bg_image); ?>); --hero-overlay-opacity: <?php echo esc_attr($hero_bg_opacity / 100); ?>;"<?php endif; ?>>
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content">
                <span class="hero-label"><?php echo esc_html(ie_get_setting('hero.label', 'Psicologia Baseada em Evidências')); ?></span>
                <h1><?php echo esc_html(ie_get_setting('hero.title', 'Imergir para Emergir')); ?></h1>
                <p class="hero-subtitle"><?php echo esc_html(ie_get_setting('hero.subtitle', 'Um espaço de estética, ética e propósito.')); ?></p>
                <p><?php echo esc_html(ie_get_setting('hero.description', 'Se você chegou até aqui, é porque quer entender o que é a ie e por onde começar.')); ?></p>
                <a href="#frentes" class="btn btn-primary">
                    <span><?php echo esc_html(ie_get_setting('hero.buttonText', 'Explorar')); ?></span>
                    <iconify-icon icon="solar:arrow-right-linear" class="arrow"></iconify-icon>
                </a>
            </div>
            <div class="hero-image">
                <?php if ($hero_image): ?>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="IE Psicologias">
                <?php else: ?>
                    <span class="hero-image-text">ie</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ECOSSISTEMA INTRO - Fundo Branco -->
<section class="section bg-white" id="ecossistema">
    <div class="container">
        <div class="proposta-inner">
            <h2><?php echo esc_html(ie_get_setting('ecossistema.title', 'Somos um Ecossistema de Psicologia')); ?></h2>
            <p><?php echo wp_kses_post(ie_get_setting('ecossistema.description', 'Atuamos em <strong>4 frentes</strong>: Atendimento + Facilitação + Ensino + Conexão.')); ?></p>
            <p>Ser PsicologiaS é pluralidade com responsabilidade: não temos "teórico de estimação"; nosso centro é o principal ativo da vida e das organizações: <strong>pessoas</strong>. Por isso, nossas decisões são guiadas por evidências, contexto e objetivo.</p>
        </div>
    </div>
</section>

<!-- FRENTES DE ATUAÇÃO - Fundo Light Beige -->
<section class="section bg-light-beige" id="frentes">
    <div class="container">
        <div class="services-header">
            <h2><?php echo esc_html(ie_get_setting('services.title', 'Frentes de Atuação')); ?></h2>
            <p><?php echo esc_html(ie_get_setting('services.subtitle', 'Escolha por onde quer começar')); ?></p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <iconify-icon icon="solar:heart-pulse-bold-duotone" width="48"></iconify-icon>
                </div>
                <span class="service-number">01</span>
                <h3>Clínica</h3>
                <p class="service-tagline">"Aqui eu faço com você."</p>
                <p>Para pacientes que buscam psicoterapia individualizada: compreender padrões, emoções e identidade para qualificar escolhas e sustentar mudanças.</p>
                <a href="#" class="service-link">Saiba mais <iconify-icon icon="solar:arrow-right-linear"></iconify-icon></a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <iconify-icon icon="solar:users-group-rounded-bold-duotone" width="48"></iconify-icon>
                </div>
                <span class="service-number">02</span>
                <h3>Grupos Terapêuticos</h3>
                <p class="service-tagline">"Aqui nós fazemos."</p>
                <p>Para quem busca pertencimento e experiências terapêuticas coletivas para ampliar repertório e fortalecer presença e identidade.</p>
                <a href="#" class="service-link">Ver grupos <iconify-icon icon="solar:arrow-right-linear"></iconify-icon></a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <iconify-icon icon="solar:buildings-3-bold-duotone" width="48"></iconify-icon>
                </div>
                <span class="service-number">03</span>
                <h3>Organizacional</h3>
                <p class="service-tagline">"Aqui eu ensino a fazer."</p>
                <p>Para profissionais e empresas que querem aprender na prática a estruturar saúde mental no trabalho — com base em mais de 20 anos de vivência no mundo corporativo e foco em implementação.</p>
                <a href="#" class="service-link">Para empresas <iconify-icon icon="solar:arrow-right-linear"></iconify-icon></a>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <iconify-icon icon="solar:hand-shake-bold-duotone" width="48"></iconify-icon>
                </div>
                <span class="service-number">04</span>
                <h3>Comunidade</h3>
                <p class="service-tagline">"Aqui você se aproxima no seu tempo."</p>
                <p>Para quem precisa conhecer melhor o nosso manifesto. Oferecemos movimentos que ampliam repertório e trazem preparo clínico, possibilitando que a chegada na clínica seja por uma via de maior compreensão.</p>
                <a href="#" class="service-link">Explorar <iconify-icon icon="solar:arrow-right-linear"></iconify-icon></a>
            </div>
        </div>
    </div>
</section>

<!-- VÍDEO TOUR / CONSULTÓRIO - Fundo Beige -->
<section class="section bg-beige" id="tour">
    <div class="container" style="text-align: center;">
        <h2>Conheça o Consultório</h2>
        <p style="max-width: 600px; margin: 0 auto var(--space-lg);">Conheça nosso setting com ergonomia cognitiva — ambiente, recursos e instrumentos pensados para segurança, foco e continuidade do processo.</p>
        <div class="office-media" style="max-width: 800px; margin: 0 auto; border-radius: var(--radius-md); overflow: hidden; box-shadow: 0 10px 40px rgba(116, 94, 89, 0.1);">
            <?php if ($office_image): ?>
                <img src="<?php echo esc_url($office_image); ?>" alt="Consultório IE Psicologias" style="width: 100%; height: auto; display: block;">
            <?php else: ?>
                <div style="aspect-ratio: 16/9; background: var(--ie-white); display: flex; align-items: center; justify-content: center;">
                    <iconify-icon icon="solar:play-circle-bold-duotone" width="64" style="color: var(--ie-gold);"></iconify-icon>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- NARRATIVA DA MARCA - Fundo Branco -->
<section class="section bg-white" id="narrativa">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php if ($founder_image): ?>
                    <img src="<?php echo esc_url($founder_image); ?>" alt="Fundadora IE Psicologias" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <iconify-icon icon="solar:user-circle-bold-duotone" width="80" style="color: var(--ie-medium);"></iconify-icon>
                <?php endif; ?>
            </div>
            <div class="about-content">
                <span class="section-label">Narrativa da Marca</span>
                <h2>O que significa "ie"?</h2>
                <p><strong>ie</strong> significa "imergir para emergir" — ir ao essencial com profundidade e critério para emergir com direção: mais clareza, identidade e escolhas sustentáveis.</p>
                <p>Atendimentos <strong>online e presencial</strong>.</p>
            </div>
        </div>
    </div>
</section>

<!-- MISSÃO, VISÃO, VALORES - Fundo Light Beige -->
<section class="section bg-light-beige" id="manifesto">
    <div class="container">
        <div style="text-align: center; margin-bottom: var(--space-lg);">
            <h2>Nosso Manifesto</h2>
        </div>
        
        <div class="manifesto-grid">
            <div class="manifesto-item">
                <iconify-icon icon="solar:star-bold-duotone" width="40" style="color: var(--ie-gold); margin-bottom: 16px;"></iconify-icon>
                <h3>Missão</h3>
                <p><?php echo esc_html(ie_get_setting('manifesto.missao', 'Promover o movimento de Imergir para Emergir: acolher o indizível e transformá-lo em clareza, pertencimento e ação — na vida e no trabalho.')); ?></p>
            </div>
            
            <div class="manifesto-item">
                <iconify-icon icon="solar:eye-bold-duotone" width="40" style="color: var(--ie-gold); margin-bottom: 16px;"></iconify-icon>
                <h3>Visão</h3>
                <p><?php echo esc_html(ie_get_setting('manifesto.visao', 'Ser referência em um ecossistema de psicologia para adultos e organizações.')); ?></p>
            </div>
            
            <div class="manifesto-item">
                <iconify-icon icon="solar:heart-bold-duotone" width="40" style="color: var(--ie-gold); margin-bottom: 16px;"></iconify-icon>
                <h3>Valores</h3>
                <p><?php echo esc_html(ie_get_setting('manifesto.valores', 'Autenticidade • Ética e responsabilidade • Evidências e método • Pertencimento com profundidade e direção.')); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION - Fundo Primary -->
<section class="cta-section" id="contato">
    <div class="container">
        <h2><?php echo esc_html(ie_get_setting('cta.title', 'Escolha por onde quer começar')); ?></h2>
        <p><?php echo esc_html(ie_get_setting('cta.subtitle', 'Atendimentos online e presencial disponíveis.')); ?></p>
        <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap; margin-top: var(--space-lg);">
            <a href="#" class="btn" style="background: var(--ie-background); color: var(--ie-primary);">
                <iconify-icon icon="solar:heart-pulse-linear"></iconify-icon> Clínica
            </a>
            <a href="#" class="btn" style="background: var(--ie-background); color: var(--ie-primary);">
                <iconify-icon icon="solar:buildings-3-linear"></iconify-icon> Organizacional
            </a>
            <a href="#" class="btn" style="background: var(--ie-background); color: var(--ie-primary);">
                <iconify-icon icon="solar:users-group-rounded-linear"></iconify-icon> Grupos
            </a>
            <a href="#" class="btn" style="background: var(--ie-background); color: var(--ie-primary);">
                <iconify-icon icon="solar:hand-shake-linear"></iconify-icon> Comunidade
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
