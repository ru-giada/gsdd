<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeSpecFeature extends Command
{
    protected $signature = 'make:spec:feature {nome : Nome della feature in snake_case (es. export_pdf_preventivi)}';

    protected $description = 'Crea un nuovo file di spec per una feature a partire dal template';

    public function handle(): int
    {
        $nome = Str::snake(str_replace([' ', '-'], '_', $this->argument('nome')));
        $data = now()->format('Ymdhsi');
        $filename = "{$data}_{$nome}.md";
        $destPath = base_path("specs/feature/{$filename}");
        $template = base_path('specs/TEMPLATE_FEATURE.md');

        if (! file_exists($template)) {
            $this->error('Template non trovato: specs/TEMPLATE_FEATURE.md');

            return Command::FAILURE;
        }

        if (file_exists($destPath)) {
            $this->error("Esiste già: specs/feature/{$filename}");

            return Command::FAILURE;
        }

        $content = file_get_contents($template);

        // Precompila data e branch
        $branch = 'feature/'.str_replace('_', '-', $nome);
        $content = str_replace('YYYY-MM-DD', now()->format('Y-m-d'), $content);
        $content = str_replace('feature/nome-branch', $branch, $content);

        file_put_contents($destPath, ltrim($content));

        $this->info("✅ Spec creata: <comment>specs/feature/{$filename}</comment>");
        $this->line("   Branch suggerito: <comment>{$branch}</comment>");
        $this->newLine();
        $this->line('Prossimo passo:');
        $this->line("  <comment>/update-feature-spec specs/feature/{$filename}</comment>");

        return Command::SUCCESS;
    }
}
