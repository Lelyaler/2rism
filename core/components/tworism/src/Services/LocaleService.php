<?php

declare(strict_types=1);

namespace Tworism\Services;

use MODX\Revolution\modResource;
use MODX\Revolution\modX;
use PDO;

final class LocaleService
{
    private const DICTIONARY = [
        'en' => [
            'lang_code' => 'en',
            'og_locale' => 'en_US',
            'site_name' => '2rism',
            'nav_home' => 'Home',
            'nav_destinations' => 'Destinations',
            'nav_hotels' => 'Hotels',
            'nav_guides' => 'Guides',
            'nav_activities' => 'Activities',
            'nav_about' => 'About',
            'nav_contact' => 'Contact',
            'nav_my_trips' => 'My Trips',
            'welcome_user' => 'Holla,',
            'user_role' => 'Frequent Explorer · Level 2',
            'hero_eyebrow' => 'Curated Boutique Journeys Worldwide',
            'hero_title' => 'Discover the most engaging places',
            'hero_tagline' => 'Handpicked iconic landscapes, secluded luxury stays, and authentic adventures tailored for curious minds.',
            'search_location' => 'Location',
            'search_location_ph' => 'Explore destinations...',
            'search_activity' => 'Activity',
            'search_all_activities' => 'All Activities',
            'search_act_culture' => 'Culture & Sights',
            'search_act_sport' => 'Sport & Trekking',
            'search_act_extreme' => 'Extreme & Water',
            'search_act_relax' => 'Wellness & Spa',
            'search_when' => 'When',
            'search_when_ph' => 'Choose a Date',
            'search_guests' => 'Guests',
            'search_btn' => 'Search',
            'guest_1' => '1 Guest',
            'guest_2' => '2 Guests',
            'guest_3' => '3 Guests',
            'guest_4' => '4+ Guests',
            'sec_dest_eyebrow' => 'Top Rated Escapes',
            'sec_dest_title' => 'Popular Destinations',
            'sec_dest_more' => 'All destinations',
            'sec_hotels_eyebrow' => 'Handpicked Accommodations',
            'sec_hotels_title' => 'Hotels and Restaurants',
            'sec_hotels_more' => 'View all stays',
            'sec_guides_eyebrow' => 'Stories & Local Insights',
            'sec_guides_title' => 'Travel Tips and Advice',
            'sec_guides_more' => 'Explore stories',
            'sec_act_eyebrow' => 'Outdoor Adventures',
            'sec_act_title' => 'Curated Activities',
            'sec_act_more' => 'All activities',
            'sec_about_eyebrow' => 'Our Philosophy',
            'sec_about_more' => 'Read our story',
            'filter_all' => 'All',
            'filter_usa' => 'USA',
            'filter_europe' => 'Europe',
            'filter_asia' => 'Asia',
            'filter_region' => 'Region',
            'filter_price' => 'Max price',
            'filter_sort' => 'Sort by',
            'sort_popular' => 'Recommended',
            'sort_price_asc' => 'Price: Low to High',
            'sort_price_desc' => 'Price: High to Low',
            'sort_rating' => 'Highest Rated',
            'from_price' => 'From',
            'per_night' => '/ night',
            'view_details' => 'View Details & Book →',
            'explore_itinerary' => 'Explore Full Itinerary →',
            'read_guide' => 'Read Full Guide →',
            'save_favorite' => 'Save to favorites',
            'saved_favorite' => 'Saved in My Trips',
            'save_itinerary' => 'Save to My Trips',
            'book_now' => 'Reserve Experience',
            'booking_title' => 'Book Your Stay',
            'booking_name' => 'Full Name',
            'booking_email' => 'Email Address',
            'booking_checkin' => 'Check-in Date',
            'booking_nights' => 'Nights',
            'booking_guests' => 'Guests',
            'booking_notes' => 'Special Requests',
            'booking_total' => 'Total',
            'booking_confirmed' => 'Reservation Confirmed!',
            'booking_ref' => 'Booking Ref',
            'booking_saved_db' => 'Saved to MODX database and added to My Trips.',
            'itinerary_title' => 'Day-by-Day Itinerary',
            'amenities_title' => 'Included Amenities & Highlights',
            'related_hotels' => 'Recommended Boutique Stays',
            'other_hotels' => 'More Handpicked Stays You May Like',
            'related_destinations' => 'Matching Destinations',
            'comments_title' => 'Traveler Reviews & Comments',
            'comment_add' => 'Leave a Review',
            'comment_name' => 'Your Name',
            'comment_email' => 'Email (not published)',
            'comment_rating' => 'Rating',
            'comment_text' => 'Share your experience...',
            'comment_submit' => 'Post Review',
            'comment_empty' => 'Be the first explorer to share a tip or review.',
            'contact_title' => 'Contact Our Travel Specialists',
            'contact_subtitle' => 'Have a custom itinerary in mind or need concierge assistance? Our specialists reply within 2 hours.',
            'contact_topic' => 'Inquiry Topic',
            'contact_topic_custom' => 'Custom Itinerary',
            'contact_topic_hotel' => 'Hotel Booking',
            'contact_topic_partner' => 'Boutique Partnership',
            'contact_message' => 'Tell us about your trip...',
            'contact_send' => 'Send Message',
            'contact_success' => 'Thank you! Your inquiry has been recorded. Our concierge will reach out shortly.',
            'newsletter_title' => 'Subscribe to our destination review newsletters',
            'newsletter_desc' => 'Weekly curated itineraries, secret hotel openings, and exclusive rates delivered to your inbox.',
            'newsletter_ph' => 'Your Email',
            'footer_text' => "We curate thoughtful journeys and inspiring stays across the world's most breathtaking corners, making exploration effortless and authentic.",
            'footer_destinations' => 'Destinations',
            'footer_company' => 'Company',
            'footer_support' => 'Support',
            'footer_copy' => '© 2026 2rism Travel Agency. Powered by MODX Revolution 3.',
            'search_results_title' => 'Search Results',
            'search_found' => 'results found',
            'search_empty' => 'No destinations, hotels, or guides matched your query. Try searching "Italy", "USA", "Spa", or "Hiking".',
            'my_trips_title' => 'My Trips & Saved Escapes',
            'my_trips_subtitle' => 'Your bookmarked destinations, saved itineraries, and confirmed hotel reservations.',
            'my_trips_bookings' => 'Confirmed Reservations',
            'my_trips_favorites' => 'Saved Destinations',
            'my_trips_itineraries' => 'Saved Travel Guides',
            'my_trips_empty' => 'Nothing saved here yet. Explore destinations or reserve a boutique stay!',
            'my_trips_clear' => 'Clear saved trips',
            'not_found_title' => 'Looks like you wandered off the map',
            'not_found_desc' => 'The page you are looking for may have moved or no longer exists. Let us guide you back to curated destinations.',
            'not_found_btn' => 'Return to Homepage',
            'currency_label' => 'Currency',
            'nights_unit' => 'nights',
            'comments_count' => 'comments',
            'breadcrumbs_home' => 'Home',
            'trip_info_title' => 'Practical Trip Info',
            'trip_best_season' => 'Best Season',
            'trip_included_title' => "What's Included",
            'guarantee_title' => 'The 2rism Boutique Guarantee',
            'guarantee_eyebrow' => 'Why Book With Us',
            'seasonal_eyebrow' => 'When To Go',
            'seasonal_title' => 'Seasonal Travel Calendar',
            'process_eyebrow' => 'How It Works',
            'process_title' => 'How We Craft Your Journey',
            'team_eyebrow' => 'Local Specialists',
            'team_title' => 'Meet Our Travel Architects',
            'faq_title' => 'Frequently Asked Questions',
            'activity_guide_title' => 'Activity Season & Skill Overview',
            'cta_banner_eyebrow' => 'Bespoke Concierge',
            'cta_banner_title' => 'Ready for a custom route designed just for you?',
            'cta_banner_desc' => 'Tell our travel architects your dates, pace, and interests — receive a handpicked itinerary within 24 hours.',
            'cta_banner_btn' => 'Plan My Trip →',
        ],
        'ru' => [
            'lang_code' => 'ru',
            'og_locale' => 'ru_RU',
            'site_name' => '2rism',
            'nav_home' => 'Главная',
            'nav_destinations' => 'Направления',
            'nav_hotels' => 'Отели',
            'nav_guides' => 'Гайды',
            'nav_activities' => 'Активности',
            'nav_about' => 'О нас',
            'nav_contact' => 'Контакты',
            'nav_my_trips' => 'Мои поездки',
            'welcome_user' => 'Привет,',
            'user_role' => 'Клуб путешественников · Уровень 2',
            'hero_eyebrow' => 'Авторские бутик-путешествия по всему миру',
            'hero_title' => 'Откройте самые вдохновляющие места',
            'hero_tagline' => 'Отобранные вручную маршруты, уединённые бутик-отели и аутентичные приключения для тех, кто ценит детали.',
            'search_location' => 'Локация',
            'search_location_ph' => 'Куда поедем?...',
            'search_activity' => 'Активность',
            'search_all_activities' => 'Все активности',
            'search_act_culture' => 'Культура и маршруты',
            'search_act_sport' => 'Спорт и треккинг',
            'search_act_extreme' => 'Экстрим и море',
            'search_act_relax' => 'Спа и релакс',
            'search_when' => 'Дата',
            'search_when_ph' => 'Выберите дату',
            'search_guests' => 'Гости',
            'search_btn' => 'Найти',
            'guest_1' => '1 гость',
            'guest_2' => '2 гостя',
            'guest_3' => '3 гостя',
            'guest_4' => '4+ гостей',
            'sec_dest_eyebrow' => 'Топ направлений',
            'sec_dest_title' => 'Популярные направления',
            'sec_dest_more' => 'Все направления',
            'sec_hotels_eyebrow' => 'Отборное размещение',
            'sec_hotels_title' => 'Отели и рестораны',
            'sec_hotels_more' => 'Все отели',
            'sec_guides_eyebrow' => 'Истории и локальные инсайты',
            'sec_guides_title' => 'Советы и гиды по маршрутам',
            'sec_guides_more' => 'Все гайды',
            'sec_act_eyebrow' => 'Активный отдых',
            'sec_act_title' => 'Подборка активностей',
            'sec_act_more' => 'Все активности',
            'sec_about_eyebrow' => 'Наша философия',
            'sec_about_more' => 'Подробнее о нас',
            'filter_all' => 'Все',
            'filter_usa' => 'США',
            'filter_europe' => 'Европа',
            'filter_asia' => 'Азия',
            'filter_region' => 'Регион',
            'filter_price' => 'Цена до',
            'filter_sort' => 'Сортировка',
            'sort_popular' => 'Рекомендуемые',
            'sort_price_asc' => 'Сначала дешевле',
            'sort_price_desc' => 'Сначала дороже',
            'sort_rating' => 'По рейтингу',
            'from_price' => 'От',
            'per_night' => '/ ночь',
            'view_details' => 'Подробнее и бронь →',
            'explore_itinerary' => 'Открыть маршрут →',
            'read_guide' => 'Читать гайд →',
            'save_favorite' => 'В избранное',
            'saved_favorite' => 'В «Моих поездках»',
            'save_itinerary' => 'Сохранить маршрут',
            'book_now' => 'Забронировать',
            'booking_title' => 'Бронирование номера',
            'booking_name' => 'Ваше имя',
            'booking_email' => 'Email',
            'booking_checkin' => 'Дата заезда',
            'booking_nights' => 'Ночей',
            'booking_guests' => 'Гостей',
            'booking_notes' => 'Пожелания к заезду',
            'booking_total' => 'Итого',
            'booking_confirmed' => 'Бронирование подтверждено!',
            'booking_ref' => 'Номер брони',
            'booking_saved_db' => 'Сохранено в базе данных MODX и добавлено в «Мои поездки».',
            'itinerary_title' => 'Программа маршрута',
            'amenities_title' => 'Удобства и особенности',
            'related_hotels' => 'Рекомендуемые бутик-отели',
            'other_hotels' => 'Другие отели, которые могут понравиться',
            'related_destinations' => 'Подходящие направления',
            'comments_title' => 'Отзывы путешественников',
            'comment_add' => 'Оставить отзыв',
            'comment_name' => 'Ваше имя',
            'comment_email' => 'Email (не публикуется)',
            'comment_rating' => 'Оценка',
            'comment_text' => 'Поделитесь впечатлениями...',
            'comment_submit' => 'Отправить отзыв',
            'comment_empty' => 'Пока нет отзывов — станьте первым путешественником!',
            'contact_title' => 'Связаться со специалистами',
            'contact_subtitle' => 'Нужен индивидуальный маршрут или помощь консьержа? Отвечаем в течение 2 часов.',
            'contact_topic' => 'Тема обращения',
            'contact_topic_custom' => 'Индивидуальный маршрут',
            'contact_topic_hotel' => 'Бронирование отеля',
            'contact_topic_partner' => 'Партнёрство с отелями',
            'contact_message' => 'Расскажите о желаемой поездке...',
            'contact_send' => 'Отправить заявку',
            'contact_success' => 'Спасибо! Ваша заявка сохранена. Консьерж свяжется с вами в ближайшее время.',
            'newsletter_title' => 'Подпишитесь на дайджест новых маршрутов',
            'newsletter_desc' => 'Еженедельные авторские маршруты, секретные открытия отелей и закрытые тарифы на почту.',
            'newsletter_ph' => 'Ваш Email',
            'footer_text' => 'Мы создаём продуманные путешествия и отбираем вдохновляющие отели в самых красивых уголках мира.',
            'footer_destinations' => 'Направления',
            'footer_company' => 'Компания',
            'footer_support' => 'Поддержка',
            'footer_copy' => '© 2026 2rism Travel Agency. Работает на MODX Revolution 3.',
            'search_results_title' => 'Результаты поиска',
            'search_found' => 'найдено',
            'search_empty' => 'По вашему запросу ничего не найдено. Попробуйте «Италия», «США», «Спа» или «Треккинг».',
            'my_trips_title' => 'Мои поездки и избранное',
            'my_trips_subtitle' => 'Сохранённые направления, маршруты из гайдов и подтверждённые бронирования отелей.',
            'my_trips_bookings' => 'Подтверждённые бронирования',
            'my_trips_favorites' => 'Избранные направления',
            'my_trips_itineraries' => 'Сохранённые маршруты',
            'my_trips_empty' => 'Пока пусто. Сохраните понравившиеся направления или оформите бронь!',
            'my_trips_clear' => 'Очистить сохранённое',
            'not_found_title' => 'Кажется, вы сошли с маршрута',
            'not_found_desc' => 'Страница перемещена или не существует. Вернитесь на главную, чтобы продолжить путешествие.',
            'not_found_btn' => 'На главную',
            'currency_label' => 'Валюта',
            'nights_unit' => 'ночей',
            'comments_count' => 'отзывов',
            'breadcrumbs_home' => 'Главная',
            'trip_info_title' => 'Практическая информация',
            'trip_best_season' => 'Лучший сезон',
            'trip_included_title' => 'Что включено в программу',
            'guarantee_title' => 'Стандарты качества 2rism',
            'guarantee_eyebrow' => 'Почему выбирают нас',
            'seasonal_eyebrow' => 'Когда ехать',
            'seasonal_title' => 'Сезонный календарь путешествий',
            'process_eyebrow' => 'Как мы работаем',
            'process_title' => 'Как создаётся ваш маршрут',
            'team_eyebrow' => 'Команда экспертов',
            'team_title' => 'Наши архитекторы путешествий',
            'faq_title' => 'Частые вопросы',
            'activity_guide_title' => 'Сезонность и уровень подготовки',
            'cta_banner_eyebrow' => 'Персональный консьерж',
            'cta_banner_title' => 'Хотите авторский маршрут, собранный под ваш ритм?',
            'cta_banner_desc' => 'Расскажите о датах и интересах — подготовим персональную программу и подборку отелей за 24 часа.',
            'cta_banner_btn' => 'Подобрать маршрут →',
        ],
    ];

