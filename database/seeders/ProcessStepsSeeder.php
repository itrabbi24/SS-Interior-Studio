<?php

namespace Database\Seeders;

use App\Models\Sample;
use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

/**
 * Client request 2026-12-09 — safe to run on live:
 *   php artisan migrate --force && php artisan db:seed --class=ProcessStepsSeeder --force
 * - Replaces the old 4-step home process (Listen/Draw/Build/Hand over) with the 6 client steps (+ Bangla).
 *   A process the client already edited is left alone.
 * - Creates the work-sample room list (residential + office) and material list once, without photos:
 *   the public pages only show rows that have photos, so the client just uploads pictures in Admin → Samples.
 */
class ProcessStepsSeeder extends Seeder
{
    public const BN = [
        'process_title' => 'আমাদের কাজের *ধাপ*',
        'process_intro' => 'আমাদের ইন্টেরিয়র ডিজাইনের কাজকে আমরা ৬টি ধাপে সাজিয়েছি — প্রথম সাক্ষাৎ থেকে হস্তান্তর-পরবর্তী সেবা পর্যন্ত প্রতিটি প্রজেক্টে আমরা এই ধাপগুলোই অনুসরণ করি।',
        'process' => [
            ['title' => 'প্রথম সাক্ষাৎ', 'text' => "পরিচয়, পরামর্শ ও প্রশ্নোত্তর।\nআপনার প্রয়োজন ও উদ্দেশ্য আমরা স্পষ্টভাবে বুঝে নিই।"],
            ['title' => 'প্রাথমিক ধাপ', 'text' => "জায়গার মাপ নেওয়া ও বিশ্লেষণ।\nএই সময়ে কার্যকর সমাধান নিয়ে আলোচনা হয় এবং ডিজাইনে কী কী থাকবে তা ঠিক করা হয়।"],
            ['title' => 'ডিজাইন প্রস্তাব', 'text' => '২ডি ডিজাইন — পরিবেশ অনুযায়ী পরামর্শ, লাইটিং সমাধান ও চূড়ান্ত লেআউটের উন্নয়নসহ। গুরুত্বপূর্ণ জায়গার ৩ডি রেন্ডারিং দেখে নতুন স্পেসের আসল অনুভূতি পাবেন। প্রেজেন্টেশনে থাকে স্যাম্পল বোর্ড ও আনুমানিক বাজেটসহ ব্যক্তিগত ডিজাইন প্রস্তাব।'],
            ['title' => 'পরিকল্পনা ধাপ', 'text' => 'প্রজেক্ট বাস্তবায়নের কোটেশন এবং বিস্তারিত ওয়ার্কিং ড্রয়িং — প্রয়োজন অনুযায়ী আর্কিটেকচারাল, স্ট্রাকচারাল, ইলেকট্রিক্যাল, প্লাম্বিং ও ফায়ার ডিজাইন।'],
            ['title' => 'নির্মাণ', 'text' => 'মালামাল সংগ্রহ ও সরবরাহ, কর্মী ও সুপারভাইজার টিম গঠন। নির্মাণের প্রতিটি ধাপ তদারকি করা হয় এবং আপনাকে সবসময় আপডেট রাখা হয়।'],
            ['title' => 'হস্তান্তর ও বিক্রয়োত্তর সেবা', 'text' => 'সম্পূর্ণ সাজানো প্রজেক্ট ১০০% সন্তুষ্টির সাথে হস্তান্তর। নির্দিষ্ট সময় পর্যন্ত ফ্রি সার্ভিস এবং খরচ-অনুযায়ী দীর্ঘমেয়াদি সার্ভিস।'],
        ],
    ];

    /** [group, English, Bangla] — rooms from the client's list. */
    public const SAMPLES = [
        ['residential', 'Kitchen Cabinet', 'কিচেন কেবিনেট'],
        ['residential', 'TV Unit', 'টিভি ইউনিট'],
        ['residential', 'Bedroom', 'বেডরুম'],
        ['residential', 'Dining Room', 'ডাইনিং রুম'],
        ['residential', 'Washroom', 'ওয়াশরুম'],
        ['residential', 'Balcony', 'বারান্দা'],
        ['residential', 'Roof / Terrace', 'ছাদ / টেরেস'],
        ['office', 'Reception', 'রিসেপশন'],
        ['office', 'Boss Room', 'বস রুম'],
        ['office', 'Director Room', 'ডিরেক্টর রুম'],
        ['office', 'Accounts Room', 'অ্যাকাউন্টস রুম'],
        ['office', 'Workstation Area', 'ওয়ার্কস্টেশন এরিয়া'],
        ['office', 'Pantry Area', 'প্যান্ট্রি এরিয়া'],
        ['office', 'Entertaining Area', 'এন্টারটেইনিং এরিয়া'],
        ['office', 'Prayer Space', 'নামাজের জায়গা'],
        ['material', 'Laminate Board', 'ল্যামিনেট বোর্ড'],
        ['material', 'Wood Veneer', 'উড ভিনিয়ার'],
        ['material', 'Tiles & Stone', 'টাইলস ও পাথর'],
        ['material', 'Paint & Wall Finish', 'রং ও ওয়াল ফিনিশ'],
        ['material', 'Fabric & Upholstery', 'ফ্যাব্রিক ও আপহোলস্ট্রি'],
        ['material', 'Hardware & Fittings', 'হার্ডওয়্যার ও ফিটিংস'],
        ['material', 'Lighting', 'লাইটিং'],
    ];

    public function run(): void
    {
        $home = Setting::where('key', 'home')->value('value');
        $titles = array_column($home['process'] ?? [], 'title');
        $old = $home === null || ! isset($home['process']) || $titles === ['Listen', 'Draw', 'Build', 'Hand over'];
        if ($old) {
            $d = SiteSettings::defaults()['home'];
            SiteSettings::put('home', ['process_title' => $d['process_title'], 'process_intro' => $d['process_intro'], 'process' => $d['process']]);

            $tr = SiteSettings::translations();
            $tr['bn']['home'] = array_merge($tr['bn']['home'] ?? [], self::BN);
            SiteSettings::putTranslations('bn', $tr['bn']);
            $this->command?->info('Home process replaced with the 6-step version.');
        } else {
            $this->command?->warn('Home process was customised — left unchanged.');
        }

        if (! Sample::exists()) {
            foreach (self::SAMPLES as $i => [$group, $en, $bn]) {
                Sample::create(['group' => $group, 'title' => $en, 'sort_order' => $i + 1, 'is_active' => true, 'translations' => ['bn' => ['title' => $bn]]]);
            }
            $this->command?->info(count(self::SAMPLES).' sample rows created (add photos in Admin → Samples).');
        }
    }
}
