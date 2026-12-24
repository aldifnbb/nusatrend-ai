<?php

namespace App\Services\Campaign;

use App\Models\Campaign;
use App\Models\User;
use App\Repositories\InsightRepository;
use App\Services\AI\GeminiClient;
use Illuminate\Support\Str;

class CampaignService
{
    public function __construct(private GeminiClient $ai, private InsightRepository $repository) {}

    public function generate(User $user, int $id): Campaign
    {
        $opportunity = $this->repository->opportunities($user)->findOrFail($id);
        $biz = $user->businessProfile;
        $topic = $opportunity->insight->keyword;
        $content = $this->ai->generate($user, 'campaign', ['topic' => $topic, 'recommendation' => $opportunity->recommendation]);
        if (! $content) {
            $relevant = $biz->category === $opportunity->insight->category;
            $idea = $relevant ? "ide baru bertema $topic" : 'ide baru untukmu';
            $tags = collect([$relevant ? $topic : $biz->category, $biz->business_name, $biz->city, 'UMKMLokal'])
                ->map(fn ($word) => Str::substr(Str::studly(Str::slug($word)), 0, 50))->filter()->unique()
                ->map(fn ($tag) => '#'.$tag)->values()->all();
            $content = ['caption' => "Halo, {$biz->city}! {$biz->business_name} punya $idea. Pilihan seperti apa yang paling kamu tunggu? Tulis di komentar, ya!",
                'hashtags' => $tags, 'promotion' => "Ajak {$biz->target_market} memilih satu dari dua konsep di Stories. Tawarkan prapesan untuk pilihan terfavorit setelah menghitung biayanya.",
                'poster' => "Tampilkan dua pilihan berdampingan dengan warna khas {$biz->business_name}. Tambahkan judul “Kamu pilih yang mana?” dan penanda A atau B.",
                'engine' => 'Aturan lokal'];
        }

        return $this->repository->saveCampaign($user, $opportunity, $content);
    }
}
