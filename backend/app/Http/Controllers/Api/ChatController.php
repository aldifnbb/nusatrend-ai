<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Repositories\InsightRepository;
use App\Services\AI\GeminiClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChatController extends Controller
{
    public function __invoke(Request $request, InsightRepository $repository, GeminiClient $gemini): JsonResponse
    {
        $data = $request->validate(['opportunity_id' => 'sometimes|integer|min:1', 'message' => $request->isMethod('post') ? 'required|string|max:1000' : 'prohibited']);
        $user = $request->user();
        $business = $user->businessProfile;
        if (! $business) {
            throw ValidationException::withMessages(['business' => 'Buat profil usaha terlebih dahulu.']);
        }
        $op = isset($data['opportunity_id']) ? $repository->opportunities($user)->findOrFail($data['opportunity_id']) : null;
        $thread = ['user_id' => $user->id, 'opportunity_id' => $op?->id];
        $turns = DB::table('chat_turns')->where($thread);
        if ($request->isMethod('delete')) {
            $turns->delete();

            return ApiResponse::success('Percakapan dihapus.', []);
        }
        if ($request->isMethod('get')) {
            return ApiResponse::success('Percakapan usaha.', ['topic' => $op?->insight?->keyword, 'turns' => $turns->latest('id')->limit(30)
                ->get(['id', 'question', 'answer', 'engine', 'created_at'])->reverse()->values()]);
        }
        $question = $data['message'];
        $reply = $gemini->generate($user, 'chat', [
            'analysis' => $op?->only(['opportunity_score', 'risk', 'competition', 'recommendation', 'forecast', 'reason']),
            'trend' => $op?->insight?->only(['keyword', 'source', 'region', 'insight_date']),
            'history' => $turns->latest('id')->limit(6)->get(['question', 'answer'])->reverse()->values(),
            'question' => $question,
        ]) ?? ['answer' => $this->guide($question, $business->business_name, $business->target_market, $op), 'engine' => 'Panduan lokal'];
        $turn = ['created_at' => now(), 'question' => $question, ...$reply];
        $id = DB::table('chat_turns')->insertGetId([...$thread, ...$turn]);

        return ApiResponse::success('Jawaban tersimpan.', ['id' => $id, ...$turn], 201);
    }

    private function guide(string $question, string $name, string $target, ?Opportunity $op): string
    {
        $q = mb_strtolower($question);

        return match (true) {
            (bool) preg_match('/lokasi|peta|ramai|pesaing|survei/', $q) => 'Buka Peta usaha, lalu periksa area oranye dan usaha sejenis. Kunjungi dua lokasi pada jam yang sama saat hari kerja dan akhir pekan. Catat jumlah orang lewat, yang berhenti, dan yang membeli secara terpisah. Bandingkan hasilnya sebelum memilih lokasi.',
            (bool) preg_match('/risiko|rugi|modal|biaya/', $q) => ($op ? "Risiko pada analisis ini dinilai $op->risk. " : '').'Hitung biaya bahan, kemasan, dan ongkir per pesanan. Tentukan batas rugi, buka prapesan dalam jumlah kecil, lalu tambah stok hanya jika pesanan berbayar menutup biaya.',
            (bool) preg_match('/promosi|promo|konten|kampanye|caption/', $q) => "Untuk $name, coba buat dua unggahan yang ditujukan kepada $target. Bandingkan foto produk dengan video cara penggunaan. Gunakan kode pemesanan berbeda agar tahu mana yang menghasilkan penjualan. Di Studio Kampanye kamu bisa menyusun caption dari hasil analisis.",
            (bool) preg_match('/indeks|skor|popularitas|sumber/', $q) => ($op ? "Skor peluang ini $op->opportunity_score/100. " : '').'Buka rincian Tren pasar untuk melihat sumber dan pembanding indeks. Pencarian atau kunjungan artikel mengukur perhatian. Untuk mengecek permintaan, bandingkan angka itu dengan jumlah pesanan yang kamu terima.',
            (bool) preg_match('/mulai|langkah|analisis|peluang|tren|rekomendasi/', $q) => $op ? 'Untuk tren '.$op->insight->keyword.", rekomendasi yang tersimpan adalah $op->recommendation\nUji ide itu dengan menawarkan satu contoh kepada $target. Catat tanggapan dan pesanan sebelum memperbesar produksi." : "Pilih tren yang sesuai untuk $name di Tren pasar, klik Analisis, lalu periksa alasan dan risikonya. Buka chat dari hasil analisis untuk membahas satu peluang tertentu.",
            default => "Saya bisa membantu $name melalui panduan lokal tentang langkah awal, risiko biaya, lokasi, indeks, dan promosi. Pilih salah satu topik di bawah. Jawaban bebas tersedia saat Gemini terhubung.",
        };
    }
}
