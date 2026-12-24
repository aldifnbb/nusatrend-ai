<?php

namespace Tests\Feature;

use App\Models\MarketInsight;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NusaTrendTest extends TestCase
{
    use RefreshDatabase;

    private array $business = ['business_name' => 'Kopi Toba', 'province' => 'Sumatera Utara', 'city' => 'Medan',
        'category' => 'Kuliner', 'business_scale' => 'micro', 'address' => 'Jl. Rahasia 7', 'target_market' => 'Mahasiswa', 'description' => 'Kedai kopi.'];

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['nusatrend.mode' => 'demo', 'nusatrend.gemini_key' => null]);
    }

    private function owner(): int
    {
        Sanctum::actingAs(User::factory()->create());
        $id = $this->postJson('/api/v1/business', $this->business)->assertCreated()->json('data.id');
        $this->topic();

        return $id;
    }

    private function topic(array $overrides = []): MarketInsight
    {
        return MarketInsight::create(array_replace(['source' => 'Simulasi', 'keyword' => 'Matcha', 'region' => 'Sumatera Utara',
            'category' => 'Kuliner', 'insight_date' => today()->toDateString(), 'popularity_score' => 80], $overrides));
    }

    public function test_sanctum_and_legacy_routes(): void
    {
        $this->get('/api/v1/dashboard')->assertUnauthorized()->assertJsonPath('success', false);
        $credentials = ['email' => 'test@example.org', 'password' => 'pass12345'];
        $this->postJson('/api/v1/register', $credentials)->assertUnprocessable();
        $this->postJson('/api/v1/register', [...$credentials, 'name' => 'Aldi', 'password_confirmation' => 'pass12345'])
            ->assertCreated()->assertJsonMissingPath('data.password');
        $this->postJson('/api/login', ['email' => 'test@example.org', 'password' => 'wrong'])->assertUnprocessable();
        $token = $this->postJson('/api/v1/login', $credentials)->assertOk()->json('data.token');
        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('data.name', 'Aldi');
        $this->putJson('/api/v1/profile', ['name' => 'Rina', 'email' => 'rina@example.org'])->assertJsonPath('data.name', 'Rina');
        $this->postJson('/api/v1/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
        app('auth')->forgetGuards();
        $this->getJson('/api/v1/profile')->assertUnauthorized();
    }

    public function test_one_business_per_owner_and_updates(): void
    {
        $this->owner();
        $this->postJson('/api/v1/business', $this->business)->assertUnprocessable();
        $this->putJson('/api/v1/business', [...$this->business, 'city' => 'Balige', 'user_id' => 567])->assertOk();
        $this->getJson('/api/business-profile')->assertJsonPath('data.city', 'Balige');
        $this->getJson('/api/v1/dashboard')->assertJsonPath('data.business.city', 'Balige');
        $this->assertDatabaseCount('business_profiles', 1);
    }

    public function test_follow_series_filters_and_mode_isolation(): void
    {
        $this->owner();
        $this->topic(['insight_date' => today()->subDay()->toDateString(), 'popularity_score' => 12]);
        $this->topic(['source' => 'Google Trends', 'keyword' => 'Live', 'volume' => 800, 'reference_volume' => 1000, 'sample_size' => 3]);
        $this->topic(['category' => 'Ritel', 'region' => 'Bali']);
        $id = $this->getJson('/api/v1/trends?category=Kuliner&region=Sumatera+Utara')->assertOk()->assertJsonCount(1, 'data')->json('data.0.id');
        $this->getJson("/api/v1/trends/$id")->assertJsonPath('data.series.0.popularity_score', 12)->assertJsonCount(2, 'data.series');
        $this->putJson("/api/v1/trends/$id/follow")->assertOk();
        $this->travel(1)->day();
        $new = $this->topic();
        $this->getJson('/api/v1/trends?followed=1')->assertJsonPath('data.0.id', $new->id);
        $this->deleteJson("/api/v1/trends/$id/follow")->assertOk();
        $this->getJson('/api/v1/trends?followed=1')->assertJsonCount(0, 'data');
        config(['nusatrend.mode' => 'live']);
        $this->getJson('/api/v1/trends')->assertJsonCount(1, 'data')->assertJsonPath('data.0.keyword', 'Live');
        $this->getJson("/api/v1/trends/$id")->assertNotFound();
    }

    public function test_analysis_campaign_dashboard_and_history(): void
    {
        $id = $this->owner();
        $op = $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertCreated()
            ->assertJsonPath('data.opportunity_score', 86)->assertJsonPath('data.engine', 'Aturan lokal')->json('data.id');
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => $op])->assertCreated()->assertJsonStructure(['data' => ['caption', 'hashtags', 'promotion', 'poster']]);
        $this->getJson('/api/v1/dashboard')->assertJsonPath('data.latestOpportunity.id', $op)->assertJsonCount(1, 'data.campaigns');
        $this->getJson('/api/v1/opportunities')->assertJsonCount(1, 'data.data');
        $this->getJson("/api/v1/opportunities/$op")->assertJsonPath('data.insight.keyword', 'Matcha');
        $this->getJson('/api/v1/history')->assertJsonPath('data.data.0.activity', 'campaign')->assertJsonCount(2, 'data.data');
        Http::assertNothingSent();
    }

    public function test_other_accounts_cannot_read_or_generate_from_private_data(): void
    {
        $id = $this->owner();
        $op = $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->json('data.id');
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => $op])->assertCreated();
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/business', $this->business)->assertCreated();
        $this->getJson("/api/v1/opportunities/$op")->assertNotFound()->assertJsonPath('success', false);
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => $op])->assertNotFound();
        $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertUnprocessable();
        foreach (['history', 'opportunities', 'campaigns'] as $path) {
            $this->getJson("/api/v1/$path")->assertJsonCount(0, 'data.data');
        }
    }

    public function test_validated_gemini_output_and_private_fields(): void
    {
        $id = $this->owner();
        config(['nusatrend.gemini_key' => 'test-secret']);
        $wrap = fn ($data) => ['candidates' => [['content' => ['parts' => [['text' => json_encode($data)]]]]]];
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push($wrap(['risk' => 'Sedang', 'competition' => 'Tinggi', 'recommendation' => 'Uji', 'fit' => 50, 'reason' => 'Cocok', 'forecast' => 'Bersyarat', 'business_id' => 999]))
            ->push($wrap(['caption' => 'Coba!', 'hashtags' => ['#Matcha'], 'promotion' => 'Bonus', 'poster' => 'Hijau']))]);
        $op = $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertCreated()->assertJsonPath('data.engine', 'Gemini')
            ->assertJsonPath('data.opportunity_score', 68)->assertJsonPath('data.business_id', $id)->json('data.id');
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => $op])->assertCreated()->assertJsonPath('data.engine', 'Gemini');
        Http::assertSent(fn (Request $request) => $request->hasHeader('x-goog-api-key', 'test-secret') && ! str_contains($request->body(), 'Rahasia'));
        $this->assertDatabaseCount('ai_logs', 2);
    }

    public function test_invalid_or_unavailable_provider_falls_back_and_records_status(): void
    {
        $id = $this->owner();
        config(['nusatrend.gemini_key' => 'fake']);
        Http::fake(['*' => Http::sequence()->push(['candidates' => [['content' => ['parts' => [['text' => '{"fit":200}']]]]]])->pushStatus(503)]);
        $op = $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertJsonPath('data.engine', 'Aturan lokal')->json('data.id');
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => $op])->assertJsonPath('data.engine', 'Aturan lokal');
        $this->assertDatabaseHas('ai_logs', ['status' => 'http_503']);
        $this->assertDatabaseHas('ai_logs', ['status' => 'invalid']);
    }

    public function test_refresh_is_idempotent_and_parses_public_feeds(): void
    {
        config(['nusatrend.mode' => 'live', 'nusatrend.topics' => ['Kuliner' => ['Matcha']]]);
        $date = now()->toRssString();
        $xml = '<rss xmlns:ht="https://trends.google.com/trending/rss"><channel><item><title>matcha</title><ht:approx_traffic>2K+</ht:approx_traffic><pubDate>'.$date.'</pubDate></item></channel></rss>';
        Http::fake(['trends.google.com/*' => Http::response($xml),
            'wikimedia.org/*' => Http::response(['items' => [['timestamp' => today('UTC')->subDay()->format('Ymd').'00', 'views' => 54]]])]);
        $this->artisan('trends:refresh')->assertSuccessful();
        $this->artisan('trends:refresh')->assertSuccessful();
        $this->assertDatabaseCount('market_insights', 2);
        $this->assertDatabaseHas('market_insights', ['source' => 'Google Trends', 'volume' => 2000, 'category' => 'Kuliner']);
        $this->assertDatabaseHas('market_insights', ['source' => 'Wikimedia', 'volume' => 54]);
    }

    public function test_expired_trends_are_hidden_and_generation_is_limited(): void
    {
        $id = $this->owner();
        $this->travel(5)->days();
        $this->getJson('/api/v1/trends')->assertJsonCount(0, 'data');
        for ($i = 0; $i < 8; $i++) {
            $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertUnprocessable();
        }
        $this->postJson('/api/v1/opportunities/generate', ['business_id' => $id])->assertStatus(429)->assertJsonPath('success', false);
    }

    public function test_failed_feed_preserves_previous_real_data(): void
    {
        $this->topic(['source' => 'Google Trends']);
        config(['nusatrend.mode' => 'live']);
        Http::fake(['*' => Http::response('unavailable', 503)]);
        $this->artisan('trends:refresh --fast')->assertFailed();
        $this->assertDatabaseCount('market_insights', 1);
    }

    public function test_no_trend_no_profile_and_malformed_inputs_are_rejected(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/opportunities/generate', ['business_id' => 1])->assertUnprocessable();
        $this->postJson('/api/v1/business', ['category' => 'Kuliner'])->assertUnprocessable();
        $this->getJson('/api/v1/trends?followed=bad')->assertUnprocessable();
        $this->getJson('/api/v1/trends/-1')->assertNotFound();
        $this->postJson('/api/v1/campaigns/generate', ['opportunity_id' => []])->assertUnprocessable();
        $this->getJson('/api/v1/dashboard')->assertJsonPath('data.latestOpportunity', null);
        Http::assertNothingSent();
    }
}