    public function __construct(private readonly modX $modx)
    {
    }

    public function getLang(?string $contextKey = null): string
    {
        $ctx = $contextKey ?? ($this->modx->context?->get('key') ?: 'web');
        return $ctx === 'ru' ? 'ru' : 'en';
    }

    /**
     * @return array<string, string>
     */
    public function getStrings(?string $lang = null): array
    {
        $code = $lang ?? $this->getLang();
        return self::DICTIONARY[$code] ?? self::DICTIONARY['en'];
    }

    public function t(string $key, ?string $lang = null): string
    {
        $strings = $this->getStrings($lang);
        return $strings[$key] ?? self::DICTIONARY['en'][$key] ?? $key;
    }

    /**
     * Safe raw TV value lookup via prepared SQL (avoids modTemplateVar media-source warnings).
     */
    public function getRawTvValue(int $resourceId, string $tvName): string
    {
        $prefix = (string) $this->modx->getOption('table_prefix', null, 'modx_');
        $stmt = $this->modx->prepare(
            "SELECT cv.value
             FROM `{$prefix}site_tmplvar_contentvalues` cv
             INNER JOIN `{$prefix}site_tmplvars` tv ON tv.id = cv.tmplvarid
             WHERE cv.contentid = ? AND tv.name = ?
             LIMIT 1"
        );
        if (!$stmt || !$stmt->execute([$resourceId, $tvName])) {
            return '';
        }
        $val = $stmt->fetchColumn();
        return $val === false ? '' : (string) $val;
    }

