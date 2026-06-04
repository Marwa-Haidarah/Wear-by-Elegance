<?php
// tracker.php — Géolocalisation + enregistrement des visites

function enregistrerVisite($pdo, $page) {

    // Récupération de l'IP
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }

    //Anti-doublon par session
    $cle_session = 'visite_' . md5($ip . $page);
    if (isset($_SESSION[$cle_session])) {
        return;
    }
    $_SESSION[$cle_session] = true;

    $pays = null; $ville = null; $lat = null; $lon = null;

    //configuration Localhost
    $is_local = ($ip === '127.0.0.1' || $ip === '::1' || $ip === 'localhost');
    $ip_appel = $is_local ? '196.75.12.33' : $ip;

    // appel API via CURL
    $url = "http://ip-api.com/json/{$ip_appel}?fields=status,country,city,lat,lon";
    $ch = curl_init($url);
    
    if ($ch) {
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $json = curl_exec($ch);
        $err  = curl_error($ch);

        // On détruit l'objet, ce qui ferme la connexion CURL automatiquement
        unset($ch); 

        if (!$err && $json) {
            $data = json_decode($json, true);
            if ($data && ($data['status'] ?? '') === 'success') {
                $pays  = $data['country'];
                $ville = $data['city'];
                $lat   = $data['lat'];
                $lon   = $data['lon'];
            }
        }
    }

    // Fallback si l'API ne répond pas
    if ($is_local && $pays === null) {
        $pays = 'Morocco'; $ville = 'Rabat'; $lat = 34.0209; $lon = -6.8416;
    }

    // Enregistrement SQL
    try {
        $sql = "INSERT INTO visites (ip, page, pays, ville, latitude, longitude, date_visite)
                VALUES (:ip, :page, :pays, :ville, :lat, :lon, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':ip'    => $ip,
            ':page'  => $page,
            ':pays'  => $pays,
            ':ville' => $ville,
            ':lat'   => $lat,
            ':lon'   => $lon
        ]);
    } catch (Throwable $e) {
        error_log("Tracker Error: " . $e->getMessage());
    }
}