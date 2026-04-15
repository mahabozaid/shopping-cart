<?php

namespace Tests\Feature\Recommendation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Product\Models\Product;
use Modules\Recommendation\Interfaces\RecommendationAIProviderInterface;
use Tests\TestCase;
use Mockery;

class RecommendationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->mockAIProvider();
    }

    private function mockAIProvider()
    {
        $mock = Mockery::mock(RecommendationAIProviderInterface::class);
        $mock->shouldReceive('getEmbedding')
            ->andReturnUsing(function($text) {
                if (str_contains($text, 'Electronics')) return [1.0, 0.0, 0.0];
                if (str_contains($text, 'Clothing')) return [0.0, 1.0, 0.0];
                return [0.0, 0.0, 1.0];
            });
            
        $this->app->instance(RecommendationAIProviderInterface::class, $mock);
    }

    public function test_api_returns_recommendations_based_on_search_query()
    {
        Product::create(['name' => 'Laptop', 'description' => 'Great Electronics item', 'price' => 1000, 'embedding' => [1.0, 0.0, 0.0]]);
        Product::create(['name' => 'T-Shirt', 'description' => 'Great Clothing item', 'price' => 20, 'embedding' => [0.0, 1.0, 0.0]]);

        $response = $this->getJson('/recommendations?q=Electronics');

        $response->assertStatus(200);
        
        $this->assertEquals('Laptop', $response->json()[0]['name']);
    }

    public function test_api_returns_fallback_recommendations_when_no_history()
    {
        for ($i = 1; $i <= 5; $i++) {
            Product::create(['name' => "P$i", 'description' => "D$i", 'price' => 10, 'embedding' => [0.1, 0.2, 0.3]]);
        }

        $response = $this->getJson('/recommendations');

        // 3. Assertions
        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_api_recommends_similar_products_contextually()
    {
        $p1 = Product::create(['name' => 'Gaming Mouse', 'description' => 'Electronics', 'price' => 50, 'embedding' => [1.0, 0.0, 0.0]]);
        
        Product::create(['name' => 'Gaming Keyboard', 'description' => 'Electronics', 'price' => 80, 'embedding' => [0.95, 0.05, 0.0]]);
        Product::create(['name' => 'Gaming Monitor', 'description' => 'Electronics', 'price' => 300, 'embedding' => [0.9, 0.1, 0.0]]);
        Product::create(['name' => 'Gaming Desk', 'description' => 'Electronics', 'price' => 200, 'embedding' => [0.85, 0.15, 0.0]]);
        
        Product::create(['name' => 'Denim Jacket', 'description' => 'Clothing', 'price' => 120, 'embedding' => [0.0, 1.0, 0.0]]);

        $response = $this->getJson("/recommendations/{$p1->id}");

        $response->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonFragment(['name' => 'Gaming Keyboard'])
            ->assertJsonFragment(['name' => 'Gaming Monitor'])
            ->assertJsonFragment(['name' => 'Gaming Desk'])
            ->assertJsonMissing(['name' => 'Denim Jacket']);
    }
}
