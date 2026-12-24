<?php

namespace Tests\Feature;

use App\Models\MarketInsight;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RevisionTest extends TestCase
{
    use RefreshDatabase;

    private array $profile = [
        'business_name' => 'Kopi Toba', 'category' => 'Kuliner', 'sub_category' => 'Kedai kopi dan kafe',
        'area_code' => '12.71.05.1001', 'city' => 'Palsu', 'village' => 'Palsu', 'address' => 'Jl. Rahasia 22',
        'business_scale' => 'micro', 'target_market' => 'Mahasiswa', 'description' => 'Kedai di dekat kampus',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['nusatrend.gemini_key' => null, 'nusatrend.mode' => 'demo']);
        Http::preventStrayRequests();
    }

    public function test_hierarchy_uses_server_names_and_rejects_invalid_combinations(): void
    {
        $this->getJson('/api/v1/areas')->assertUnauthorized();
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/v1/areas')->assertJsonCount(38, 'data');
        foreach (['12' => 'Kota Medan', '12.71' => 'Medan Barat', '12.71.05' => 'Kesawan'] as $parent => $name) {
            $this->getJson("/api/v1/areas/$parent")->assertOk()->assertJsonFragment(['name' => $name]);
        }
        $this->getJson('/api/v1/areas/xx')->assertNotFound();
        $this->postJson('/api/v1/business', array_replace($this->profile, ['area_code' => '12.00.00.0000']))->assertUnprocessable();
        $this->postJson('/api/v1/business', array_replace($this->profile, ['category' => 'Fashion']))->assertUnprocessable();
        $this->postJson('/api/v1/business', $this->profile)->assertCreated()
            ->assertJsonPath('data.province', 'Sumatera Utara')->assertJsonPath('data.city', 'Kota Medan')
            ->assertJsonPath('data.district', 'Medan Barat')->assertJsonPath('data.village', 'Kesawan');
        $this->putJson('/api/v1/business', array_diff_key($this->profile, ['area_code' => 1]))->assertUnprocessable();
        $this->getJson('/api/v1/dashboard')->assertJsonCount(14, 'data.options.industries')->assertJsonPath('data.business.area_code', '12.71.05.1001');
    }

    public function test_map_uses_real_nearby_pois_validates_bounds_and_never_moves_profile(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/v1/map')->assertUnprocessable();
        $this->postJson('/api/v1/business', $this->profile)->assertCreated();
        $map = $this->getJson('/api/v1/map?radius=3')->assertOk()->assertJsonPath('data.center.label', 'Kecamatan Medan Barat')->json('data');
        $this->assertContains('Medan Barat', array_column($map['districts'], 'name'));
        $this->assertNotEmpty($map['places']);
        $this->assertNotEmpty($map['survey']);
        $this->assertLessThanOrEqual(4, count($map['survey']));
        $this->assertGreaterThanOrEqual(2, $map['survey'][0]['nearby']);
        $this->assertEquals([], array_diff(array_column($map['places'], 'tag'), ['cafe', 'coffee']));
        $this->assertLessThanOrEqual(3000, max(array_column($map['places'], 'meters')));
        $this->assertMatchesRegularExpression('#^(node|way|relation)/\d+$#', $map['places'][0]['id']);
        $this->getJson('/api/v1/map?radius=300')->assertUnprocessable();
        $this->getJson('/api/v1/map?lat=3')->assertUnprocessable();
        $this->getJson('/api/v1/map?lat=100&lng=98')->assertUnprocessable();
        $this->getJson('/api/v1/map?lat=-6.2&lng=106.8&scope=category&radius=1')->assertJsonPath('data.center.label', 'Titik pilihan')->assertJsonPath('data.scope', 'category');
        $this->getJson('/api/v1/business')->assertJsonPath('data.village', 'Kesawan');
        $this->get('/api/v1/map/dataset')->assertDownload('NusaTrend-OSM.ndjson.gz');
        Http::assertNothingSent();
    }

    public function test_chat_history_belongs_to_account_and_selected_analysis(): void
    {
        $owner = User::factory()->create();
        Sanctum::actingAs($owner);
        $this->postJson('/api/v1/chat', ['message' => 'Ide?'])->assertUnprocessable();
        $business = $this->postJson('/api/v1/business', $this->profile)->json('data.id');
        MarketInsight::create(['source' => 'Simulasi', 'keyword' => 'Kopi', 'category' => 'Kuliner', 'region' => 'Sumatera Utara', 'insight_date' => today(), 'popularity_score' => 83]);
        $op = $this->postJson('/api/v1/opportunities/generate', ['business_id' => $business])->assertCreated()->json('data.id');
        $url = '/api/v1/chat?opportunity_id='.$op;
        $this->postJson('/api/v1/chat', ['message' => str_repeat('x', 1001)])->assertUnprocessable();
        $this->postJson($url, ['message' => 'Apa risikonya?'])->assertCreated()->assertJsonPath('data.engine', 'Panduan lokal');
        $this->getJson($url)->assertJsonPath('data.topic', 'Kopi')->assertJsonCount(1, 'data.turns');
        $this->getJson('/api/v1/chat')->assertJsonCount(0, 'data.turns');
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/business', $this->profile)->assertCreated();
        $this->getJson($url)->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
        $this->postJson($url, ['message' => 'Tes'])->assertNotFound();
        $this->postJson('/api/v1/chat', ['message' => 'Ide promosi'])->assertCreated();
        Sanctum::actingAs($owner);
        $this->getJson('/api/v1/chat')->assertJsonCount(0, 'data.turns');
        $this->deleteJson($url)->assertOk();
        $this->getJson($url)->assertJsonCount(0, 'data.turns');
        $this->assertDatabaseCount('chat_turns', 1);
        Http::assertNothingSent();
    }

    public function test_chat_uses_structured_gemini_context_and_falls_back_when_unavailable(): void
    {
        Sanctum::actingAs(User::factory()->create(['email' => 'alamat@example.org']));
        $this->postJson('/api/v1/business', $this->profile)->assertCreated();
        config(['nusatrend.gemini_key' => 'fake']);
        Http::fake(['*' => Http::sequence()->push(['candidates' => [['content' => ['parts' => [['text' => '{"answer":"Uji prapesan."}']]]]]])->pushStatus(503)]);
        $this->postJson('/api/v1/chat', ['message' => 'Mulai dari mana?'])->assertCreated()->assertJsonPath('data.engine', 'Gemini')->assertJsonPath('data.answer', 'Uji prapesan.');
        $this->postJson('/api/v1/chat', ['message' => 'Lalu?'])->assertCreated()->assertJsonPath('data.engine', 'Panduan lokal');
        Http::assertSent(fn (Request $r) => str_contains($r->body(), 'Uji prapesan.') && $r->hasHeader('x-goog-api-key', 'fake'));
        Http::assertNotSent(fn (Request $r) => str_contains($r->body(), 'Rahasia') || str_contains($r->body(), 'alamat@example.org'));
        $this->assertDatabaseHas('ai_logs', ['task' => 'chat', 'status' => 'http_503']);
    }

    public function test_legacy_indices_remain_only_in_bookmarks_and_mislabeled_feed_is_rejected(): void
    {
        config(['nusatrend.mode' => 'live']);
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/business', $this->profile)->assertCreated();
        $old = MarketInsight::create(['source' => 'Google Trends', 'region' => 'Sumatera Utara', 'category' => 'Kuliner', 'keyword' => 'Kopi', 'volume' => 100, 'insight_date' => today()->toDateString(), 'popularity_score' => 34]);
        $this->putJson("/api/v1/trends/$old->id/follow")->assertOk();
        $xml = '<rss xmlns:ht="https://trends.google.com/trending/rss"><channel><link>https://trends.google.com/trending/rss?geo=ID</link><item><title>Teh</title><ht:approx_traffic>500+</ht:approx_traffic><pubDate>'.now()->toRssString().'</pubDate></item></channel></rss>';
        Http::fake(['trends.google.com/*' => Http::response($xml)]);
        $this->artisan('trends:refresh --fast')->assertSuccessful();
        $this->assertDatabaseCount('market_insights', 2);
        $this->getJson('/api/v1/trends')->assertJsonCount(1, 'data')->assertJsonPath('data.0.region', 'Indonesia');
        $this->getJson('/api/v1/trends?followed=1')->assertJsonPath('data.0.legacy', true);
    }

    public function test_scores_use_local_batch_or_past_28_days_without_future_leakage(): void
    {
        config(['nusatrend.mode' => 'live', 'nusatrend.topics' => ['Kuliner' => ['Kopi']]]);
        $xml = '<rss xmlns:ht="https://trends.google.com/trending/rss"><channel>';
        foreach (['Kopi' => '500+', 'Teh' => '2K+', 'Missing' => '-'] as $word => $amount) {
            $xml .= "<item><title>$word</title><ht:approx_traffic>$amount</ht:approx_traffic><pubDate>".now()->toRssString().'</pubDate></item>';
        }
        $items = [];
        foreach ([1 => 50, 2 => 100, 3 => 40, 29 => 5000] as $offset => $n) {
            $items[] = ['timestamp' => today('UTC')->subDays($offset)->format('Ymd').'00', 'views' => $n];
        }
        Http::fake(['trends.google.com/*' => Http::response($xml.'</channel></rss>'), 'wikimedia.org/*' => Http::response(['items' => $items])]);
        $this->artisan('trends:refresh')->assertSuccessful();
        $this->assertDatabaseHas('market_insights', ['keyword' => 'Kopi', 'source' => 'Google Trends', 'volume' => 500, 'reference_volume' => 2000, 'sample_size' => 2, 'popularity_score' => 25]);
        $this->assertDatabaseHas('market_insights', ['source' => 'Wikimedia', 'volume' => 50, 'reference_volume' => 100, 'sample_size' => 3, 'popularity_score' => 50]);
        $this->assertDatabaseHas('market_insights', ['source' => 'Wikimedia', 'volume' => 100, 'reference_volume' => 5000, 'sample_size' => 3, 'popularity_score' => 2]);
        $this->assertDatabaseCount('market_insights',5);
        Sanctum::actingAs(User::factory()->create());
        $this->getJson('/api/v1/trends?source=Wikimedia')->assertOk()->assertJsonCount(1,'data')->assertJsonPath('data.0.volume',50);
    }
}
