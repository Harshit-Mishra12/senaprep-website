<?php

namespace App\Helpers;

class SEOHelper
{
    public static function getOrganizationSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'SenaPrep',
            'url' => route('home'),
            'logo' => asset('assets/images/logo.png'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'email' => 'support@senaprep.in',
                'contactType' => 'customer support'
            ]
        ];
    }

    public static function getMobileApplicationSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'MobileApplication',
            'name' => 'SenaPrep',
            'operatingSystem' => 'Android',
            'applicationCategory' => 'EducationalApplication',
            'installUrl' => 'https://play.google.com/store/apps/details?id=com.senaprep',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'INR'
            ]
        ];
    }

    public static function getBreadcrumbSchema(array $steps)
    {
        $itemList = [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => route('home')
            ]
        ];

        $i = 2;
        foreach ($steps as $name => $url) {
            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $i++,
                'name' => $name,
                'item' => $url
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemList
        ];
    }

    public static function getFAQSchema(array $faqs)
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer']
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities
        ];
    }

    public static function getArticleSchema($title, $description, $url)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'description' => $description,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'SenaPrep',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('assets/images/logo.png')
                ]
            ]
        ];
    }
}
