<?php
$prestataires = [
    ["nom" => "Siegfried", "service" => "Menage", "prix" =>25, "note" => 4.9],
    ["nom" => "Huguette", "service" => "Plomberie", "prix" =>30, "note" => 4.8],
    ["nom" => "Meli", "service" => "Beaute", "prix" =>35, "note" => 4.7],
];
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Application Prestations de Services</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f911; }
            header { background: #4caf9d; color: white; padding: 20px; text-align: center; }
            .search-bar {padding: 15px; text-align: center;}
            input [type="text"]
            { width: 50%; padding: 10px; font-size: 16px; }
            .services
            { display: flex; justify-content: center; gap: 20px; margin: 20px 0; }
            .service-card { bacground: white; padding: 15px; border-radius: 10px; text-align: center;
        width: 150px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.54);}
        .service-card img { width: 50px; height: 50px; margin-bottom: 10px; }
        .prestataires { display: flex; justify-content: center; gap: 20px; flex-wrap; }
        .prestataire-card { background: black; padding: 15px; 
        border-radius: 10px; width: 200p; text-align: center; 
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); margin-bottom: 20px; }
        .prestataire-card h3 { margin: 10px 0 5px; }
        .prestataire-card p { margin: 5px 0; }
        .btn { background: #724caf69; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; }
        </style>
        </head>
        <body>
            <header>
                <h1>Bienvenue sur ServiceApp</h1>
                <div class="search-bar">
                    <input type="text" placeholder="Rechercher un service..."></div>
                    <div class="services">
                        <div class="service-card">
                            <img src="WIN_20260504_10_41_17_Pro.jpg" alt="Menage">
                            <p>Menage</p>
                        </div>
                        <div class="service-card">
                            <img src="Armel.jpg" alt="Plomberie">
                            <p>Plomberie</p>
                        </div>
                        <div class="service-card">
                            <img src="j.jpg" alt="Beaute">
                            <p>Beaute</p>
                        </div>
                    </div>
                    <h2 style="text-align: center;">Nos prestataires</h2>
                    <div class="prestataires">
                        <?php
                        foreach($prestataires as $p): ?>
                        <div class="prestataire-card">
                            <h3><?php echo 
                            $p['nom']; ?></h3>
                            <p>Service : <?php
                            echo $p['service']; ?></p>
                            <p>Prix : $<?php echo
                            $p['prix']; ?>/h</p>
                            <p>Note :<?php echo
                            $p['note']; ?> </p>
                        <?php endforeach ?>
                            <button class="btn">Reserver</button>
                        </div>
                        </body>
                        </html>
                        
                    
                
