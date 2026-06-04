<?php
// vue_confirmation.php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande Confirmée - E-Store Art</title>
    <style>
        /* On garde une structure simple mais avec vos codes visuels */
        .success-box { 
            padding: 80px 20px; 
            text-align: center; 
            max-width: 700px; 
            margin: 0 auto; 
            animation: fadeIn 0.6s ease;
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .success-icon { font-size: 4rem; margin-bottom: 20px; }
        
        .success-title { 
            font-family: 'Cormorant Garamond', serif; 
            color: #6B1A2A; /* Votre couleur bordeaux */
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .success-text { 
            font-family: 'Jost', sans-serif; 
            color: #666; 
            line-height: 1.6;
            margin-bottom: 40px;
        }

        /* Utilisation de votre style de bouton existant */
        .btn-retour { 
            background: #6B1A2A; 
            color: #F5E6C0; 
            padding: 15px 35px; 
            text-decoration: none; 
            display: inline-block;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 2px;
        }
    </style>
</head>
<body>

    <?php if(file_exists('header.php')) include 'header.php'; ?>
    
    <div class="success-box">
        <div class="success-icon">✨</div>
        <h1 class="success-title">Merci pour votre commande !</h1>
        <p class="success-text">
            Votre achat de produits artisanaux a été enregistré avec succès.<br>
            L'équipe <strong>E-Store Art</strong> vous remercie de votre confiance.
        </p>
        
        <a href="index.php" class="btn-retour">Retour à la boutique</a>
    </div>

    <?php 
    if(file_exists('pied_de_page.html')) {
        include 'pied_de_page.html'; 
    }
    ?>
</body>
</html>