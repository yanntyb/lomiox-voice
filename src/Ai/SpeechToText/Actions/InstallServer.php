<?php

namespace App\Ai\SpeechToText\Actions;

use Symfony\Component\Process\Process;

class InstallServer
{
    private array $requiredPackages = ['flask', 'vosk'];

    private string $modelPath;

    public function __construct()
    {
        $this->modelPath = __DIR__.'/../models/fr';
    }

    /**
     * Install all required Python dependencies
     */
    public function __invoke(): bool
    {
        echo "🔧 Checking Python environment...\n";

        if (! $this->isPython3Installed()) {
            echo "❌ Python 3 is not installed. Please install Python 3 first.\n";

            return false;
        }

        // Install missing Python packages
        foreach ($this->requiredPackages as $package) {
            $this->installPackage($package);
        }

        // Check if Vosk model is downloaded
        if (! $this->isModelDownloaded()) {
            echo "📥 Vosk French model not found at: {$this->modelPath}\n";
            echo "⚠️  Please download the French model from: https://alphacephei.com/vosk/models\n";
            echo "    Recommended: vosk-model-fr-0.22 (1.5GB)\n";
            echo "    Extract it to: {$this->modelPath}\n";

            return false;
        }
        echo "✅ Vosk French model found\n";

        echo "✅ All dependencies are installed!\n";

        return true;
    }

    private function isPython3Installed(): bool
    {
        $process = new Process(['python3', '--version']);
        $process->run();

        if (! $process->isSuccessful()) {
            return false;
        }

        echo "✅ Python 3 is installed\n";

        $process = new Process(['pip3', '--version']);
        $process->run();

        if (! $process->isSuccessful()) {
            echo "❌ pip3 is not installed. Please install pip3 first.\n";

            return false;
        }
        echo "✅ pip3 is installed\n";

        return true;
    }

    private function isPackageInstalled(string $package): bool
    {
        $process = new Process(['pip3', 'show', $package]);
        $process->run();

        return $process->isSuccessful();
    }

    /**
     * Install a Python package
     */
    private function installPackage(string $package): bool
    {
        if ($this->isPackageInstalled($package)) {
            return true;
        }
        echo "📦 Installing {$package}...\n";
        if (! $this->installPackage($package)) {
            echo "❌ Failed to install {$package}\n";

            return false;
        }
        echo "✅ {$package} installed successfully\n";

        $process = new Process(['pip3', 'install', $package]);
        $process->setTimeout(300); // 5 minutes timeout
        $process->run();

        if ($process->isSuccessful()) {
            return true;
        }

        // If failed, try with --user flag (for permission issues)
        echo "   ⚠️  Regular installation failed, trying with --user flag...\n";
        $process = new Process(['pip3', 'install', '--user', $package]);
        $process->setTimeout(300);
        $process->run();

        if ($process->isSuccessful()) {
            echo "❌ Failed to install {$package}\n";

            return true;
        }

        // If still failed, try with --break-system-packages (for PEP 668 externally-managed environments)
        echo "   ⚠️  User installation failed, trying with --break-system-packages flag...\n";
        $process = new Process(['pip3', 'install', '--break-system-packages', $package]);
        $process->setTimeout(300);
        $process->run();

        if ($process->isSuccessful()) {
            return true;
        }

        echo "❌ Failed to install {$package}\n";
        echo '   Error: '.$process->getErrorOutput()."\n";

        return false;
    }

    /**
     * Check if Vosk model is downloaded
     */
    private function isModelDownloaded(): bool
    {
        return is_dir($this->modelPath) && file_exists($this->modelPath.'/am/final.mdl');
    }
}
