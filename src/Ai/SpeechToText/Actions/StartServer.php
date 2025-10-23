<?php

namespace App\Ai\SpeechToText\Actions;

use Symfony\Component\Process\Process;

class StartServer
{
    private ?Process $process = null;

    private int $port = 5001;

    public function __invoke(): void
    {
        $scriptPath = __DIR__.'/../start-server.py';

        if (! file_exists($scriptPath)) {
            throw new \RuntimeException("Python server script not found at: {$scriptPath}");
        }

        // Démarrer le serveur Python en arrière-plan
        $this->process = new Process(['python3', $scriptPath]);
        $this->process->start();

        // Attendre que le serveur démarre
        sleep(3);

        if (! $this->process->isRunning()) {
            throw new \RuntimeException('Failed to start Python server: '.$this->process->getErrorOutput());
        }

        echo "✅ Python server started successfully on http://localhost:{$this->port}\n";
    }

    /**
     * Check if a port is in use
     */
    private function isPortInUse(int $port): bool
    {
        $connection = @fsockopen('localhost', $port);

        if (is_resource($connection)) {
            fclose($connection);

            return true;
        }

        return false;
    }

    public function stop(): void
    {
        if ($this->process && $this->process->isRunning()) {
            $this->process->stop();
            echo "🛑 Python server stopped\n";
        }
    }

    public function __destruct()
    {
        // Don't automatically stop the server in destructor
        // Let the user explicitly call stop() when needed
    }
}
