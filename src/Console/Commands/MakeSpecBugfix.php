<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeSpecBugfix extends Command
{
    protected $signature = 'make:spec:bugfix {nome : Nome del bugfix in snake_case (es. calcolo_prezzo_movimenti)}';

    protected $description = 'Crea un nuovo file di spec per un bugfix a partire dal template';

    public function handle(): int
    {
        $nome = Str::snake(str_replace([' ', '-'], '_', $this->argument('nome')));
        $data = now()->format('Ymdhsi');
        $filename = "{$data}_{$nome}.md";

        #In realtà poi le info sulla dest vengono dal config.
        #Leggere appunti Obsidian "la mia guida alla creazione di un pacchetto", sez. "config"
        $destPath = base_path("specs/fix/{$filename}");
        $template = base_path('specs/TEMPLATE_BUGFIX.md');

        if (! file_exists($template)) {
            $this->error('Template non trovato: specs/TEMPLATE_BUGFIX.md');

            return Command::FAILURE;
        }

        if (file_exists($destPath)) {
            $this->error("Esiste già: specs/fix/{$filename}");

            return Command::FAILURE;
        }

        $content = file_get_contents($template);

        // Precompila data e branch
        $branch = 'hotfix/'.str_replace('_', '-', $nome);
        $content = str_replace('YYYY-MM-DD', now()->format('Y-m-d'), $content);
        $content = str_replace('hotfix/nome-branch', $branch, $content);

        file_put_contents($destPath, ltrim($content));

        $this->info("✅ Spec creata: <comment>specs/fix/{$filename}</comment>");
        $this->line("   Branch suggerito: <comment>{$branch}</comment>");
        $this->newLine();
        $this->line('Prossimo passo:');
        $this->line("  <comment>/apply-bugfix specs/fix/{$filename}</comment>");

        return Command::SUCCESS;
    }
}
