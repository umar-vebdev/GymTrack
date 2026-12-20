<?php

declare(strict_types=1);

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = CarbonImmutable::now('UTC');
        $tjsId = (int) (DB::table('currencies')->where('code', 'TJS')->value('id') ?? 1);
        $planId = DB::table('billing_plans')->value('id');

        // 1. Test users (client + reviewers + owners)
        $rustamId = $this->upsertUser(
            email: 'rustam.saidov@mail.tj',
            name: 'Рустам Саидов',
            phone: '+992901124567',
            password: 'password123',
            birthDate: '1998-05-14',
            now: $now,
        );
        $farhodId = $this->upsertUser(
            email: 'farhod@mail.tj',
            name: 'Фарход Мирзоев',
            phone: '+992902223344',
            password: 'password123',
            birthDate: '1995-03-20',
            now: $now,
        );
        $dilnozaId = $this->upsertUser(
            email: 'dilnoza@mail.tj',
            name: 'Дилноза Сафарова',
            phone: '+992935556677',
            password: 'password123',
            birthDate: '1997-08-11',
            now: $now,
        );

        $gymsSpec = [
            [
                'owner_email' => 'owner.titan@ugym.tj',
                'owner_name' => 'Алишер Каримов',
                'owner_phone' => '+992904001818',
                'company_name' => 'Titan Fitness Group',
                'gym_name' => 'Titan Fitness',
                'district' => 'Центр',
                'address' => 'ул. Бухоро 18',
                'lat' => 38.5737,
                'lng' => 68.7864,
                'phone' => '+992 90 400 18 18',
                'description' => 'Флагманский тренажёрный зал в центре Душанбе с оборудованием Hammer Strength, сауной и залами групповых программ.',
                'hours' => ['mon_sun' => '07:00–23:00'],
                'amenities' => ['Сауна', 'Душ', 'Парковка', 'Кондиционер', 'Групповые'],
                'tariffs' => [
                    [
                        'name' => 'Безлимит · 1 месяц',
                        'kind' => 'unlimited',
                        'start_mode' => 'first_visit',
                        'price_minor' => 35000,
                        'visits_count' => null,
                        'duration_days' => 30,
                        'validity_days' => null,
                        'daily_limit' => 2,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 7,
                        'freeze_max_times' => 1,
                    ],
                    [
                        'name' => 'Дневной · 12 визитов',
                        'kind' => 'visits',
                        'start_mode' => 'on_sale',
                        'price_minor' => 24000,
                        'visits_count' => 12,
                        'duration_days' => null,
                        'validity_days' => 45,
                        'daily_limit' => 1,
                        'time_from_minute' => 420,
                        'time_to_minute' => 960,
                        'freeze_max_days' => 0,
                        'freeze_max_times' => 0,
                    ],
                    [
                        'name' => 'Безлимит · 3 месяца',
                        'kind' => 'unlimited',
                        'start_mode' => 'first_visit',
                        'price_minor' => 90000,
                        'visits_count' => null,
                        'duration_days' => 90,
                        'validity_days' => null,
                        'daily_limit' => 2,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 14,
                        'freeze_max_times' => 2,
                    ],
                ],
                'products' => [
                    ['name' => 'Вода без газа 0.5л', 'price_minor' => 500, 'stock' => 80],
                    ['name' => 'Протеиновый коктейль Whey', 'price_minor' => 2500, 'stock' => 35],
                    ['name' => 'Изотоник BCAA 500мл', 'price_minor' => 1800, 'stock' => 40],
                    ['name' => 'Полотенце (аренда)', 'price_minor' => 1000, 'stock' => 50],
                ],
                'trainers' => [
                    ['name' => 'Зарина Рахимова', 'bio' => 'Сертифицированный тренер по функциональному тренингу и стретчингу.', 'classes' => [
                        ['title' => 'Функциональный тренинг', 'hour' => 18, 'minute' => 30, 'duration' => 60, 'capacity' => 16],
                        ['title' => 'Стретчинг и мобильность', 'hour' => 20, 'minute' => 0, 'duration' => 50, 'capacity' => 14],
                    ]],
                    ['name' => 'Фарход Мирзоев', 'bio' => 'Мастер спорта, специалист по силовым программам.', 'classes' => [
                        ['title' => 'Силовая выносливость', 'hour' => 9, 'minute' => 0, 'duration' => 60, 'capacity' => 12],
                    ]],
                ],
                'reviews' => [
                    ['user_id' => $farhodId, 'rating' => 5, 'comment' => 'Чистые раздевалки, новые тренажёры Hammer Strength и быстрый вход по QR-коду.'],
                    ['user_id' => $dilnozaId, 'rating' => 5, 'comment' => 'Удобное расположение в центре и отличные групповые занятия по вечерам.'],
                ],
            ],
            [
                'owner_email' => 'owner.olimp@ugym.tj',
                'owner_name' => 'Сомон Раджабов',
                'owner_phone' => '+992935509292',
                'company_name' => 'Олимп Парк Фитнес',
                'gym_name' => 'Олимп Парк',
                'district' => 'Сино',
                'address' => 'пр. И. Сомони 92',
                'lat' => 38.5801,
                'lng' => 68.7492,
                'phone' => '+992 93 550 92 92',
                'description' => 'Просторный фитнес-клуб с панорамной кардио-зоной, финской сауной и студией пилатеса.',
                'hours' => ['mon_sun' => '06:30–22:30'],
                'amenities' => ['Кардио-зал', 'Сауна', 'Пилатес', 'Душ', 'Групповые'],
                'tariffs' => [
                    [
                        'name' => 'Пакет · 12 занятий',
                        'kind' => 'visits',
                        'start_mode' => 'on_sale',
                        'price_minor' => 24000,
                        'visits_count' => 12,
                        'duration_days' => null,
                        'validity_days' => 45,
                        'daily_limit' => 1,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 5,
                        'freeze_max_times' => 1,
                    ],
                    [
                        'name' => 'Безлимит + Сауна',
                        'kind' => 'unlimited',
                        'start_mode' => 'first_visit',
                        'price_minor' => 39000,
                        'visits_count' => null,
                        'duration_days' => 30,
                        'validity_days' => null,
                        'daily_limit' => 2,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 7,
                        'freeze_max_times' => 1,
                    ],
                ],
                'products' => [
                    ['name' => 'Батончик протеиновый', 'price_minor' => 1500, 'stock' => 45],
                    ['name' => 'Вода минеральная 0.5л', 'price_minor' => 600, 'stock' => 60],
                    ['name' => 'Напиток L-Carnitine', 'price_minor' => 2200, 'stock' => 25],
                ],
                'trainers' => [
                    ['name' => 'Зарина Каримова', 'bio' => 'Инструктор по пилатесу и йоге с опытом 6 лет.', 'classes' => [
                        ['title' => 'Пилатес и мобильность', 'hour' => 19, 'minute' => 30, 'duration' => 60, 'capacity' => 15],
                        ['title' => 'Утренняя йога Flow', 'hour' => 8, 'minute' => 0, 'duration' => 60, 'capacity' => 12],
                    ]],
                ],
                'reviews' => [
                    ['user_id' => $dilnozaId, 'rating' => 5, 'comment' => 'Много света, просторная кардио-зона и отличная сауна после тренировки.'],
                ],
            ],
            [
                'owner_email' => 'owner.atlet@ugym.tj',
                'owner_name' => 'Тимур Сафаров',
                'owner_phone' => '+992918004242',
                'company_name' => 'Атлет Кроссфит',
                'gym_name' => 'Атлет',
                'district' => 'И. Сомони',
                'address' => 'пр. Рудаки 42',
                'lat' => 38.5675,
                'lng' => 68.7915,
                'phone' => '+992 91 800 42 42',
                'description' => 'Клуб силовой подготовки и кроссфита с олимпийскими помостами и свободными весами.',
                'hours' => ['mon_sun' => '07:00–22:00'],
                'amenities' => ['Силовая зона', 'Душ', 'Парковка', 'Кроссфит'],
                'tariffs' => [
                    [
                        'name' => 'Кроссфит · 12 посещений',
                        'kind' => 'visits',
                        'start_mode' => 'on_sale',
                        'price_minor' => 28000,
                        'visits_count' => 12,
                        'duration_days' => null,
                        'validity_days' => 45,
                        'daily_limit' => 1,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 0,
                        'freeze_max_times' => 0,
                    ],
                    [
                        'name' => 'Разовое посещение',
                        'kind' => 'single',
                        'start_mode' => 'on_sale',
                        'price_minor' => 4000,
                        'visits_count' => 1,
                        'duration_days' => null,
                        'validity_days' => 7,
                        'daily_limit' => 1,
                        'time_from_minute' => null,
                        'time_to_minute' => null,
                        'freeze_max_days' => 0,
                        'freeze_max_times' => 0,
                    ],
                ],
                'products' => [
                    ['name' => 'Магнезия спортивная', 'price_minor' => 3500, 'stock' => 20],
                    ['name' => 'Шейкер uGym 700мл', 'price_minor' => 6500, 'stock' => 15],
                    ['name' => 'Вода 1л', 'price_minor' => 800, 'stock' => 50],
                ],
                'trainers' => [
                    ['name' => 'Тимур Сафаров', 'bio' => 'Тренер по кроссфиту и тяжёлой атлетике.', 'classes' => [
                        ['title' => 'Кроссфит WOD', 'hour' => 18, 'minute' => 0, 'duration' => 60, 'capacity' => 14],
                    ]],
                ],
                'reviews' => [
                    ['user_id' => $farhodId, 'rating' => 5, 'comment' => 'Лучшие помосты и гири в городе, отличная атмосфера!'],
                ],
            ],
        ];

        $seeded = [];

        foreach ($gymsSpec as $spec) {
            $ownerId = $this->upsertUser(
                email: $spec['owner_email'],
                name: $spec['owner_name'],
                phone: $spec['owner_phone'],
                password: 'password123',
                birthDate: '1990-01-15',
                now: $now,
            );

            $company = DB::table('companies')->where('name', $spec['company_name'])->first();
            if ($company === null) {
                $companyId = (int) DB::table('companies')->insertGetId([
                    'owner_id' => $ownerId,
                    'name' => $spec['company_name'],
                    'currency_id' => $tjsId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                DB::table('staff_members')->insert([
                    'user_id' => $ownerId,
                    'company_id' => $companyId,
                    'role' => 'owner',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                DB::table('billing_subscriptions')->insert([
                    'company_id' => $companyId,
                    'plan_id' => $planId,
                    'status' => 'active',
                    'starts_at' => $now->subDays(5),
                    'ends_at' => $now->addDays(90),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $companyId = (int) $company->id;
            }

            $gym = DB::table('gyms')->where('company_id', $companyId)->where('name', $spec['gym_name'])->first();
            if ($gym === null) {
                $gymId = (int) DB::table('gyms')->insertGetId([
                    'company_id' => $companyId,
                    'public_id' => (string) Str::ulid(),
                    'name' => $spec['gym_name'],
                    'address' => $spec['address'],
                    'qr_secret' => bin2hex(random_bytes(16)),
                    'timezone' => 'Asia/Dushanbe',
                    'geo_check_enabled' => false,
                    'geo_check_radius_meters' => 200,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $gymId = (int) $gym->id;
            }

            $profileExists = DB::table('companies_gym_profiles')->where('gym_id', $gymId)->exists();
            if (! $profileExists) {
                DB::table('companies_gym_profiles')->insert([
                    'company_id' => $companyId,
                    'gym_id' => $gymId,
                    'description' => $spec['description'],
                    'address' => $spec['address'],
                    'district' => $spec['district'],
                    'latitude' => $spec['lat'],
                    'longitude' => $spec['lng'],
                    'phone' => $spec['phone'],
                    'working_hours' => json_encode($spec['hours'], JSON_UNESCAPED_UNICODE),
                    'amenities' => json_encode($spec['amenities'], JSON_UNESCAPED_UNICODE),
                    'moderation_status' => 'approved',
                    'rejection_reason' => null,
                    'is_public' => true,
                    'published_at' => $now->subDays(3),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $tariffIds = [];
            foreach ($spec['tariffs'] as $tariff) {
                $existingType = DB::table('membership_types')
                    ->where('company_id', $companyId)
                    ->where('name', $tariff['name'])
                    ->first();
                if ($existingType === null) {
                    $tariffIds[] = (int) DB::table('membership_types')->insertGetId([
                        'company_id' => $companyId,
                        'public_id' => (string) Str::ulid(),
                        'name' => $tariff['name'],
                        'kind' => $tariff['kind'],
                        'start_mode' => $tariff['start_mode'],
                        'price_minor' => $tariff['price_minor'],
                        'currency' => 'TJS',
                        'visits_count' => $tariff['visits_count'],
                        'duration_days' => $tariff['duration_days'],
                        'validity_days' => $tariff['validity_days'],
                        'daily_limit' => $tariff['daily_limit'],
                        'time_from_minute' => $tariff['time_from_minute'],
                        'time_to_minute' => $tariff['time_to_minute'],
                        'freeze_max_days' => $tariff['freeze_max_days'],
                        'freeze_max_times' => $tariff['freeze_max_times'],
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $tariffIds[] = (int) $existingType->id;
                }
            }

            $productIds = [];
            foreach ($spec['products'] as $product) {
                $existingProd = DB::table('sales_products')
                    ->where('company_id', $companyId)
                    ->where('name', $product['name'])
                    ->first();
                if ($existingProd === null) {
                    $productIds[] = (int) DB::table('sales_products')->insertGetId([
                        'company_id' => $companyId,
                        'name' => $product['name'],
                        'price_minor' => $product['price_minor'],
                        'currency' => 'TJS',
                        'stock_quantity' => $product['stock'],
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $productIds[] = (int) $existingProd->id;
                }
            }

            $sessionIds = [];
            foreach ($spec['trainers'] as $trainerSpec) {
                $trainer = DB::table('trainers_profiles')
                    ->where('gym_id', $gymId)
                    ->where('name', $trainerSpec['name'])
                    ->first();
                if ($trainer === null) {
                    $trainerId = (int) DB::table('trainers_profiles')->insertGetId([
                        'public_id' => (string) Str::ulid(),
                        'company_id' => $companyId,
                        'gym_id' => $gymId,
                        'user_id' => null,
                        'name' => $trainerSpec['name'],
                        'bio' => $trainerSpec['bio'],
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                } else {
                    $trainerId = (int) $trainer->id;
                }

                foreach ($trainerSpec['classes'] as $cls) {
                    $tpl = DB::table('schedule_class_templates')
                        ->where('gym_id', $gymId)
                        ->where('title', $cls['title'])
                        ->first();
                    if ($tpl === null) {
                        $tplId = (int) DB::table('schedule_class_templates')->insertGetId([
                            'public_id' => (string) Str::ulid(),
                            'company_id' => $companyId,
                            'gym_id' => $gymId,
                            'trainer_id' => $trainerId,
                            'title' => $cls['title'],
                            'description' => null,
                            'weekday' => (int) $now->dayOfWeekIso,
                            'start_time_minute' => $cls['hour'] * 60 + $cls['minute'],
                            'duration_minutes' => $cls['duration'],
                            'capacity' => $cls['capacity'],
                            'is_active' => true,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    } else {
                        $tplId = (int) $tpl->id;
                    }

                    // Create upcoming sessions for next 5 days
                    for ($dayOffset = 1; $dayOffset <= 5; $dayOffset += 2) {
                        $startsAt = $now->addDays($dayOffset)->setTime($cls['hour'], $cls['minute'], 0);
                        $endsAt = $startsAt->addMinutes($cls['duration']);
                        $existingSession = DB::table('schedule_sessions')
                            ->where('template_id', $tplId)
                            ->where('starts_at', $startsAt)
                            ->first();
                        if ($existingSession === null) {
                            $sessionIds[] = (int) DB::table('schedule_sessions')->insertGetId([
                                'public_id' => (string) Str::ulid(),
                                'company_id' => $companyId,
                                'gym_id' => $gymId,
                                'template_id' => $tplId,
                                'trainer_id' => $trainerId,
                                'title' => $cls['title'],
                                'capacity' => $cls['capacity'],
                                'booked_count' => 2,
                                'starts_at' => $startsAt,
                                'ends_at' => $endsAt,
                                'status' => 'scheduled',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        } else {
                            $sessionIds[] = (int) $existingSession->id;
                        }
                    }
                }
            }

            foreach ($spec['reviews'] as $rev) {
                $exists = DB::table('companies_gym_reviews')
                    ->where('gym_id', $gymId)
                    ->where('user_id', $rev['user_id'])
                    ->exists();
                if (! $exists) {
                    DB::table('companies_gym_reviews')->insert([
                        'public_id' => (string) Str::ulid(),
                        'company_id' => $companyId,
                        'gym_id' => $gymId,
                        'user_id' => $rev['user_id'],
                        'rating' => $rev['rating'],
                        'comment' => $rev['comment'],
                        'created_at' => $now->subDays(2),
                        'updated_at' => $now->subDays(2),
                    ]);
                }
            }

            // Link Rustam as client in each company
            $client = DB::table('clients')
                ->where('company_id', $companyId)
                ->where('user_id', $rustamId)
                ->first();
            if ($client === null) {
                $clientId = (int) DB::table('clients')->insertGetId([
                    'company_id' => $companyId,
                    'user_id' => $rustamId,
                    'name' => 'Рустам Саидов',
                    'phone' => '+992901124567',
                    'email' => 'rustam.saidov@mail.tj',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $clientId = (int) $client->id;
            }

            $seeded[$spec['gym_name']] = [
                'owner_id' => $ownerId,
                'company_id' => $companyId,
                'gym_id' => $gymId,
                'client_id' => $clientId,
                'tariff_ids' => $tariffIds,
                'product_ids' => $productIds,
                'session_ids' => $sessionIds,
            ];
        }

        // 2. Active memberships for Rustam in Titan Fitness and Олимп Парк
        $titan = $seeded['Titan Fitness'];
        $olimp = $seeded['Олимп Парк'];
        $atlet = $seeded['Атлет'];

        $titanMembershipId = $this->ensureMembership(
            companyId: $titan['company_id'],
            clientId: $titan['client_id'],
            typeId: $titan['tariff_ids'][0],
            remainingVisits: null,
            startsAt: $now->subDays(16),
            endsAt: $now->addDays(14),
            now: $now,
        );
        $olimpMembershipId = $this->ensureMembership(
            companyId: $olimp['company_id'],
            clientId: $olimp['client_id'],
            typeId: $olimp['tariff_ids'][0],
            remainingVisits: 5,
            startsAt: $now->subDays(10),
            endsAt: $now->addDays(35),
            now: $now,
        );

        // 3. Pending membership request in Атлет
        if (! DB::table('sales_membership_requests')->where('user_id', $rustamId)->where('gym_id', $atlet['gym_id'])->exists()) {
            DB::table('sales_membership_requests')->insert([
                'company_id' => $atlet['company_id'],
                'gym_id' => $atlet['gym_id'],
                'user_id' => $rustamId,
                'client_id' => $atlet['client_id'],
                'membership_type_id' => $atlet['tariff_ids'][0],
                'status' => 'pending',
                'expires_at' => $now->addHours(24),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 4. Purchases (sales) in Titan Fitness
        if (! DB::table('sales_sales')->where('client_id', $titan['client_id'])->exists()) {
            $saleId1 = (int) DB::table('sales_sales')->insertGetId([
                'company_id' => $titan['company_id'],
                'client_id' => $titan['client_id'],
                'status' => 'completed',
                'payment_method' => 'cash',
                'total_minor' => 35000,
                'currency' => 'TJS',
                'accepted_by_user_id' => $titan['owner_id'],
                'paid_at' => $now->subDays(16),
                'created_at' => $now->subDays(16),
                'updated_at' => $now->subDays(16),
            ]);
            DB::table('sales_sale_items')->insert([
                'sale_id' => $saleId1,
                'product_id' => null,
                'membership_type_id' => $titan['tariff_ids'][0],
                'issued_membership_id' => $titanMembershipId,
                'name' => 'Безлимит · 1 месяц',
                'unit_price_minor' => 35000,
                'currency' => 'TJS',
                'quantity' => 1,
                'created_at' => $now->subDays(16),
                'updated_at' => $now->subDays(16),
            ]);

            $saleId2 = (int) DB::table('sales_sales')->insertGetId([
                'company_id' => $titan['company_id'],
                'client_id' => $titan['client_id'],
                'status' => 'completed',
                'payment_method' => 'card_terminal',
                'total_minor' => 3000,
                'currency' => 'TJS',
                'accepted_by_user_id' => $titan['owner_id'],
                'paid_at' => $now->subDays(2),
                'created_at' => $now->subDays(2),
                'updated_at' => $now->subDays(2),
            ]);
            DB::table('sales_sale_items')->insert([
                [
                    'sale_id' => $saleId2,
                    'product_id' => $titan['product_ids'][1],
                    'membership_type_id' => null,
                    'issued_membership_id' => null,
                    'name' => 'Протеиновый коктейль Whey',
                    'unit_price_minor' => 2500,
                    'currency' => 'TJS',
                    'quantity' => 1,
                    'created_at' => $now->subDays(2),
                    'updated_at' => $now->subDays(2),
                ],
                [
                    'sale_id' => $saleId2,
                    'product_id' => $titan['product_ids'][0],
                    'membership_type_id' => null,
                    'issued_membership_id' => null,
                    'name' => 'Вода без газа 0.5л',
                    'unit_price_minor' => 500,
                    'currency' => 'TJS',
                    'quantity' => 1,
                    'created_at' => $now->subDays(2),
                    'updated_at' => $now->subDays(2),
                ],
            ]);
        }

        // 5. Visits history
        if (! DB::table('visits_visits')->where('client_id', $titan['client_id'])->exists()) {
            DB::table('visits_visits')->insert([
                [
                    'company_id' => $titan['company_id'],
                    'gym_id' => $titan['gym_id'],
                    'client_id' => $titan['client_id'],
                    'membership_id' => $titanMembershipId,
                    'method' => 'qr',
                    'status' => 'completed',
                    'visited_at' => $now->subDays(2)->setTime(14, 5),
                    'visit_date' => $now->subDays(2)->toDateString(),
                    'daily_entry_number' => 1,
                    'device' => 'android',
                    'created_at' => $now->subDays(2),
                    'updated_at' => $now->subDays(2),
                ],
                [
                    'company_id' => $olimp['company_id'],
                    'gym_id' => $olimp['gym_id'],
                    'client_id' => $olimp['client_id'],
                    'membership_id' => $olimpMembershipId,
                    'method' => 'client_qr',
                    'status' => 'completed',
                    'visited_at' => $now->subDays(5)->setTime(8, 40),
                    'visit_date' => $now->subDays(5)->toDateString(),
                    'daily_entry_number' => 1,
                    'device' => 'android',
                    'created_at' => $now->subDays(5),
                    'updated_at' => $now->subDays(5),
                ],
            ]);
        }

        // 6. Upcoming class booking in Titan Fitness
        if (! empty($titan['session_ids']) && ! DB::table('schedule_bookings')->where('client_id', $titan['client_id'])->exists()) {
            DB::table('schedule_bookings')->insert([
                'public_id' => (string) Str::ulid(),
                'company_id' => $titan['company_id'],
                'gym_id' => $titan['gym_id'],
                'session_id' => $titan['session_ids'][0],
                'client_id' => $titan['client_id'],
                'membership_id' => $titanMembershipId,
                'status' => 'booked',
                'booked_at' => $now->subHour(),
                'created_at' => $now->subHour(),
                'updated_at' => $now->subHour(),
            ]);
        }

        // 7. Diary workout plans & completed sessions for test clients
        $diaryUserIds = array_filter([
            $rustamId,
            DB::table('users')->where('email', 'umarvebdev@gmail.com')->value('id'),
        ]);
        foreach ($diaryUserIds as $uid) {
            $this->seedDiaryForUser((int) $uid, $now);
        }
    }

    private function seedDiaryForUser(int $userId, CarbonImmutable $now): void
    {
        if (DB::table('workouts_plans')->where('user_id', $userId)->exists()) {
            return;
        }

        $plans = [
            [
                'title' => 'Силовая база',
                'level' => 'intermediate',
                'schedule_days' => ['Пн', 'Ср', 'Пт'],
                'is_primary' => true,
                'items' => [
                    ['exercise_id' => 1, 'target_sets' => 4, 'target_reps' => 8, 'target_weight_grams' => 75000],
                    ['exercise_id' => 4, 'target_sets' => 4, 'target_reps' => 10, 'target_weight_grams' => 60000],
                    ['exercise_id' => 7, 'target_sets' => 3, 'target_reps' => 12, 'target_weight_grams' => 20000],
                ],
            ],
            [
                'title' => 'Верх тела и кор',
                'level' => 'intermediate',
                'schedule_days' => ['Вт', 'Чт'],
                'is_primary' => false,
                'items' => [
                    ['exercise_id' => 2, 'target_sets' => 4, 'target_reps' => 10, 'target_weight_grams' => 0],
                    ['exercise_id' => 3, 'target_sets' => 4, 'target_reps' => 8, 'target_weight_grams' => 0],
                    ['exercise_id' => 9, 'target_sets' => 3, 'target_reps' => 12, 'target_weight_grams' => 30000],
                    ['exercise_id' => 11, 'target_sets' => 3, 'target_reps' => 15, 'target_weight_grams' => 0],
                ],
            ],
            [
                'title' => 'Кардио и выносливость',
                'level' => 'beginner',
                'schedule_days' => ['Сб'],
                'is_primary' => false,
                'items' => [
                    ['exercise_id' => 13, 'target_sets' => 3, 'target_reps' => 10, 'target_weight_grams' => 0],
                    ['exercise_id' => 14, 'target_sets' => 3, 'target_reps' => 15, 'target_weight_grams' => 0],
                    ['exercise_id' => 12, 'target_sets' => 3, 'target_reps' => 60, 'target_weight_grams' => 0],
                ],
            ],
        ];

        $firstPlanId = null;
        foreach ($plans as $planSpec) {
            $planId = (int) DB::table('workouts_plans')->insertGetId([
                'public_id' => (string) Str::ulid(),
                'user_id' => $userId,
                'source_plan_id' => null,
                'title' => $planSpec['title'],
                'description' => null,
                'level' => $planSpec['level'],
                'is_published' => false,
                'is_active' => true,
                'schedule_days' => json_encode($planSpec['schedule_days'], JSON_UNESCAPED_UNICODE),
                'is_primary' => $planSpec['is_primary'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            if ($firstPlanId === null) {
                $firstPlanId = $planId;
            }
            foreach ($planSpec['items'] as $idx => $item) {
                if (! DB::table('workouts_exercises')->where('id', $item['exercise_id'])->exists()) {
                    continue;
                }
                DB::table('workouts_plan_items')->insert([
                    'plan_id' => $planId,
                    'exercise_id' => $item['exercise_id'],
                    'sort_order' => $idx,
                    'target_sets' => $item['target_sets'],
                    'target_reps' => $item['target_reps'],
                    'target_weight_grams' => $item['target_weight_grams'],
                    'rest_seconds' => 90,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Seed completed workout days in current month for Calendar tab
        if ($firstPlanId !== null && ! DB::table('workouts_sessions')->where('user_id', $userId)->exists()) {
            foreach ([2, 4, 7, 9, 11, 14, 16, 18] as $daysAgo) {
                $dt = $now->subDays($daysAgo)->setTime(18, 30, 0);
                if ($dt->month !== $now->month) {
                    continue;
                }
                $sessionId = (int) DB::table('workouts_sessions')->insertGetId([
                    'public_id' => (string) Str::ulid(),
                    'user_id' => $userId,
                    'plan_id' => $firstPlanId,
                    'title' => 'Силовая база',
                    'status' => 'completed',
                    'started_at' => $dt,
                    'finished_at' => $dt->addMinutes(50),
                    'notes' => null,
                    'created_at' => $dt,
                    'updated_at' => $dt->addMinutes(50),
                ]);
                for ($s = 1; $s <= 4; $s++) {
                    DB::table('workouts_sets')->insert([
                        'session_id' => $sessionId,
                        'exercise_id' => 1,
                        'set_number' => $s,
                        'weight_grams' => 75000,
                        'reps' => 8,
                        'performed_at' => $dt->addMinutes($s * 5),
                        'created_at' => $dt,
                        'updated_at' => $dt,
                    ]);
                }
            }
        }
    }

    private function upsertUser(
        string $email,
        string $name,
        string $phone,
        string $password,
        string $birthDate,
        CarbonImmutable $now,
    ): int {
        $existing = DB::table('users')->where('email', $email)->first();
        if ($existing !== null) {
            return (int) $existing->id;
        }

        return (int) DB::table('users')->insertGetId([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($password),
            'birth_date' => $birthDate,
            'email_verified_at' => $now,
            'is_phone_verified' => true,
            'personal_data_consented_at' => $now,
            'is_platform_admin' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function ensureMembership(
        int $companyId,
        int $clientId,
        int $typeId,
        ?int $remainingVisits,
        CarbonImmutable $startsAt,
        CarbonImmutable $endsAt,
        CarbonImmutable $now,
    ): int {
        $existing = DB::table('memberships')
            ->where('company_id', $companyId)
            ->where('client_id', $clientId)
            ->where('type_id', $typeId)
            ->first();
        if ($existing !== null) {
            return (int) $existing->id;
        }

        return (int) DB::table('memberships')->insertGetId([
            'company_id' => $companyId,
            'client_id' => $clientId,
            'type_id' => $typeId,
            'status' => 'active',
            'remaining_visits' => $remainingVisits,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'freeze_days_used' => 0,
            'freeze_times_used' => 0,
            'frozen_at' => null,
            'cancellation_reason' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
