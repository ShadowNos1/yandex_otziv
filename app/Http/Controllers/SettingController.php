<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Setting;
use App\Services\YandexParser;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index()
    {
        return Inertia::render('Settings/Index', [
            'yandex_url' => Setting::where('key', 'yandex_url')->value('value')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);

        Setting::updateOrCreate(['key' => 'yandex_url'], ['value' => $request->url]);
        Review::truncate();

        return back()->with('message', 'Настройки сохранены. Теперь обновите данные в Дашборде.');
    }

    /**
     * Метод для синхронизации, вызываемый кнопкой из Dashboard
     */
    public function sync(YandexParser $parser)
{
    $result = $parser->parse();

    return redirect()->back()->with('message', $result);
}
}