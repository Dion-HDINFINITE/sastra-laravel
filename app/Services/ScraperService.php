<?php
// app/Services/ScraperService.php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class ScraperService
{
    public function searchExternal($term, $source)
    {
        try {
            switch($source) {
                case 'sanskrit_lexicon':
                    return $this->scrapeSanskritLexicon($term);
                case 'learnsanskrit':
                    return $this->scrapeLearnSanskrit($term);
                case 'sealang_lib':
                    return $this->scrapeSealangLibrary($term);
                case 'sealang_ojed':
                    return $this->scrapeSealangOJED($term);
                default:
                    return [];
            }
        } catch (\Exception $e) {
            return ['Error: ' . $e->getMessage()];
        }
    }

    private function scrapeSanskritLexicon($term)
    {
        $url = "https://sanskrit-lexicon.uni-koeln.de/simple/index.php";
        
        try {
            // Kirim POST request dengan data form
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept' => 'text/html,application/xhtml+xml',
                ])
                ->asForm()
                ->post($url, [
                    'citation' => $term,
                    'dict' => 'mw',
                    'input' => 'HK',
                    'output' => 'Devanagari',
                    'accent' => 'no'
                ]);

            if ($response->successful()) {
                $html = $response->body();
                
                $results = [];
                
                // Hapus semua tag <style> dan <script>
                $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
                $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
                
                // Ambil konten dari tag <pre> (Sanskrit Lexicon pakai ini)
                preg_match_all('/<pre[^>]*>(.*?)<\/pre>/is', $html, $preMatches);
                if(!empty($preMatches[1])) {
                    foreach($preMatches[1] as $pre) {
                        $text = strip_tags($pre);
                        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $text = preg_replace('/\s+/', ' ', trim($text));
                        if(strlen($text) > 10) {
                            $results[] = $text;
                        }
                    }
                }
                
                // Jika tidak ada <pre>, coba ambil dari body
                if(empty($results)) {
                    preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $bodyMatches);
                    if(isset($bodyMatches[1])) {
                        $bodyText = strip_tags($bodyMatches[1]);
                        $bodyText = html_entity_decode($bodyText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $bodyText = preg_replace('/\s+/', ' ', trim($bodyText));
                        
                        // Filter out CSS/JS code
                        if(!preg_match('/color:|font-family:|background-color:|@font-face/i', $bodyText)) {
                            if(strlen($bodyText) > 50) {
                                $results[] = substr($bodyText, 0, 600) . '...';
                            }
                        }
                    }
                }

                return !empty($results) ? $results : [
                    "📚 Sanskrit Lexicon",
                    "Pencarian untuk: '$term'",
                    "",
                    "⚠️ Tidak ada hasil atau website sedang bermasalah.",
                    "Silakan coba:",
                    "🔗 https://sanskrit-lexicon.uni-koeln.de/simple/",
                ];
            }

            return ["❌ Gagal mengakses Sanskrit Lexicon"];
            
        } catch(\Exception $e) {
            return [
                "❌ Error Sanskrit Lexicon",
                "Silakan coba langsung di: https://sanskrit-lexicon.uni-koeln.de/simple/"
            ];
        }
    }

    private function scrapeLearnSanskrit($term)
    {
        $url = "https://www.learnsanskrit.cc/translate?search=" . urlencode($term) . "&dir=se";
        
        try {
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ])
                ->get($url);

            if ($response->successful()) {
                $html = $response->body();
                
                // Hapus style dan script tags
                $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
                $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
                
                $results = [];
                
                // Cari div dengan class result, definition, atau word-entry
                preg_match_all('/<div[^>]*class="[^"]*(?:result|definition|word-entry|translation)[^"]*"[^>]*>(.*?)<\/div>/is', $html, $matches);
                
                if(!empty($matches[1])) {
                    foreach($matches[1] as $match) {
                        $text = strip_tags($match);
                        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $text = preg_replace('/\s+/', ' ', trim($text));
                        if(strlen($text) > 5 && !preg_match('/^(Search|Translate|Menu)/i', $text)) {
                            $results[] = substr($text, 0, 300);
                        }
                    }
                }
                
                // Jika masih kosong, cari di <p> atau <span>
                if(empty($results)) {
                    preg_match_all('/<(?:p|span)[^>]*>(.*?)<\/(?:p|span)>/is', $html, $pMatches);
                    if(!empty($pMatches[1])) {
                        foreach($pMatches[1] as $p) {
                            $text = strip_tags($p);
                            $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                            $text = preg_replace('/\s+/', ' ', trim($text));
                            if(strlen($text) > 10 && !preg_match('/^(Search|Translate|Menu|Cookie|Privacy)/i', $text)) {
                                $results[] = substr($text, 0, 300);
                                if(count($results) >= 3) break;
                            }
                        }
                    }
                }

                return !empty($results) ? array_slice($results, 0, 5) : [
                    "📚 Learn Sanskrit",
                    "Pencarian untuk: '$term'",
                    "",
                    "⚠️ Tidak ada hasil ditemukan.",
                    "Silakan coba di:",
                    "🔗 https://www.learnsanskrit.cc/translate?search=" . urlencode($term)
                ];
            }

            return ["❌ Gagal mengakses Learn Sanskrit"];
            
        } catch(\Exception $e) {
            return ["❌ Error: Tidak dapat terhubung ke Learn Sanskrit"];
        }
    }

    private function scrapeSealangLibrary($term)
    {
        // SEAlang Library kompleks dan butuh login
        return [
            "📚 SEAlang Library",
            "Pencarian untuk: '$term'",
            "",
            "⚠️ Catatan: Website ini membutuhkan akses khusus dan session.",
            "Silakan kunjungi langsung:",
            "🔗 http://sealang.net/library/",
            "",
            "SEAlang Library menyediakan kamus dan sumber bahasa Asia Tenggara."
        ];
    }

    private function scrapeSealangOJED($term)
    {
        $url = "http://sealang.net/ojed/search.pl?word=" . urlencode($term);
        
        try {
            $response = Http::timeout(15)
                ->withOptions(['verify' => false]) // Kadang SSL bermasalah
                ->get($url);

            if ($response->successful()) {
                $html = $response->body();
                
                $results = [];
                
                // Cari dalam tag <pre> (biasa dipakai OJED)
                preg_match_all('/<pre[^>]*>(.*?)<\/pre>/is', $html, $matches);
                
                if(!empty($matches[1])) {
                    foreach($matches[1] as $match) {
                        $text = strip_tags($match);
                        $text = trim($text);
                        if(strlen($text) > 10) {
                            $results[] = $text;
                        }
                    }
                }
                
                // Cari div dengan class entry
                if(empty($results)) {
                    preg_match_all('/<div[^>]*class="[^"]*entry[^"]*"[^>]*>(.*?)<\/div>/is', $html, $matches);
                    if(!empty($matches[1])) {
                        foreach($matches[1] as $match) {
                            $text = strip_tags($match);
                            $text = preg_replace('/\s+/', ' ', trim($text));
                            if(strlen($text) > 10) {
                                $results[] = $text;
                            }
                        }
                    }
                }

                return !empty($results) ? array_slice($results, 0, 5) : ["Kata '$term' tidak ditemukan di OJED"];
            }

            return ["Gagal mengakses SEAlang OJED (Status: " . $response->status() . ")"];
            
        } catch(\Exception $e) {
            return ["Error OJED: " . $e->getMessage()];
        }
    }
}