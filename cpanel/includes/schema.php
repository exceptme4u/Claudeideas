<?php
/**
 * JSON-LD schema markup generator.
 * Returns a <script type="application/ld+json"> block.
 *
 * Usage:
 *   $schemaMarkup = buildWebAppSchema($name, $description, $url);
 *   $schemaMarkup .= buildFaqSchema($faqs);  // $faqs = [['q'=>'...','a'=>'...'], ...]
 */

function buildWebAppSchema(string $name, string $description, string $url): string
{
    $schema = [
        '@context'         => 'https://schema.org',
        '@type'            => 'WebApplication',
        'name'             => $name,
        'description'      => $description,
        'url'              => $url,
        'applicationCategory' => 'FinanceApplication',
        'operatingSystem'  => 'Any',
        'offers'           => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
    ];
    return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}

function buildFaqSchema(array $faqs): string
{
    $items = array_map(fn($faq) => [
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ], $faqs);

    $schema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $items,
    ];
    return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
