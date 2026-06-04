<?php
header('Content-Type: application/json');

// Au lieu de mettre la clé en dur, on la récupère depuis l'environnement
$GROQ_KEY = getenv('GROQ_API_KEY');

if (!$GROQ_KEY) {
    echo json_encode(['erreur' => 'Clé API manquante dans la configuration du serveur']);
    exit;
}
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    echo json_encode(['erreur' => 'Aucune image reçue']);
    exit;
}

$image_data   = file_get_contents($_FILES['image']['tmp_name']);
$image_base64 = base64_encode($image_data);
$mime_type    = $_FILES['image']['type'];


$models = [
    'meta-llama/llama-4-scout-17b-16e-instruct',
    'llama-3.2-90b-vision-preview',
    'llama-3.2-11b-vision-preview',
];

$prompt = <<<PROMPT
You are an expert in Moroccan traditional crafts.
Look at this image carefully and classify it into EXACTLY ONE category.

Categories:
- jelaba (traditional Moroccan robe/dress with hood)
- kaftan (elegant Moroccan formal dress, no hood)
- jabador (two-piece Moroccan men's suit)
- belgha (traditional Moroccan leather slippers/shoes, flat)
- cherbil (traditional Moroccan embroidered heels/babouches with pointed toe)
- bijoux (jewelry: necklaces, bracelets, rings, earrings, pendants)

Reply with ONLY the single category word. No explanation. No punctuation. Just one word.
PROMPT;

$response = null;
$err      = null;
$used_model = null;

foreach ($models as $model) {
    $payload = json_encode([
        'model' => $model,
        'messages' => [[
            'role' => 'user',
            'content' => [
                [
                    'type' => 'image_url',
                    'image_url' => [
                        'url'    => "data:{$mime_type};base64,{$image_base64}",
                        'detail' => 'low'   // plus rapide et moins de tokens
                    ]
                ],
                [
                    'type' => 'text',
                    'text' => $prompt
                ]
            ]
        ]],
        'max_tokens'  => 10,
        'temperature' => 0
    ]);

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST,           true);
    curl_setopt($ch, CURLOPT_POSTFIELDS,     $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $GROQ_KEY,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT,        25);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $err      = curl_error($ch);
    unset($ch);

    if ($err) continue;

    $data = json_decode($response, true);

    if (isset($data['error'])) continue;

    $used_model = $model;
    break;
}

if ($err && !$response) {
    echo json_encode(['erreur' => 'Erreur réseau : ' . $err]);
    exit;
}

if (!isset($data) || isset($data['error'])) {
    $msg = $data['error']['message'] ?? 'Tous les modèles ont échoué';
    echo json_encode(['erreur' => $msg]);
    exit;
}

$texte_brut = $data['choices'][0]['message']['content'] ?? '';
$texte      = strtolower(trim($texte_brut));

$correspondances = [
    // Jelaba
    'jelaba'   => 'jelaba',
    'jellaba'  => 'jelaba',
    'jilaba'   => 'jelaba',
    'djellaba' => 'jelaba',
    'djilaba'  => 'jelaba',
    'robe'     => 'jelaba',
    'hood'     => 'jelaba',
    // Kaftan
    'kaftan'   => 'kaftan',
    'caftan'   => 'kaftan',
    // Jabador
    'jabador'  => 'jabador',
    'jabadour' => 'jabador',
    'djabador' => 'jabador',
    'suit'     => 'jabador',
    // Belgha
    'belgha'   => 'belgha',
    'blgha'    => 'belgha',
    'balgha'   => 'belgha',
    'babouche' => 'belgha',
    'slipper'  => 'belgha',
    'slip'     => 'belgha',
    'shoe'     => 'belgha',
    'flat'     => 'belgha',
    // Cherbil
    'cherbil'  => 'cherbil',
    'cherbel'  => 'cherbil',
    'cherbi'   => 'cherbil',
    'heel'     => 'cherbil',
    'pointed'  => 'cherbil',
    // Bijoux
    'bijoux'   => 'bijoux',
    'bijou'    => 'bijoux',
    'jewelry'  => 'bijoux',
    'jewel'    => 'bijoux',
    'necklace' => 'bijoux',
    'bracelet' => 'bijoux',
    'ring'     => 'bijoux',
    'earring'  => 'bijoux',
    'pendant'  => 'bijoux',
    'collier'  => 'bijoux',
    'bague'    => 'bijoux',
    'boucle'   => 'bijoux',
    'gold'     => 'bijoux',
    'silver'   => 'bijoux',
    'or '      => 'bijoux',  
];

$categorie = null;
foreach ($correspondances as $variante => $valeur) {
    if (strpos($texte, $variante) !== false) {
        $categorie = $valeur;
        break;
    }
}

if ($categorie) {
    echo json_encode([
        'categorie' => $categorie,
        'brut'      => $texte_brut,
        'modele'    => $used_model
    ]);
} else {
    echo json_encode([
        'erreur' => 'Non reconnu',
        'brut'   => $texte_brut,
        'modele' => $used_model
    ]);
}
?>