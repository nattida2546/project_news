<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\News;
use App\Models\Notification;
use App\Models\ScheduledEmail;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\NewsMail;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // 📅 1. แจ้งเตือน "กิจกรรมที่จะเริ่มพรุ่งนี้" เวลา 08:00 น.
        $schedule->call(function () {
            $tomorrow = Carbon::now('Asia/Bangkok')->addDay()->toDateString();

            News::where('category', 'กิจกรรม')
                ->whereDate('event_start_date', $tomorrow)
                ->chunkById(200, function ($events) use ($tomorrow) {
                    foreach ($events as $event) {
                        $start = Carbon::parse($event->event_start_date);
                        $title = 'กิจกรรมใกล้ถึง: ' . $event->title;
                        $message = 'กิจกรรมจะเริ่มในวันที่ ' . $start->format('d/m/Y');
                        $link = route('public.news.show', $event->id);

                        // ✅ ป้องกันซ้ำ
                        Notification::firstOrCreate(
                            [
                                'link' => $link,
                                'title' => $title,
                                'send_on' => $tomorrow,
                            ],
                            ['message' => $message]
                        );

                        // ✅ ส่ง Push Notification
                        try {
                            Http::post(url('/api/push/broadcast'), [
                                'title' => '📅 แจ้งเตือนกิจกรรมพรุ่งนี้',
                                'body'  => $event->title . ' - เริ่ม ' . $start->format('d/m/Y'),
                                'url'   => $link,
                            ]);
                        } catch (\Throwable $e) {
                            Log::error('Push failed: ' . $e->getMessage(), ['event_id' => $event->id]);
                        }

                        // ✅ ส่งอีเมลแจ้งเตือนกิจกรรม
                        try {
                            $students = Student::where('is_active', true)->get();
                            $teachers = Teacher::where('is_active', true)->get();

                            $recipients = collect()
                                ->merge($students->pluck('email'))
                                ->merge($teachers->pluck('email'))
                                ->unique()
                                ->filter();

                            foreach ($recipients as $email) {
                                Mail::to($email)->send(new NewsMail(
                                    '📅 กิจกรรมเริ่มพรุ่งนี้: ' . $event->title,
                                    strip_tags($event->content),
                                    $link
                                ));
                            }
                        } catch (\Throwable $e) {
                            Log::error('Email send failed: ' . $e->getMessage(), ['event_id' => $event->id]);
                        }
                    }
                });
        })->dailyAt('08:00')->timezone('Asia/Bangkok')->withoutOverlapping();


        // 💌 2. ส่งอีเมลเตือน “ข่าวทุนใกล้หมดเขต” (ก่อนหมด 1 วัน)
        $schedule->call(function () {
            $now = Carbon::now('Asia/Bangkok');
            $emails = ScheduledEmail::where('sent', false)
                ->where('send_at', '<=', $now)
                ->get();

            foreach ($emails as $email) {
                try {
                    $news = $email->news;
                    if ($news) {
                        Mail::to('student@example.com')->send(new NewsMail(
                            $email->subject,
                            $email->content,
                            route('public.news.show', $news->id)
                        ));
                        $email->update(['sent' => true]);
                    }
                } catch (\Throwable $e) {
                    Log::error('Scheduled email failed: ' . $e->getMessage(), ['email_id' => $email->id]);
                }
            }
        })->hourly()->timezone('Asia/Bangkok');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
