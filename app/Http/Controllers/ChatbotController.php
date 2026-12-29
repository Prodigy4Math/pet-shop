<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function reply(Request $request): JsonResponse
    {
        $data = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:12'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:1000'],
        ]);

        $messages = array_slice($data['messages'], -10);
        $question = collect($messages)->where('role', 'user')->last()['content'] ?? '';
        if ($question === '') {
            return response()->json(['message' => 'Kirim pertanyaan terlebih dahulu.'], 422);
        }

        $products = Product::query()
            ->active()
            ->catRelated()
            ->with('category:id,name')
            ->orderBy('name')
            ->limit(50)
            ->get(['id', 'category_id', 'name', 'price', 'stock']);

        $catalog = $products->map(fn (Product $product) => [
            'nama' => $product->name,
            'kategori' => $product->category?->name,
            'harga' => 'Rp '.number_format((float) $product->price, 0, ',', '.'),
            'stok' => $product->stock > 0 ? 'tersedia' : 'habis',
        ])->values()->all();

        $instructions = 'Kamu adalah MIONG AI, asisten ramah toko MIONG Cat Gallery di Batuphat. Jawab langsung dalam bahasa Indonesia, maksimal 3 kalimat kecuali pengguna meminta rincian, sopan, dan membantu. Jangan tampilkan proses berpikir. Kamu berjalan tanpa pencarian web: jangan mengaku telah mencari web, jangan membuat sitasi atau sumber. Untuk informasi yang mungkin berubah atau membutuhkan sumber, jelaskan keterbatasan ini. Untuk pertanyaan harga, stok, dan kebijakan toko, gunakan informasi katalog/toko berikut dan jangan mengarang data. Jika produk tidak ada, katakan belum menemukannya dan arahkan ke halaman Produk. Kebijakan ongkir MIONG: Rp1.000 untuk setiap rentang jarak 10 km atau bagiannya (dibulatkan ke atas), dihitung dari pin tujuan di checkout, maksimal 100 km. Jika ditanya ongkir, jelaskan kebijakan tersebut secara langsung dan jangan mengasumsikan lokasi pengguna atau lokasi asal pengiriman. Untuk checkout, pengguna perlu masuk akun. Untuk pembayaran/pertanyaan owner, arahkan WhatsApp '.config('payment.whatsapp_phone').'. Untuk keluhan kesehatan, jangan memberi diagnosis pasti atau dosis obat; jelaskan bahwa informasi bukan pengganti dokter hewan dan sarankan konsultasi profesional, terutama untuk gejala serius. Katalog aktif: '.json_encode($catalog, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // Jawaban ongkir adalah kebijakan toko yang tetap; jawab langsung agar model kecil tidak mengubah rumusnya.
        if (preg_match('/ongkir|ongkos\s*kirim|biaya\s*(?:kirim|pengiriman)|tarif\s*(?:kirim|pengiriman)|(?:hitung|perhitungan|berapa).*pengiriman/i', $question)) {
            return response()->json([
                'reply' => 'Ongkir MIONG dihitung dari pin tujuan di checkout: Rp1.000 untuk setiap rentang jarak 10 km atau bagiannya (dibulatkan ke atas). Contoh: 1–10 km Rp1.000, 11–20 km Rp2.000. Jangkauan maksimal 100 km.',
                'citations' => [],
                'mode' => 'store',
            ]);
        }

        try {
            // Model lokal bisa memerlukan waktu untuk pemuatan awal dan inferensi di CPU.
            if (function_exists('set_time_limit')) {
                set_time_limit(180);
            }

            if (config('ai.driver') !== 'ollama') {
                throw new \RuntimeException('Driver AI tidak didukung.');
            }

            $response = Http::connectTimeout(3)
                ->timeout(config('ai.timeout', 90))
                ->acceptJson()
                ->asJson()
                ->post(rtrim(config('ai.ollama_url'), '/').'/api/chat', [
                    'model' => config('ai._model'),
                    'messages' => [
                        ['role' => 'system', 'content' => $instructions],
                        ...array_map(fn (array $message) => [
                            'role' => $message['role'],
                            'content' => $message['content'],
                        ], $messages),
                    ],
                    'stream' => false,
                    'keep_alive' => '5m',
                    'options' => ['num_predict' => 256, 'temperature' => 0.3],
                ]);

            if (! $response->successful()) {
                Log::warning('Chatbot AI provider returned an error.', ['status' => $response->status()]);
                return response()->json([
                    'reply' => $this->fallbackReply($question, $products, true),
                    'mode' => 'help',
                ]);
            }

            $answer = trim((string) $response->json('message.content', ''));

            if ($answer === '') {
                throw new \RuntimeException('Respons AI tidak berisi teks.');
            }

            return response()->json(['reply' => $answer, 'citations' => [], 'mode' => 'ai']);
        } catch (\Throwable $exception) {
            Log::warning('Chatbot AI request failed.', ['exception' => $exception::class]);

            return response()->json([
                'reply' => $this->fallbackReply($question, $products, true),
                'mode' => 'help',
            ]);
        }
    }

    private function fallbackReply(string $question, $products, bool $aiUnavailable = false): string
    {
        $prefix = $aiUnavailable ? "Asisten AI belum menghasilkan jawaban. Berikut bantuan yang tersedia saat ini:\n\n" : '';
        $normalized = mb_strtolower($question);
        $isStoreQuestion = preg_match('/produk|rekomendasi|harga|stok|beli|pesan|cari|tersedia|ongkir|pengiriman|checkout|keranjang|pesanan/i', $normalized);

        if ($aiUnavailable && ! $isStoreQuestion && preg_match('/kucing|kitten|anak kucing|makan|nutrisi|pakan|minum|vaksin|sakit|gejala|perawatan|perilaku|obat|diare|muntah|steril|hamil|pasir|mandi|rontok/i', $normalized)) {
            return $prefix.'Saya belum bisa menjawab pertanyaan ini dengan AI saat ini. Untuk keluhan kesehatan kucing, sebaiknya konsultasikan dengan dokter hewan.';
        }

        if (preg_match('/ongkir|ongkos kirim|pengiriman|jarak/i', $normalized)) {
            return $prefix.'Ongkir MIONG Rp1.000 untuk setiap rentang jarak 10 km (dibulatkan ke atas), dihitung dari pin tujuan pada checkout. Jangkauan pengiriman maksimal 100 km.';
        }

        if (preg_match('/wa|whatsapp|kontak|owner|pemilik/i', $normalized)) {
            return $prefix.'Hubungi MIONG melalui WhatsApp di '.config('payment.whatsapp_phone').': '.config('payment.whatsapp_url');
        }

        $terms = collect(preg_split('/[^\pL\pN]+/u', $normalized))
            ->reject(fn ($term) => in_array($term, ['kucing', 'kitten', 'makanan', 'produk', 'tolong', 'berapa', 'yang', 'untuk', 'dari', 'dengan', 'apa', 'saya'], true))
            ->filter(fn ($term) => mb_strlen($term) >= 3)
            ->unique()
            ->values();
        $matches = $products->filter(function (Product $product) use ($terms) {
            $name = mb_strtolower($product->name.' '.$product->category?->name);
            return $terms->contains(fn ($term) => str_contains($name, $term));
        })->take(5);

        if ($matches->isNotEmpty()) {
            $list = $matches->map(fn (Product $product) => '• '.$product->name.' — Rp '.number_format((float) $product->price, 0, ',', '.').($product->stock > 0 ? ' (tersedia)' : ' (stok habis)'))->implode("\n");
            return $prefix."Saya menemukan produk ini di katalog:\n".$list."\n\nLihat detail dan pesan melalui halaman Produk.";
        }

        if (preg_match('/produk|rekomendasi|perlengkapan|mainan|pasir|harga|stok/i', $normalized)) {
            $available = $products->where('stock', '>', 0)->take(5);
            if ($available->isNotEmpty()) {
                $list = $available->map(fn (Product $product) => '• '.$product->name.' — Rp '.number_format((float) $product->price, 0, ',', '.'))->implode("\n");
                return $prefix."Berikut beberapa produk kucing yang tersedia:\n".$list."\n\nLihat detail dan pesan melalui halaman Produk.";
            }
        }

        return $prefix.'Saya asisten MIONG. Saya bisa membantu mencari makanan, perlengkapan, mainan, dan kebutuhan kucing lain yang tersedia di katalog, menjelaskan ongkir, atau mengarahkan Anda ke checkout. Coba sebutkan nama produk atau kategori yang dicari.';
    }
}
