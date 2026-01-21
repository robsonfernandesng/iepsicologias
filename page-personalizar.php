<?php
/**
 * Template Name: Personalizar Template
 * Description: Página de personalização do template fora do painel WordPress
 */

// Get settings
$settings_file = get_template_directory() . '/settings.json';
$settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [];

// Check authentication
session_start();
$is_authenticated = isset($_SESSION['ie_customizer_auth']) && $_SESSION['ie_customizer_auth'] === true;
$show_login = !$is_authenticated;
$error_message = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['access_password'])) {
    $correct_password = isset($settings['accessPassword']) ? $settings['accessPassword'] : 'ie2024';
    if ($_POST['access_password'] === $correct_password) {
        $_SESSION['ie_customizer_auth'] = true;
        $is_authenticated = true;
        $show_login = false;
    } else {
        $error_message = 'Senha incorreta. Tente novamente.';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    unset($_SESSION['ie_customizer_auth']);
    wp_redirect(home_url('/personalizar'));
    exit;
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['upload_image']) && $is_authenticated) {
    $upload_dir = wp_upload_dir();
    $custom_dir = $upload_dir['basedir'] . '/ie-customizer/';
    
    if (!file_exists($custom_dir)) {
        mkdir($custom_dir, 0755, true);
    }
    
    $file = $_FILES['upload_image'];
    $field = $_POST['image_field'];
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed) && $file['error'] === 0) {
        $filename = $field . '_' . time() . '.' . $ext;
        $filepath = $custom_dir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            $file_url = $upload_dir['baseurl'] . '/ie-customizer/' . $filename;
            echo json_encode(['success' => true, 'url' => $file_url]);
            exit;
        }
    }
    echo json_encode(['success' => false]);
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personalizar Template - ie psicologias</title>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;1,400&family=Nunito+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <style>
        :root {
            --primary: #5A4A46;
            --primary-light: #745E59;
            --gold: #B79677;
            --gold-light: #D4BFA8;
            --background: #F8F6F4;
            --white: #FFFFFF;
            --text: #39312D;
            --text-light: #887E7A;
            --border: #E8E4DF;
            --sidebar-width: 380px;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        iconify-icon { vertical-align: middle; }
        
        body {
            font-family: 'Nunito Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            overflow: hidden; /* Prevent body scroll */
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #dcdcdc; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #c0c0c0; }
        
        /* Login Screen */
        .login-screen {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--background);
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 10000; /* Ensure on top */
        }
        
        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 60px 50px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(90, 74, 70, 0.08);
            text-align: center;
            max-width: 420px;
            width: 100%;
            border: 1px solid white;
            position: relative;
        }
        
        .login-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--gold));
        }

        .login-box p {
            font-family: 'Nunito Sans', sans-serif;
            color: var(--text-light);
            margin-bottom: 32px;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .login-box input[type="password"] {
            width: 100%;
            padding: 16px 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 24px;
            background: #fafafa;
            transition: all 0.3s ease;
            color: var(--text);
            font-family: 'Nunito Sans', sans-serif;
        }
        
        .login-box input[type="password"]:focus {
            outline: none;
            border-color: var(--gold);
            background: white;
            box-shadow: 0 4px 12px rgba(183, 150, 119, 0.15);
        }
        
        .login-box button {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-family: 'Nunito Sans', sans-serif;
        }
        
        .login-box button:hover { 
            background: var(--gold);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(183, 150, 119, 0.25);
        }
        
        .error-msg {
            color: #d32f2f;
            background: #ffebee;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .login-box h1 {
            font-family: 'EB Garamond', serif;
            font-style: italic;
            font-size: 2.2rem;
            margin-bottom: 12px;
            color: var(--primary);
        }
        
        .login-logo {
            max-width: 180px;
            height: auto;
            margin-bottom: 24px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Customizer Layout */
        .customizer-layout {
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            height: 100vh;
        }
        
        /* Sidebar */
        .customizer-sidebar {
            background: var(--white);
            border-right: 1px solid var(--border);
            overflow-y: auto;
            position: relative;
            display: flex;
            flex-direction: column;
            z-index: 10;
            box-shadow: 5px 0 30px rgba(0,0,0,0.02);
        }
        
        .sidebar-header {
            padding: 24px 30px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        
        .sidebar-header h2 {
            font-family: 'EB Garamond', serif;
            font-style: italic;
            font-size: 1.5rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-header .logout-btn {
            font-size: 0.75rem;
            color: var(--text-light);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 20px;
            background: #f5f5f5;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .sidebar-header .logout-btn:hover { background: #eee; color: var(--primary); }
        
        /* Section Groups */
        .section-group {
            margin-bottom: 0;
        }
        
        .section-group-header {
            padding: 16px 30px 8px;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: var(--gold);
            font-weight: 700;
            margin-top: 10px;
        }
        
        /* Accordion */
        .accordion-section { 
            border-bottom: 1px solid transparent; 
            transition: background 0.2s;
        }
        
        .accordion-header {
            padding: 14px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        
        .accordion-header:hover { 
            background: #F9F8F6; 
            color: var(--primary);
        }
        
        .accordion-section.open .accordion-header {
            background: #F9F8F6;
            border-left-color: var(--gold);
        }
        
        .accordion-header h3 {
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text);
        }
        
        .accordion-header h3 iconify-icon { 
            color: #d0c5be; 
            transition: color 0.3s;
        }
        
        .accordion-section.open .accordion-header h3 iconify-icon,
        .accordion-header:hover h3 iconify-icon {
            color: var(--gold);
        }
        
        .accordion-content {
            padding: 5px 30px 25px;
            display: none;
            background: #F9F8F6;
        }
        
        .accordion-section.open .accordion-content { display: block; }
        
        /* Form Controls */
        .form-group { margin-bottom: 20px; }
        
        .form-group:last-child { margin-bottom: 0; }
        
        .form-group label {
            display: block;
            font-size: 0.75rem;
            color: var(--text-light);
            margin-bottom: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .form-group input[type="text"],
        .form-group input[type="url"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--text);
            background: white;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.01);
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(183, 150, 119, 0.1);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
            line-height: 1.5;
        }
        
        .help-text {
            font-size: 0.7rem;
            color: #aaa;
            margin-top: 6px;
            font-style: italic;
        }
        
        /* Image Upload */
        .image-upload-box {
            border: 2px dashed #dedede;
            border-radius: 10px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            background: white;
        }
        
        .image-upload-box:hover {
            border-color: var(--gold);
            background: #fbf9f7;
        }
        
        .image-upload-box.has-image {
            padding: 0;
            border-style: solid;
            border-width: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        .image-upload-box img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            display: block;
        }
        

        
        .image-upload-box .upload-text {
            color: #999;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .image-upload-box .upload-text iconify-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            color: #ddd;
            display: block;
            margin: 0 auto 8px;
        }
        
        .remove-image {
            position: absolute;
            top: 8px; right: 8px;
            background: rgba(255,255,255,0.9);
            color: #e74c3c;
            border: none;
            width: 28px; height: 28px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.2s;
        }
        
        .remove-image:hover { transform: scale(1.1); }
        
        /* Menu Items */
        .menu-item {
            background: white;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 14px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        
        .menu-item-row {
            display: grid;
            grid-template-columns: 1fr 1fr 34px;
            gap: 10px;
            align-items: end;
        }
        
        .btn-add-menu {
            background: white;
            color: var(--gold);
            border: 1px dashed var(--gold);
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            width: 100%;
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            font-weight: 500;
        }
        
        .btn-add-menu:hover { background: #faf8f5; }
        
        .btn-remove-menu {
            background: #fde8e8;
            color: #c0392b;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        
        .btn-remove-menu:hover { background: #fccfcf; }
        
        /* Save Section */
        .save-section {
            padding: 20px 30px;
            background: white;
            position: sticky;
            bottom: 0;
            border-top: 1px solid var(--border);
            box-shadow: 0 -10px 30px rgba(0,0,0,0.03);
            margin-top: auto;
        }
        
        .save-btn {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(116, 94, 89, 0.3);
        }
        
        .save-btn:hover { 
            background: var(--primary-light); 
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(116, 94, 89, 0.4);
        }
        
        .save-btn.saved { background: #27ae60; box-shadow: 0 8px 20px rgba(39, 174, 96, 0.3); }
        
        /* Preview Area */
        .preview-area {
            background: #EAE8E4;
            padding: 20px;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .preview-frame {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .preview-frame iframe {
            width: 100%;
            flex: 1;
            height: auto; /* Allow sizing by flex container */
            border: none;
        }
        
        .preview-toolbar {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .preview-toolbar span { 
            font-size: 0.8rem;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        .preview-toolbar span iconify-icon { color: var(--gold); }
        
        .refresh-btn {
            background: var(--background);
            border: 1px solid #e0e0e0;
            color: var(--text);
            padding: 8px 16px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            font-family: inherit;
        }
        
        .refresh-btn:hover { background: #eee; }
        .page-menu-item {
            cursor: pointer;
            transition: all 0.2s;
        }
        .page-menu-item.active {
            background: #fff5eb;
            border-left: 3px solid var(--gold);
        }
        .page-menu-item.active .accordion-header h3 {
            color: var(--primary);
            font-weight: 700;
        }
        .page-context-settings {
            background: #fafafa;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        
        /* Dashboard Grid */
        .dashboard-view { padding: 24px; }
        .dashboard-grid { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 14px; 
        }
        .dash-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 28px 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .dash-card:hover {
            border-color: var(--gold);
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(183, 150, 119, 0.12);
        }
        .dash-card iconify-icon {
            font-size: 2.2rem;
            color: var(--gold);
            transition: transform 0.3s;
        }
        .dash-card:hover iconify-icon { transform: scale(1.1); }
        .dash-card span {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* Section Views */
        .section-view { display: none; }
        .view-header {
            padding: 14px 20px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
            position: sticky;
            top: 73px;
            z-index: 15;
        }
        .back-btn {
            border: none;
            background: #f8f6f4;
            cursor: pointer;
            font-size: 1.2rem;
            color: var(--gold);
            display: flex; align-items: center; justify-content: center;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s;
            width: 36px; height: 36px;
        }
        .back-btn:hover { background: #fff5eb; color: var(--primary); }
        .view-title {
            font-family: 'EB Garamond', serif;
            font-size: 1.15rem;
            font-style: italic;
            color: var(--primary);
        }
        .section-view .section-group-header { display: none; }
    </style>
</head>
<body>

<?php if ($show_login): ?>
<!-- LOGIN SCREEN -->
<div class="login-screen">
    <div class="login-box">
        <?php if (!empty($settings['images']['logo'])): ?>
            <img src="<?php echo esc_url($settings['images']['logo']); ?>" alt="ie psicologias" class="login-logo">
        <?php else: ?>
            <h1>ie psicologias</h1>
        <?php endif; ?>
        <p>Digite a senha para acessar o personalizador</p>
        
        <?php if ($error_message): ?>
            <div class="error-msg"><?php echo esc_html($error_message); ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="password" name="access_password" placeholder="Senha de acesso" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</div>

<?php else: ?>
<!-- CUSTOMIZER -->
<div class="customizer-layout">
    <aside class="customizer-sidebar">
        <div class="sidebar-header">
            <h2><iconify-icon icon="solar:settings-bold-duotone" width="24"></iconify-icon> Personalizar</h2>
            <a href="?logout=1" class="logout-btn"><iconify-icon icon="solar:logout-2-linear"></iconify-icon> Sair</a>
        </div>
        
        <!-- DASHBOARD VIEW -->
        <div id="view-dashboard" class="dashboard-view">
            <div class="dashboard-grid">
                <div class="dash-card" onclick="switchView('identity')">
                    <iconify-icon icon="solar:palette-bold-duotone"></iconify-icon>
                    <span>Identidade</span>
                </div>
                <div class="dash-card" onclick="switchView('pages')">
                    <iconify-icon icon="solar:documents-bold-duotone"></iconify-icon>
                    <span>Páginas</span>
                </div>
                <div class="dash-card" onclick="switchView('navigation')">
                    <iconify-icon icon="solar:hamburger-menu-bold-duotone"></iconify-icon>
                    <span>Menu</span>
                </div>
                <div class="dash-card" onclick="switchView('social')">
                    <iconify-icon icon="solar:chat-round-dots-bold-duotone"></iconify-icon>
                    <span>Contato</span>
                </div>
                <div class="dash-card" onclick="switchView('config')">
                    <iconify-icon icon="solar:settings-bold-duotone"></iconify-icon>
                    <span>Configurações</span>
                </div>
            </div>
        </div>

        <!-- VIEW: IDENTIDADE -->
        <div id="view-identity" class="section-view">
            <div class="view-header">
                <button class="back-btn" onclick="switchView('dashboard')"><iconify-icon icon="solar:arrow-left-linear"></iconify-icon></button>
                <div class="view-title">Identidade da Marca</div>
            </div>
        <!-- ==================== IDENTIDADE DA MARCA ==================== -->
        <div class="section-group">
            <div class="section-group-header">Identidade da Marca</div>
            
            <!-- LOGO -->
            <div class="accordion-section open">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:gallery-bold-duotone" width="18"></iconify-icon> Logo & Favicon</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="image-row">
                        <div class="form-group">
                            <label>Logo Principal</label>
                            <div class="image-upload-box <?php echo !empty($settings['images']['logo']) ? 'has-image' : ''; ?>" data-field="logo">
                                <?php if (!empty($settings['images']['logo'])): ?>
                                    <img src="<?php echo esc_url($settings['images']['logo']); ?>" alt="Logo">
                                    <button type="button" class="remove-image" onclick="removeImage('logo')">×</button>
                                <?php else: ?>
                                    <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Enviar logo</div>
                                <?php endif; ?>
                                <input type="file" accept="image/*" onchange="uploadImage(this, 'logo')">
                            </div>
                            <input type="hidden" id="image-logo" value="<?php echo esc_attr($settings['images']['logo'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Favicon</label>
                            <div class="image-upload-box <?php echo !empty($settings['images']['favicon']) ? 'has-image' : ''; ?>" data-field="favicon">
                                <?php if (!empty($settings['images']['favicon'])): ?>
                                    <img src="<?php echo esc_url($settings['images']['favicon']); ?>" alt="Favicon">
                                    <button type="button" class="remove-image" onclick="removeImage('favicon')">×</button>
                                <?php else: ?>
                                    <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Enviar</div>
                                <?php endif; ?>
                                <input type="file" accept="image/*" onchange="uploadImage(this, 'favicon')">
                            </div>
                            <input type="hidden" id="image-favicon" value="<?php echo esc_attr($settings['images']['favicon'] ?? ''); ?>">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CORES -->
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:palette-bold-duotone" width="18"></iconify-icon> Paleta de Cores</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="color-grid">
                        <div class="color-item">
                            <label>Primária</label>
                            <input type="color" id="color-primary" value="<?php echo esc_attr($settings['colors']['primary'] ?? '#745E59'); ?>">
                        </div>
                        <div class="color-item">
                            <label>Dourada</label>
                            <input type="color" id="color-gold" value="<?php echo esc_attr($settings['colors']['gold'] ?? '#B79677'); ?>">
                        </div>
                        <div class="color-item">
                            <label>Beige</label>
                            <input type="color" id="color-beige" value="<?php echo esc_attr($settings['colors']['beige'] ?? '#C2B19D'); ?>">
                        </div>
                        <div class="color-item">
                            <label>Light Beige</label>
                            <input type="color" id="color-light-beige" value="<?php echo esc_attr($settings['colors']['lightBeige'] ?? '#D3C3B2'); ?>">
                        </div>
                        <div class="color-item">
                            <label>Fundo</label>
                            <input type="color" id="color-background" value="<?php echo esc_attr($settings['colors']['background'] ?? '#F6F3EE'); ?>">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- TIPOGRAFIA -->
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:text-bold-duotone" width="18"></iconify-icon> Tipografia</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <label>Fonte dos Títulos</label>
                        <select id="font-heading">
                            <option value="EB Garamond" <?php selected($settings['typography']['headingFont'] ?? '', 'EB Garamond'); ?>>EB Garamond (Elegante)</option>
                            <option value="Playfair Display" <?php selected($settings['typography']['headingFont'] ?? '', 'Playfair Display'); ?>>Playfair Display (Clássica)</option>
                            <option value="Cormorant Garamond" <?php selected($settings['typography']['headingFont'] ?? '', 'Cormorant Garamond'); ?>>Cormorant Garamond (Refinada)</option>
                            <option value="Lora" <?php selected($settings['typography']['headingFont'] ?? '', 'Lora'); ?>>Lora (Moderna)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Fonte do Corpo</label>
                        <select id="font-body">
                            <option value="Nunito Sans" <?php selected($settings['typography']['bodyFont'] ?? '', 'Nunito Sans'); ?>>Nunito Sans (Amigável)</option>
                            <option value="Inter" <?php selected($settings['typography']['bodyFont'] ?? '', 'Inter'); ?>>Inter (Moderna)</option>
                            <option value="Outfit" <?php selected($settings['typography']['bodyFont'] ?? '', 'Outfit'); ?>>Outfit (Geométrica)</option>
                            <option value="Montserrat" <?php selected($settings['typography']['bodyFont'] ?? '', 'Montserrat'); ?>>Montserrat (Clássica)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- End view-identity -->
        
        <!-- VIEW: PÁGINAS -->
        <div id="view-pages" class="section-view">
            <div class="view-header">
                <button class="back-btn" onclick="switchView('dashboard')"><iconify-icon icon="solar:arrow-left-linear"></iconify-icon></button>
                <div class="view-title">Páginas do Site</div>
            </div>
        <!-- ==================== PÁGINAS ==================== -->
        <div class="section-group">
            <div class="section-group-header">Páginas</div>
            
            <div class="accordion-section page-menu-item" id="menu-item-home" onclick="togglePageSettings('home')">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:home-2-bold-duotone" width="18"></iconify-icon> Início</h3>
                    <span class="arrow"><iconify-icon icon="solar:settings-bold-duotone" width="16"></iconify-icon></span>
                </div>
            </div>
            <!-- Future pages can be added here -->
        </div>

        <!-- ==================== HOME PAGE SETTINGS ==================== -->
        <div id="page-settings-home" class="page-context-settings" style="display:none;">
            <!-- ==================== SEÇÃO HERO ==================== -->
        <div class="section-group">
            <div class="section-group-header">Seção Hero (Início)</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:home-2-bold-duotone" width="18"></iconify-icon> Conteúdo do Hero</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <label>Etiqueta Superior</label>
                        <input type="text" id="hero-label" value="<?php echo esc_attr($settings['hero']['label'] ?? 'Psicologia Baseada em Evidências'); ?>">
                        <div class="help-text">Texto pequeno acima do título</div>
                    </div>
                    <div class="form-group">
                        <label>Título Principal</label>
                        <input type="text" id="hero-title" value="<?php echo esc_attr($settings['hero']['title'] ?? 'Imergir para Emergir'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Subtítulo</label>
                        <input type="text" id="hero-subtitle" value="<?php echo esc_attr($settings['hero']['subtitle'] ?? 'Um espaço de estética, ética e propósito.'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Descrição</label>
                        <textarea id="hero-description"><?php echo esc_textarea($settings['hero']['description'] ?? 'Se você chegou até aqui, é porque quer entender o que é a ie e por onde começar.'); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Texto do Botão</label>
                        <input type="text" id="hero-button" value="<?php echo esc_attr($settings['hero']['buttonText'] ?? 'Explorar'); ?>">
                    </div>
                </div>
            </div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:gallery-minimalistic-bold-duotone" width="18"></iconify-icon> Imagem do Hero</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <div class="image-upload-box <?php echo !empty($settings['images']['hero']) ? 'has-image' : ''; ?>" data-field="hero">
                            <?php if (!empty($settings['images']['hero'])): ?>
                                <img src="<?php echo esc_url($settings['images']['hero']); ?>" alt="Hero">
                                <button type="button" class="remove-image" onclick="removeImage('hero')">×</button>
                            <?php else: ?>
                                <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Enviar imagem do Hero</div>
                            <?php endif; ?>
                            <input type="file" accept="image/*" onchange="uploadImage(this, 'hero')">
                        </div>
                        <input type="hidden" id="image-hero" value="<?php echo esc_attr($settings['images']['hero'] ?? ''); ?>">
                        <div class="help-text">Recomendado: 800x1000px ou proporção 4:5</div>
                    </div>
                </div>
            </div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:panorama-bold-duotone" width="18"></iconify-icon> Imagem de Fundo</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <div class="image-upload-box <?php echo !empty($settings['images']['heroBg']) ? 'has-image' : ''; ?>" data-field="heroBg">
                            <?php if (!empty($settings['images']['heroBg'])): ?>
                                <img src="<?php echo esc_url($settings['images']['heroBg']); ?>">
                                <button type="button" class="remove-image" onclick="removeImage('heroBg')">×</button>
                            <?php else: ?>
                                <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Imagem de fundo</div>
                            <?php endif; ?>
                            <input type="file" accept="image/*" onchange="uploadImage(this, 'heroBg')">
                        </div>
                        <input type="hidden" id="image-heroBg" value="<?php echo esc_attr($settings['images']['heroBg'] ?? ''); ?>">
                        <div class="help-text">Imagem que preenche o fundo. Recomendado: 1920x1080</div>
                    </div>
                    <div class="form-group" style="margin-top: 16px;">
                        <label>Opacidade do Overlay <span id="opacity-value"><?php echo esc_attr($settings['hero']['bgOpacity'] ?? '75'); ?>%</span></label>
                        <input type="range" id="hero-bg-opacity" min="0" max="100" value="<?php echo esc_attr($settings['hero']['bgOpacity'] ?? '75'); ?>" oninput="document.getElementById('opacity-value').textContent = this.value + '%'" style="width: 100%; cursor: pointer;">
                        <div class="help-text">0% = sem overlay (imagem clara) | 100% = overlay total</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==================== SEÇÃO SOBRE ==================== -->
        <div class="section-group">
            <div class="section-group-header">Seção Sobre / Narrativa</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:user-circle-bold-duotone" width="18"></iconify-icon> Foto da Fundadora</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <div class="image-upload-box <?php echo !empty($settings['images']['founder']) ? 'has-image' : ''; ?>" data-field="founder">
                            <?php if (!empty($settings['images']['founder'])): ?>
                                <img src="<?php echo esc_url($settings['images']['founder']); ?>" alt="Fundadora">
                                <button type="button" class="remove-image" onclick="removeImage('founder')">×</button>
                            <?php else: ?>
                                <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Foto da fundadora</div>
                            <?php endif; ?>
                            <input type="file" accept="image/*" onchange="uploadImage(this, 'founder')">
                        </div>
                        <input type="hidden" id="image-founder" value="<?php echo esc_attr($settings['images']['founder'] ?? ''); ?>">
                        <div class="help-text">Aparece na seção "O que significa ie?"</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ==================== SEÇÃO CONSULTÓRIO ==================== -->
        <div class="section-group">
            <div class="section-group-header">Seção Consultório</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:buildings-3-bold-duotone" width="18"></iconify-icon> Foto do Consultório</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <div class="image-upload-box <?php echo !empty($settings['images']['office']) ? 'has-image' : ''; ?>" data-field="office">
                            <?php if (!empty($settings['images']['office'])): ?>
                                <img src="<?php echo esc_url($settings['images']['office']); ?>" alt="Consultório">
                                <button type="button" class="remove-image" onclick="removeImage('office')">×</button>
                            <?php else: ?>
                                <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Foto do consultório</div>
                            <?php endif; ?>
                            <input type="file" accept="image/*" onchange="uploadImage(this, 'office')">
                        </div>
                        <input type="hidden" id="image-office" value="<?php echo esc_attr($settings['images']['office'] ?? ''); ?>">
                        <div class="help-text">Aparece na seção "Conheça o Consultório"</div>
                    </div>
                </div>
            </div>
        </div>
        
        </div>
        </div><!-- End view-pages -->
        
        <!-- VIEW: NAVEGAÇÃO -->
        <div id="view-navigation" class="section-view">
            <div class="view-header">
                <button class="back-btn" onclick="switchView('dashboard')"><iconify-icon icon="solar:arrow-left-linear"></iconify-icon></button>
                <div class="view-title">Menu de Navegação</div>
            </div>
        <!-- ==================== NAVEGAÇÃO ==================== -->
        <div class="section-group">
            <div class="section-group-header">Navegação</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:hamburger-menu-bold-duotone" width="18"></iconify-icon> Menu Principal</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div id="menu-items">
                        <?php 
                        $menu_items = $settings['menu'] ?? [
                            ['label' => 'Proposta', 'url' => '#proposta'],
                            ['label' => 'Serviços', 'url' => '#frentes'],
                            ['label' => 'Método', 'url' => '#metodo'],
                            ['label' => 'Sobre', 'url' => '#sobre'],
                            ['label' => 'Contato', 'url' => '#contato']
                        ];
                        foreach ($menu_items as $index => $item): 
                        ?>
                        <div class="menu-item">
                            <div class="menu-item-row">
                                <div>
                                    <label>Texto</label>
                                    <input type="text" class="menu-label" value="<?php echo esc_attr($item['label']); ?>">
                                </div>
                                <div>
                                    <label>Link</label>
                                    <input type="text" class="menu-url" value="<?php echo esc_attr($item['url']); ?>">
                                </div>
                                <button type="button" class="btn-remove-menu" onclick="removeMenuItem(this)">×</button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-add-menu" onclick="addMenuItem()">
                        <iconify-icon icon="solar:add-circle-linear"></iconify-icon> Adicionar Item
                    </button>
                </div>
            </div>
        </div>
        </div><!-- End view-navigation -->
        
        <!-- VIEW: CONTATO -->
        <div id="view-social" class="section-view">
            <div class="view-header">
                <button class="back-btn" onclick="switchView('dashboard')"><iconify-icon icon="solar:arrow-left-linear"></iconify-icon></button>
                <div class="view-title">Contato e Redes</div>
            </div>
        <!-- ==================== REDES SOCIAIS ==================== -->
        <div class="section-group">
            <div class="section-group-header">Contato & Redes</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:share-bold-duotone" width="18"></iconify-icon> Redes Sociais</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <label><iconify-icon icon="mdi:instagram" width="14"></iconify-icon> Instagram</label>
                        <input type="url" id="social-instagram" value="<?php echo esc_attr($settings['social']['instagram'] ?? ''); ?>" placeholder="https://instagram.com/...">
                    </div>
                    <div class="form-group">
                        <label><iconify-icon icon="mdi:linkedin" width="14"></iconify-icon> LinkedIn</label>
                        <input type="url" id="social-linkedin" value="<?php echo esc_attr($settings['social']['linkedin'] ?? ''); ?>" placeholder="https://linkedin.com/...">
                    </div>
                    <div class="form-group">
                        <label><iconify-icon icon="mdi:whatsapp" width="14"></iconify-icon> WhatsApp</label>
                        <input type="text" id="social-whatsapp" value="<?php echo esc_attr($settings['social']['whatsapp'] ?? ''); ?>" placeholder="+55 11 99999-9999">
                    </div>
                    <div class="form-group">
                        <label><iconify-icon icon="solar:letter-bold-duotone" width="14"></iconify-icon> Email</label>
                        <input type="text" id="social-email" value="<?php echo esc_attr($settings['social']['email'] ?? ''); ?>" placeholder="contato@exemplo.com">
                    </div>
                </div>
            </div>
        </div>
        </div><!-- End view-social -->
        
        <!-- VIEW: CONFIGURAÇÕES -->
        <div id="view-config" class="section-view">
            <div class="view-header">
                <button class="back-btn" onclick="switchView('dashboard')"><iconify-icon icon="solar:arrow-left-linear"></iconify-icon></button>
                <div class="view-title">Configurações</div>
            </div>
        <!-- ==================== CONFIGURAÇÕES ==================== -->
        <div class="section-group">
            <div class="section-group-header">Configurações</div>
            
            <div class="accordion-section">
                <div class="accordion-header">
                    <h3><iconify-icon icon="solar:lock-bold-duotone" width="18"></iconify-icon> Segurança</h3>
                    <span class="arrow">▼</span>
                </div>
                <div class="accordion-content">
                    <div class="form-group">
                        <label>Senha de Acesso ao Personalizador</label>
                        <input type="text" id="access-password" value="<?php echo esc_attr($settings['accessPassword'] ?? 'ie2024'); ?>">
                        <div class="help-text">Senha para acessar esta página</div>
                    </div>
                </div>
            </div>
        </div>
        </div><!-- End view-config -->
        
        <div class="save-section">
            <button class="save-btn" id="save-btn">
                <iconify-icon icon="solar:diskette-bold-duotone" width="20"></iconify-icon> Salvar Alterações
            </button>
        </div>
    </aside>
    
    <main class="preview-area">
        <div class="preview-frame">
            <div class="preview-toolbar">
                <span><iconify-icon icon="solar:monitor-smartphone-bold-duotone" width="18"></iconify-icon> Preview do Site</span>
                <button class="refresh-btn" onclick="refreshPreview()">
                    <iconify-icon icon="solar:refresh-linear" width="16"></iconify-icon> Atualizar
                </button>
            </div>
            <iframe id="preview-iframe" src="<?php echo home_url('/'); ?>"></iframe>
        </div>
    </main>
</div>

<script>
// Accordion functionality
document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
        header.parentElement.classList.toggle('open');
    });
});

// Upload image
async function uploadImage(input, field) {
    if (!input.files || !input.files[0]) return;
    
    const formData = new FormData();
    formData.append('upload_image', input.files[0]);
    formData.append('image_field', field);
    
    try {
        const response = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });
        const result = await response.json();
        
        if (result.success) {
            document.getElementById('image-' + field).value = result.url;
            const box = input.closest('.image-upload-box');
            box.classList.add('has-image');
            box.innerHTML = `
                <img src="${result.url}" alt="${field}">
                <button type="button" class="remove-image" onclick="removeImage('${field}')">×</button>
                <input type="file" accept="image/*" onchange="uploadImage(this, '${field}')">
            `;
        }
    } catch (error) {
        console.error('Upload failed:', error);
    }
}

// Page Settings Toggle
// View Switching for Dashboard Navigation
function switchView(viewId) {
    // Hide dashboard
    const dashboard = document.querySelector('.dashboard-view');
    if (dashboard) dashboard.style.display = 'none';
    
    // Hide all section views
    document.querySelectorAll('.section-view').forEach(el => {
        el.style.display = 'none';
    });
    
    if (viewId === 'dashboard') {
        if (dashboard) dashboard.style.display = 'block';
    } else {
        const targetView = document.getElementById('view-' + viewId);
        if (targetView) targetView.style.display = 'block';
    }
}

function togglePageSettings(pageId) {
    // Hide all page settings
    document.querySelectorAll('.page-context-settings').forEach(el => {
        el.style.display = 'none';
    });
    
    // Remove active class from menu items
    document.querySelectorAll('.page-menu-item').forEach(el => {
        el.classList.remove('active');
    });
    
    // Show target
    const target = document.getElementById('page-settings-' + pageId);
    if (target) {
        target.style.display = 'block';
        // Find and highlight menu item
        const menuItem = document.getElementById('menu-item-' + pageId);
        if (menuItem) menuItem.classList.add('active');
    }
}

// Remove image
function removeImage(field) {
    document.getElementById('image-' + field).value = '';
    const box = document.querySelector(`[data-field="${field}"]`);
    box.classList.remove('has-image');
    box.innerHTML = `
        <div class="upload-text"><iconify-icon icon="solar:upload-minimalistic-linear"></iconify-icon>Enviar</div>
        <input type="file" accept="image/*" onchange="uploadImage(this, '${field}')">
    `;
}

// Menu items
function addMenuItem() {
    const container = document.getElementById('menu-items');
    const item = document.createElement('div');
    item.className = 'menu-item';
    item.innerHTML = `
        <div class="menu-item-row">
            <div>
                <label>Texto</label>
                <input type="text" class="menu-label" value="">
            </div>
            <div>
                <label>Link</label>
                <input type="text" class="menu-url" value="">
            </div>
            <button type="button" class="btn-remove-menu" onclick="removeMenuItem(this)">×</button>
        </div>
    `;
    container.appendChild(item);
}

function removeMenuItem(btn) {
    btn.closest('.menu-item').remove();
}

// Collect menu items
function collectMenuItems() {
    const items = [];
    document.querySelectorAll('.menu-item').forEach(item => {
        const label = item.querySelector('.menu-label').value;
        const url = item.querySelector('.menu-url').value;
        if (label && url) {
            items.push({ label, url });
        }
    });
    return items;
}

// Collect all settings
function collectSettings() {
    return {
        colors: {
            primary: document.getElementById('color-primary').value,
            gold: document.getElementById('color-gold').value,
            beige: document.getElementById('color-beige').value,
            lightBeige: document.getElementById('color-light-beige').value,
            background: document.getElementById('color-background').value,
            medium: '#94857B',
            white: '#FFFFFF'
        },
        typography: {
            headingFont: document.getElementById('font-heading').value,
            bodyFont: document.getElementById('font-body').value,
            baseFontSize: '16px'
        },
        images: {
            logo: document.getElementById('image-logo').value,
            favicon: document.getElementById('image-favicon').value,
            hero: document.getElementById('image-hero').value,
            heroBg: document.getElementById('image-heroBg').value,
            founder: document.getElementById('image-founder').value,
            office: document.getElementById('image-office').value
        },
        menu: collectMenuItems(),
        hero: {
            label: document.getElementById('hero-label').value,
            title: document.getElementById('hero-title').value,
            subtitle: document.getElementById('hero-subtitle').value,
            description: document.getElementById('hero-description').value,
            buttonText: document.getElementById('hero-button').value,
            bgOpacity: document.getElementById('hero-bg-opacity').value
        },
        social: {
            instagram: document.getElementById('social-instagram').value,
            linkedin: document.getElementById('social-linkedin').value,
            whatsapp: document.getElementById('social-whatsapp').value,
            email: document.getElementById('social-email').value
        },
        accessPassword: document.getElementById('access-password').value
    };
}

// Save settings
document.getElementById('save-btn').addEventListener('click', async function() {
    const btn = this;
    btn.innerHTML = '<iconify-icon icon="solar:refresh-linear" width="20"></iconify-icon> Salvando...';
    btn.classList.add('saving');
    
    const settings = collectSettings();
    
    try {
        const response = await fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'ie_save_settings',
                nonce: '<?php echo wp_create_nonce('ie_customizer_nonce'); ?>',
                settings: JSON.stringify(settings)
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            btn.innerHTML = '<iconify-icon icon="solar:check-circle-bold-duotone" width="20"></iconify-icon> Salvo!';
            btn.classList.remove('saving');
            btn.classList.add('saved');
            refreshPreview();
            
            setTimeout(() => {
                btn.innerHTML = '<iconify-icon icon="solar:diskette-bold-duotone" width="20"></iconify-icon> Salvar Alterações';
                btn.classList.remove('saved');
            }, 2000);
        } else {
            throw new Error(result.data || 'Erro ao salvar');
        }
    } catch (error) {
        btn.innerHTML = '<iconify-icon icon="solar:danger-triangle-bold-duotone" width="20"></iconify-icon> Erro';
        btn.classList.remove('saving');
        console.error(error);
        
        setTimeout(() => {
            btn.innerHTML = '<iconify-icon icon="solar:diskette-bold-duotone" width="20"></iconify-icon> Salvar Alterações';
        }, 2000);
    }
});

// Refresh preview
function refreshPreview() {
    const iframe = document.getElementById('preview-iframe');
    iframe.src = iframe.src;
}
</script>

<?php endif; ?>

</body>
</html>
