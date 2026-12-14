<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ServiceItem extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'services';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'tag',
        'title',
        'short_description',
        'description',
        'image_path',
        'image_alt',
        'gallery_images',
        'includes',
        'benefits',
        'sort_order',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'includes' => 'array',
            'benefits' => 'array',
            'gallery_images' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope to active services.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to sort services cleanly.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Resolve a stored or public image path to a full URL.
     */
    public function resolveImagePath(?string $path): string
    {
        if (empty($path)) {
            return asset('images/services-strategy.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * Resolve the public URL for the primary service image.
     */
    public function resolvedImageUrl(): string
    {
        return $this->resolveImagePath($this->image_path);
    }

    /**
     * Resolve all public image URLs (primary + gallery) for the service carousel.
     *
     * @return list<string>
     */
    public function resolvedGalleryUrls(): array
    {
        $urls = [$this->resolvedImageUrl()];

        foreach ($this->gallery_images ?? [] as $path) {
            if (is_string($path) && $path !== '') {
                $urls[] = $this->resolveImagePath($path);
            }
        }

        return array_values(array_unique($urls));
    }

    /**
     * Return active services for public pages, falling back to verified defaults if unseeded.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function publicList(): Collection
    {
        if (Schema::hasTable('services')) {
            $records = self::query()->active()->ordered()->get();

            if ($records->isNotEmpty()) {
                return $records->map(fn (self $service): array => [
                    'slug' => $service->slug,
                    'tag' => $service->tag,
                    'title' => $service->title,
                    'short_description' => $service->short_description,
                    'description' => $service->description,
                    'image' => $service->resolvedImageUrl(),
                    'images' => $service->resolvedGalleryUrls(),
                    'image_alt' => $service->image_alt ?: $service->title,
                    'includes' => $service->includes ?? [],
                    'benefits' => $service->benefits ?? [],
                    'href' => route('services').'#'.$service->slug,
                ]);
            }
        }

        return collect(self::defaultServices())->map(fn (array $service): array => [
            'slug' => $service['slug'],
            'tag' => $service['tag'],
            'title' => $service['title'],
            'short_description' => $service['short_description'],
            'description' => $service['description'],
            'image' => asset($service['image_path']),
            'images' => [asset($service['image_path']), asset('images/hero-agency.jpg'), asset('images/about-collaboration.jpg')],
            'image_alt' => $service['image_alt'],
            'includes' => $service['includes'],
            'benefits' => $service['benefits'],
            'href' => route('services').'#'.$service['slug'],
        ]);
    }

    /**
     * Verified default services for initial seeding and unseeded fallback.
     *
     * @return list<array<string, mixed>>
     */
    public static function defaultServices(): array
    {
        return [
            [
                'slug' => 'email-marketing',
                'tag' => 'Core Channel',
                'title' => 'Email Marketing',
                'short_description' => 'Strategic campaigns that engage subscribers, nurture relationships, and drive conversions.',
                'description' => 'Strategic campaigns that engage subscribers, nurture relationships, and drive conversions.',
                'image_path' => 'images/services-strategy.jpg',
                'image_alt' => 'Email marketing analytics and campaign planning dashboard',
                'includes' => [
                    'Monthly campaign calendars & promotional planning',
                    'Audience segmentation & list hygiene practices',
                    'Conversion-focused copywriting & responsive HTML templates',
                    'Campaign performance tracking & optimization',
                ],
                'benefits' => [
                    'Consistent communication cadence across international markets',
                    'Stronger subscriber engagement and repeat conversions',
                    'Clearer, mobile-friendly calls to action',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'marketing-automation',
                'tag' => 'Lifecycle Flows',
                'title' => 'Marketing Automation',
                'short_description' => 'Automated customer journeys, workflows, and personalized communication.',
                'description' => 'Automated customer journeys, workflows, and personalized communication configured inside your ESP or CRM.',
                'image_path' => 'images/hero-agency.jpg',
                'image_alt' => 'Specialists building automated marketing workflows',
                'includes' => [
                    'Customer journey mapping & trigger architecture',
                    'Welcome, onboarding, and post-purchase sequences',
                    'Behavioral branching & suppression rules',
                    'Pre-launch logic QA across entry conditions',
                ],
                'benefits' => [
                    'Timely, relevant follow-up without manual effort',
                    'Higher early-stage activation and retention',
                    'Scalable lifecycle coverage as subscriber volume grows',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'social-media-management',
                'tag' => 'Brand & Community',
                'title' => 'Social Media Management',
                'short_description' => 'Build brand awareness and meaningful engagement across social platforms.',
                'description' => 'Build brand awareness and meaningful engagement across social platforms with structured planning and creative direction.',
                'image_path' => 'images/service-social.jpg',
                'image_alt' => 'Social media management and content calendar planning',
                'includes' => [
                    'Platform-specific content calendars & publishing cadence',
                    'Brand-aligned post copy and visual creative direction',
                    'Audience engagement & community consistency',
                    'Cross-channel alignment with email & launch campaigns',
                ],
                'benefits' => [
                    'Consistent brand voice across active social channels',
                    'Stronger organic visibility and audience trust',
                    'Cohesive messaging between social and email touchpoints',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'slug' => 'seo-content-marketing',
                'tag' => 'Organic Search',
                'title' => 'SEO & Content Marketing',
                'short_description' => 'Improve search visibility with strategic content and SEO optimization.',
                'description' => 'Improve search visibility with strategic content and SEO optimization designed to help international buyers discover your website organically.',
                'image_path' => 'images/service-seo.jpg',
                'image_alt' => 'SEO performance and organic traffic analytics',
                'includes' => [
                    'Technical site health, indexing & crawlability audits',
                    'Search-intent keyword research & page mapping',
                    'On-page metadata, heading hierarchy & internal linking',
                    'Search Console & organic traffic trend monitoring',
                ],
                'benefits' => [
                    'Cleaner technical foundation for search engine crawling',
                    'Better alignment between landing pages and buyer search intent',
                    'Compounding organic visibility over time',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'slug' => 'paid-advertising',
                'tag' => 'Performance Ads',
                'title' => 'Paid Advertising',
                'short_description' => 'Reach potential customers through targeted advertising campaigns.',
                'description' => 'Reach potential customers through targeted advertising campaigns structured around clear targeting, creative testing, and conversion tracking.',
                'image_path' => 'images/service-ads.jpg',
                'image_alt' => 'Paid advertising campaign planning',
                'includes' => [
                    'Campaign structure across search and social ad platforms',
                    'Audience targeting, ad copy & creative variation testing',
                    'Landing page alignment & UTM/conversion tracking setup',
                    'Ongoing budget pacing & performance reporting',
                ],
                'benefits' => [
                    'Faster reach into high-intent international markets',
                    'Reduced wasted spend through structured audience filtering',
                    'Clear visibility into campaign-level lead generation',
                ],
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'slug' => 'email-deliverability',
                'tag' => 'Inbox Placement',
                'title' => 'Email Deliverability',
                'short_description' => 'Improve email infrastructure, authentication, list quality, and inbox placement.',
                'description' => 'Improve email infrastructure, authentication, list quality, and inbox placement so your campaigns consistently reach the primary inbox.',
                'image_path' => 'images/about-collaboration.jpg',
                'image_alt' => 'Email deliverability and authentication specialists',
                'includes' => [
                    'SPF, DKIM, and DMARC authentication alignment',
                    'Domain warm-up & sender reputation monitoring',
                    'List hygiene, bounce handling & suppression policies',
                    'Inbox placement & spam-trap diagnostics',
                ],
                'benefits' => [
                    'Higher primary inbox placement across major providers',
                    'Protected domain and IP sender reputation',
                    'Cleaner subscriber lists and stronger campaign ROI',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];
    }
}
