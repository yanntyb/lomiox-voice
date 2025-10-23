<?php

require_once __DIR__.'/vendor/autoload.php';

use App\Ai\SpeechToText\Actions\StartServer;
use App\Ai\SpeechToText\Api\AiConnector;
use App\Ai\SpeechToText\Api\Request\TranscribeRequest;
use App\Audio\AudioServiceProvider;

echo "🎯 Démonstration: Transcription de 'recherche.wav'\n";
echo "================================================\n\n";

// 1. Utiliser AudioFileProvider pour obtenir le fichier audio
echo "1️⃣ Initialisation de AudioFileProvider...\n";
$audioProvider = new AudioServiceProvider();

// 2. Vérifier que le fichier existe
echo "2️⃣ Vérification de l'existence du fichier 'recherche.wav'...\n";
if (! $audioProvider->fileExists('recherche.wav')) {
    exit("❌ Le fichier 'recherche.wav' n'existe pas dans le dossier Audio\n");
}
echo "   ✅ Fichier trouvé!\n\n";

// 4. Obtenir le chemin complet du fichier
echo "4️⃣ Récupération du chemin du fichier...\n";
$audioFilePath = $audioProvider->recherche();
echo "   📁 Chemin: $audioFilePath\n\n";

// 5. Valider que c'est un fichier audio valide
echo "5️⃣ Validation du fichier audio...\n";
if (! $audioProvider->isValidAudioFile($audioFilePath)) {
    exit("❌ Le fichier n'est pas un fichier audio valide\n");
}
echo "   ✅ Fichier audio valide!\n\n";

// 6. Démarrer le serveur Python
echo "6️⃣ Démarrage du serveur Python Flask...\n";
try {
    $server = new StartServer;
    $server();
    sleep(1); // Attendre que le serveur soit prêt
    echo "   ✅ Serveur démarré!\n\n";
} catch (\Exception $e) {
    exit('❌ Erreur lors du démarrage du serveur: '.$e->getMessage()."\n");
}

// 7. Créer la requête de transcription
echo "7️⃣ Création de la requête de transcription...\n";
$connector = new AiConnector;
$request = new TranscribeRequest($audioFilePath);
echo "   ✅ Requête créée!\n\n";

// 8. Envoyer la requête à l'API
echo "8️⃣ Envoi de la requête à l'API...\n";
try {
    $response = $connector->send($request);

    echo '   📡 Status: '.$response->status()."\n";

    if ($response->successful()) {
        $data = $response->json();
        echo "   ✅ Transcription réussie!\n\n";

        echo "🎤 Résultat de la transcription:\n";
        echo "================================\n";
        echo $data['transcription'] ?? 'Aucune transcription disponible';
        echo "\n\n";

        // Vérifier si la transcription contient le mot "recherche"
        $transcription = strtolower($data['transcription'] ?? '');

        if (str_contains($transcription, 'recherche')) {
            echo "✅ La transcription contient bien le mot 'recherche'!\n";
        } else {
            echo "⚠️ La transcription ne contient pas le mot 'recherche'\n";
        }
    } else {
        echo '   ❌ Erreur: '.$response->status()."\n";
        echo '   '.json_encode($response->json(), JSON_PRETTY_PRINT)."\n";
    }
} catch (\Exception $e) {
    echo '   ❌ Erreur lors de la transcription: '.$e->getMessage()."\n";
} finally {
    // 9. Arrêter le serveur
    echo "\n9️⃣ Arrêt du serveur...\n";
    $server->stop();
    echo "   ✅ Serveur arrêté!\n";
}

echo "\n✅ Démonstration terminée!\n";
