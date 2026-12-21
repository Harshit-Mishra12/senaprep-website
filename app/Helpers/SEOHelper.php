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
                'email' => 'senaprep@gmail.com',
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

    public static function getArticleSchema($title, $description, $url, $image = null, $author = null, $datePublished = null)
    {
        $schema = [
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

        if ($image) {
            $schema['image'] = $image;
        }

        if ($author) {
            $schema['author'] = [
                '@type' => 'Person',
                'name' => $author
            ];
        }

        if ($datePublished) {
            $timestamp = strtotime($datePublished);
            $schema['datePublished'] = $timestamp ? date('c', $timestamp) : $datePublished;
            $schema['dateModified'] = $schema['datePublished'];
        }

        return $schema;
    }

    public static function getWebsiteSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'SenaPrep',
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('blog.index') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];
    }

    public static function getCourseSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => 'SenaPrep NDA Written Exam Preparation Program',
            'description' => 'Comprehensive study guide, test series, and previous year papers for UPSC NDA exam preparation.',
            'provider' => [
                '@type' => 'EducationalOrganization',
                'name' => 'SenaPrep',
                'sameAs' => route('home')
            ]
        ];
    }

    public static function getEducationalOrganizationSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => 'SenaPrep',
            'url' => route('home'),
            'logo' => asset('assets/images/logo.png'),
            'description' => 'SenaPrep is an online platform dedicated exclusively to NDA (National Defence Academy) exam preparation, offering mock tests, study materials, and past year solved question papers.',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Mumbai',
                'addressRegion' => 'Maharashtra',
                'addressCountry' => 'IN'
            ]
        ];
    }
    public static function getQuizSchema($title, $description, $questions)
    {
        $hasPart = [];
        foreach ($questions as $idx => $q) {
            $questionText = trim(strip_tags($q->question));
            $opt1 = trim(strip_tags($q->option1));
            $opt2 = trim(strip_tags($q->option2));
            $opt3 = trim(strip_tags($q->option3));
            $opt4 = trim(strip_tags($q->option4));
            
            $correctOptionText = '';
            if (strtolower($q->right_option) === 'option1') {
                $correctOptionText = $opt1;
            } elseif (strtolower($q->right_option) === 'option2') {
                $correctOptionText = $opt2;
            } elseif (strtolower($q->right_option) === 'option3') {
                $correctOptionText = $opt3;
            } elseif (strtolower($q->right_option) === 'option4') {
                $correctOptionText = $opt4;
            }

            $suggestedAnswers = [];
            foreach ([$opt1, $opt2, $opt3, $opt4] as $opt) {
                if (!empty($opt)) {
                    $suggestedAnswers[] = [
                        '@type' => 'Answer',
                        'text' => $opt
                    ];
                }
            }

            $hasPart[] = [
                '@type' => 'Question',
                'name' => 'Practice Question ' . ($idx + 1),
                'text' => $questionText,
                'suggestedAnswer' => $suggestedAnswers,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $correctOptionText
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Quiz',
            'name' => $title,
            'description' => $description,
            'hasPart' => $hasPart
        ];
    }
}
