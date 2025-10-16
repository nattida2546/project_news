<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\News;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class SendEventReminder extends Command
{
    /**
     * ชื่อคำสั่ง artisan
     */
    protected $signature = 'events:remind';

    /**
     * คำอธิบายคำสั่ง
     */
    protected $description = 'ส่งแจ้งเตือนกิจกรรมล่วงหน้า 1 วัน';

    /**
     * การทำงานหลักของคำสั่ง
     */
    public function handle()
    {
        $tomorrow = Carbon::tomorrow()->toDateString();

        // 🔍 ดึงข่าวกิจกรรมที่มีวันเริ่มเป็น "พรุ่งนี้"
        $events = News::where('category', 'กิจกรรม')
            ->whereDate('event_start_date', $tomorrow)
            ->get();

        if ($events->isEmpty()) {
            $this->info('ไม่มีงานกิจกรรมที่ต้องแจ้งเตือนในวันพรุ่งนี้');
            return Command::SUCCESS;
        }

        foreach ($events as $event) {
            try {
                Http::post(url('/api/push/broadcast'), [
                    'title' => '📅 แจ้งเตือนกิจกรรมพรุ่งนี้',
                    'body'  => $event->title . ' - เริ่มวันที่ ' . Carbon::parse($event->event_start_date)->format('d/m/Y'),
                    'url'   => route('public.news.show', $event->id),
                ]);

                $this->info('ส่งแจ้งเตือนสำหรับกิจกรรม: ' . $event->title);
            } catch (\Exception $e) {
                \Log::error('❌ Event reminder failed: ' . $e->getMessage());
            }
        }

        return Command::SUCCESS;
    }
}
