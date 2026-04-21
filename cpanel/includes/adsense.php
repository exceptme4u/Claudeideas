<?php
/**
 * AdSense unit definitions.
 * Replace ca-pub-XXXXXXXXXX with your actual publisher ID.
 * Replace slot IDs with your actual ad unit slot IDs.
 *
 * Usage: echo adUnit('below-results');
 */

function adUnit(string $position): string
{
    $units = [
        'below-results' => [
            'slot'   => '1234567890',
            'width'  => 728,
            'height' => 90,
            'label'  => 'Below Calculator Results',
        ],
        'in-faq' => [
            'slot'   => '0987654321',
            'width'  => 336,
            'height' => 280,
            'label'  => 'In FAQ Section',
        ],
        'sidebar' => [
            'slot'   => '1122334455',
            'width'  => 300,
            'height' => 250,
            'label'  => 'Sidebar (desktop only)',
        ],
    ];

    if (!isset($units[$position])) return '';

    $u = $units[$position];
    $class = $position === 'sidebar' ? 'ad-unit ad-sidebar' : 'ad-unit';

    return <<<HTML
    <div class="{$class}" aria-label="Advertisement">
      <!-- AdSense: {$u['label']} -->
      <!-- Uncomment after AdSense approval:
      <ins class="adsbygoogle"
           style="display:inline-block;width:{$u['width']}px;height:{$u['height']}px"
           data-ad-client="ca-pub-XXXXXXXXXX"
           data-ad-slot="{$u['slot']}"></ins>
      <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
      -->
    </div>
    HTML;
}
