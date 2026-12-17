<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeSpecRefactoring extends Command
{
    protected $signature = 'make:spec:refactoring {nome : Nome del refactoring in snake_case (es. substance_service)}';

    protected $description = 'Crea un nuovo file di spec per un refactoring a partire dal template';

    public function handle(): int
    {
        $nome = Str::snake(str_replace([' ', '-'], '_', $this->argument('nome')));
        $data = now()->format('Ymdhsi');
        $filename = "{$data}_{$nome}.md";
        $destPath = base_path("specs/refactoring/{$filename}");
        $template = base_path('specs/TEMPLATE_REFACTORING.md');

        if (! file_exists($template)) {
            $this->error('Template non trovato: specs/TEMPLATE_REFACTORING.md');

            return Command::FAILURE;
        }

        // Crea la cartella refactoring se non esiste
        if (! is_dir(base_path('specs/refactoring'))) {
            mkdir(base_path('specs/refactoring'), 0755, true);
        }

        if (file_exists($destPath)) {
            $this->error("Esiste già: specs/refactoring/{$filename}");

            return Command::FAILURE;
        }

        $content = file_get_contents($template);

        // Precompila data e branch
        $branch = 'refactor/'.str_replace('_', '-', $nome);
        $content = str_replace('YYYY-MM-DD', now()->format('Y-m-d'), $content);
        $content = str_replace('refactor/nome-branch', $branch, $content);

        file_put_contents($destPath, ltrim($content));

        $this->info("✅ Spec creata: <comment>specs/refactoring/{$filename}</comment>");
        $this->line("   Branch suggerito: <comment>{$branch}</comment>");

        return Command::SUCCESS;
    }
}