    /**
     * Resolve EN <-> RU linked resource URLs and hreflang tags for the current resource.
     *
     * @return array{current_lang: string, en_url: string, ru_url: string, switch_url: string, switch_label: string}
     */
    public function getLanguageLinks(?modResource $resource = null): array
    {
        $res = $resource ?? $this->modx->resource;
        $ctx = $res ? (string) $res->get('context_key') : $this->modx->context->get('key');
        $currentLang = $ctx === 'ru' ? 'ru' : 'en';

        $enUrl = '/';
        $ruUrl = '/ru/';

        if ($res) {
            $linkedId = (int) $this->getRawTvValue((int) $res->get('id'), 'linked_resource_id');
            $selfUrl = $this->buildResourcePath($res);

            if ($currentLang === 'en') {
                $enUrl = $selfUrl;
                if ($linkedId > 0) {
                    $linked = $this->modx->getObject(modResource::class, $linkedId);
                    if ($linked) {
                        $ruUrl = $this->buildResourcePath($linked);
                    }
                }
            } else {
                $ruUrl = $selfUrl;
                if ($linkedId > 0) {
                    $linked = $this->modx->getObject(modResource::class, $linkedId);
                    if ($linked) {
                        $enUrl = $this->buildResourcePath($linked);
                    }
                }
            }
        }

        return [
            'current_lang' => $currentLang,
            'en_url' => $enUrl,
            'ru_url' => $ruUrl,
            'switch_url' => $currentLang === 'en' ? $ruUrl : $enUrl,
            'switch_label' => $currentLang === 'en' ? 'RU' : 'EN',
        ];
    }

    public function buildResourcePath(modResource $res): string
    {
        $ctx = (string) $res->get('context_key');
        $prefix = $ctx === 'ru' ? '/ru' : '';
        $siteStart = (int) $this->modx->getContext($ctx)?->getOption('site_start', 1);

        if ((int) $res->get('id') === $siteStart) {
            return $prefix === '' ? '/' : $prefix . '/';
        }

        $uri = trim((string) $res->get('uri'), '/');
        if ($uri === '') {
            $uri = trim((string) $res->get('alias'), '/');
        }
        return $prefix . '/' . $uri . '/';
    }
}
