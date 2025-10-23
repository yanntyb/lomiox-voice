<?php

require_once __DIR__.'/vendor/autoload.php';

use App\Ai\SpeechToText\Actions\StartServer;
use App\Audio\AudioServiceProvider;

echo "🎯 Test: Nouvelle utilisation avec ai()->transcribe()\n";
echo "===================================================\n\n";

// 1. Obtenir le fichier audio
echo "1️⃣ Préparation du fichier audio...\n";
$audioProvider = new AudioServiceProvider();

if (! $audioProvider->fileExists('recherche.wav')) {
    exit("❌ Le fichier 'recherche.wav' n'existe pas\n");
}

$audioFilePath = $audioProvider->getFilePath('recherche.wav');
echo "   ✅ Fichier trouvé: $audioFilePath\n\n";

// 2. Démarrer le serveur
echo "2️⃣ Démarrage du serveur Python...\n";
try {
    $server = new StartServer;
    $server();
    sleep(1);
    echo "   ✅ Serveur démarré!\n\n";
} catch (\Exception $e) {
    exit('❌ Erreur: '.$e->getMessage()."\n");
}

// 3. Utiliser la nouvelle syntaxe ai()->transcribe()
echo "3️⃣ Test de la nouvelle syntaxe: ai()->transcribe(\$path)\n";
try {
    $response = ai()->transcribe($audioFilePath);

    echo '   📡 Status: '.$response->status()."\n";

    if ($response->successful()) {
        $data = $response->json();
        echo "   ✅ Transcription réussie!\n\n";

        echo "🎤 Résultat:\n";
        echo "============\n";
        echo $data['transcription'] ?? 'Aucune transcription';
        echo "\n\n";

        $transcription = strtolower($data['transcription'] ?? '');
        if (str_contains($transcription, 'recherche')) {
            echo "✅ Le test est réussi! La transcription contient 'recherche'.\n";
        } else {
            echo "⚠️ Attention: la transcription ne contient pas 'recherche'\n";
        }
    } else {
        echo '   ❌ Erreur: '.$response->status()."\n";
    }
} catch (\Exception $e) {
    echo '   ❌ Erreur: '.$e->getMessage()."\n";
} finally {
    echo "\n4️⃣ Arrêt du serveur...\n";
    $server->stop();
    echo "   ✅ Serveur arrêté!\n";
}

echo "\n✅ Test terminé!\n";
