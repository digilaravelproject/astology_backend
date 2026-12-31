<?php

namespace App\Services\Seo;

use App\Models\SeoPage;
use App\Models\SeoPageTranslation;
use App\Models\SeoSetting;

class SeoSchemaBuilderService
{
    public function build(
        SeoPage $page,
        SeoPageTranslation $translation,
        array $meta,
        array $breadcrumbs = []
    ): array {
        $baseUrl = rtrim((string) SeoSetting::getValue('canonical_base_url', config('seo.canonical_url', config('app.url'))), '/');
        $siteName = SeoSetting::getValue('site_name', config('app.name', 'Surya Path Kundli'));
        $types = $page->schema_types ?? ['Organization', 'BreadcrumbList'];
        $schemas = [];

        if (in_array('Organization', $types, true)) {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $siteName,
                'url' => $baseUrl,
                'logo' => $baseUrl . '/images/logo.png',
            ];
        }

        if (in_array('MobileApplication', $types, true)) {
            $androidUrl = SeoSetting::getValue('android_app_url');
            $iosUrl = SeoSetting::getValue('ios_app_url');
            if ($androidUrl || $iosUrl) {
                $schemas[] = array_filter([
                    '@context' => 'https://schema.org',
                    '@type' => 'MobileApplication',
                    'name' => $siteName,
                    'operatingSystem' => 'ANDROID, IOS',
                    'applicationCategory' => 'LifestyleApplication',
                    'downloadUrl' => $androidUrl ?: $iosUrl,
                ]);
            }
        }

        if (in_array('WebApplication', $types, true) || $page->page_type === 'calculator') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'WebApplication',
                'name' => $meta['title'],
                'url' => $meta['canonical'],
                'applicationCategory' => 'UtilitiesApplication',
                'operatingSystem' => 'All',
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'INR'],
            ];
        }

        if (in_array('BreadcrumbList', $types, true) && !empty($breadcrumbs)) {
            $list = [];
            foreach ($breadcrumbs as $idx => $crumb) {
                $list[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $crumb['name'],
                    'item' => str_starts_with($crumb['url'], 'http') ? $crumb['url'] : $baseUrl . $crumb['url'],
                ];
            }
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $list,
            ];
        }

        if (!empty($translation->faqs_json) && is_array($translation->faqs_json)) {
            $faqItems = [];
            foreach ($translation->faqs_json as $faq) {
                if (!empty($faq['q']) && !empty($faq['a'])) {
                    $faqItems[] = [
                        '@type' => 'Question',
                        'name' => strip_tags($faq['q']),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq['a'])],
                    ];
                }
            }
            if (!empty($faqItems)) {
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqItems,
                ];
            }
        }

        if (!empty($translation->howto_steps_json) && is_array($translation->howto_steps_json)) {
            $steps = [];
            foreach ($translation->howto_steps_json as $i => $step) {
                if (!empty($step['name']) && !empty($step['text'])) {
                    $steps[] = [
                        '@type' => 'HowToStep',
                        'position' => $i + 1,
                        'name' => strip_tags($step['name']),
                        'text' => strip_tags($step['text']),
                    ];
                }
            }
            if (!empty($steps)) {
                $schemas[] = [
                    '@context' => 'https://schema.org',
                    '@type' => 'HowTo',
                    'name' => $meta['title'],
                    'step' => $steps,
                ];
            }
        }

        if (!empty($translation->custom_schema_json) && is_array($translation->custom_schema_json)) {
            $schemas[] = $translation->custom_schema_json;
        }

        return $schemas;
    }
}
