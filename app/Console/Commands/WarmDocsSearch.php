<?php

namespace App\Console\Commands;

use App\Services\Docs;
use Illuminate\Console\Command;

class WarmDocsSearch extends Command
{
    protected $signature = 'docs:warm';

    protected $description = 'Пересобрать поисковый индекс документации (storage/app/docs-search.json)';

    public function handle(Docs $docs): int
    {
        $file = $docs->warmSearchIndex();
        $this->info('Поисковый индекс собран: '.$file);

        return self::SUCCESS;
    }
}
