<?php

namespace App\Console\Commands\advert;

use CURLFile;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use TelegramBot\Api\BotApi;

use App\Models\Ads;

use App\Helpers\TelegramHelper;


#[Signature('app:create-ads-telegram29-region')]
#[Description('Публикует список обьявлений Архангельской области области')]
class CreateAdsTelegram29Region extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $proxy_env = env('SERVER_PROXY');
        $proxy_password_env = env('PROXY_PASSWORD');
        $telegram = new TelegramHelper();
        $chatId = '-1003933414142';
        //$chatId = '-414528593';

        $objects = Ads::where('is_published', false)->where('region', 29)
            ->orderBy('created_at', 'desc')
            ->take(5)->get();

        $imgUrls = [];
        foreach ($objects as $ad) {
            $images = $ad->images;

            $firstImage = $images[0] ?? null;

            $imgUrls[] = $firstImage;
        }
        // Картинка первого объявления
        $firstImages = $objects->first()->images;
        $photo = $firstImages[0] ?? null;

        //foreach ($firstImages as $item_image) {
        //    //$media->addItem(new InputMediaPhoto($item_image, $messageText, 'HTML'));
        //    $imgUrls[] = $item_image;
        //}
        // Формируем текст
        $message = "🚗 Подборка объявлений\n\n";

        foreach ($objects as $index => $ad) {
            $message .= "🚙 {$ad->title}\n";

            if ($ad->price) {
                $message .= "💰 " . number_format($ad->price, 0, ',', ' ') . " ₽\n";
            }

            if ($ad->city) {
                $message .= "📍 {$ad->city}\n";
            }
            if ($ad->mileage) {
                $message .= "🛣️ Пробег: {$ad->mileage}\n";
            }
            if ($ad->url) {
                $message .= "🔗 <a href='{$ad->url}'>Ссылка на объявление</a>\n";
            }
            if ($ad->parsed_at) {
                $message .= "📅 Дата публикаций: {$ad->parsed_at}\n\n";
            }
            $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";
            
            $ad->is_published = true;
            $ad->save();
        }

        $message .= "\n🔥<a href='https://t.me/car_up300_arh'>Автомобили до 300 (29 Reg)</a>";

        $telegram->sendPhotos($chatId, $imgUrls, $message, 'HTML');
    }
}
