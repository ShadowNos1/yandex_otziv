<?php

namespace App\Services;

use App\Models\Review;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class YandexParser
{
      public function parse()
      {
            $targetUrl = Setting::where('key', 'yandex_url')->value('value');

            if (!$targetUrl) {
                  return "Ошибка: Ссылка не задана в настройках.";
            }

            return $this->parseViaBrowserless($targetUrl);
      }

      private function parseViaBrowserless($targetUrl)
      {
            $token = '2Tz2HCNPQqVAPDmd8aad80e5b78c01ed921ef7f622ecbd9a6';
             
            $response = Http::post("https://production-sfo.browserless.io/content?token={$token}&stealth", [
                  'url' => $targetUrl,
                  'gotoOptions' => [
                        'waitUntil' => 'networkidle2',
                        'timeout' => 30000
                  ]
            ]);

            if ($response->successful()) {
                  return $this->extractAndSave($response->body());
            }

            return "Ошибка Browserless: " . $response->status();
      }

      private function extractAndSave($html)
      {
            preg_match_all('/<span class=" spoiler-view__text-container">(.*?)<\/span>/s', $html, $texts);
            preg_match_all('/<span[^>]*class="[^"]*business-review-view__author-name[^"]*"[^>]*>(.*?)<\/span>/i', $html, $authors);

            $count = 0;
            if (!empty($texts[1])) {
                  foreach ($texts[1] as $index => $text) {
                        $cleanText = trim(strip_tags($text));
                        $author = trim(strip_tags($authors[1][$index] ?? 'Клиент'));

                        if (mb_strlen($cleanText) < 10) continue;

                        Review::updateOrCreate(
                              ['review_id' => md5($author . $cleanText)],
                              [
                                    'author_name' => $author,  
                                    'rating' => 5,  
                                    'text' => $cleanText,  
                                    'published_at' => now()
                              ]
                        );
                        $count++;
                  }
            }

            if ($count > 0) {
                  return "Синхронизация выполнена успешно. Добавлено/обновлено: $count";
            }

            return "Отзывы не найдены. Попробуйте обновить страницу Яндекса вручную в соседнем окне.";
      }
}
