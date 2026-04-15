<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Product\Models\Product;
use Modules\Recommendation\Interfaces\RecommendationAIProviderInterface;

class SyncEmbeddings extends Command
{
    protected $signature = 'products:sync-embeddings';
    protected $description = 'Generate vector embeddings for all products using AI provider';

    public function handle(RecommendationAIProviderInterface $aiProvider)
    {
        try{
        $products = Product::whereNull('embedding')->get();
        $this->info("Found " . $products->count() . " products without embeddings.");

        $bar = $this->output->createProgressBar($products->count());
        $bar->start();

        foreach ($products as $product) {
            $text = "{$product->name} {$product->description}";
            $embedding = $aiProvider->getEmbedding($text);
            
            if (!empty($embedding)) {
                $product->update(['embedding' => $embedding]);
            }
            
            $bar->advance();
            usleep(100000); 
        }

        $bar->finish();
        $this->newLine();
        $this->info("Embeddings sync completed.");
    } catch(Exception $e){
        Log::error($e->getMessage());
    }
    }
}
