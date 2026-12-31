<?php

/*
| Everything the site says about the agent. Change it here and every page,
| the contact form and the search-engine data follow.
*/

return [
    'name' => 'JP Randhawa',
    'tagline' => 'Your Home Finder',
    'brokerage' => 'HomeLife/Miracle Realty Ltd., Brokerage',
    // The contact block on listing pages, as the real estate board shows it.
    'listing_name' => 'J.P. Randhawa',
    'listing_title' => 'Salesperson',
    'listing_email' => 'RealtorJP07@gmail.com',
    'office_fax' => '905-463-0811',

    'office_address' => '20-470 Chrysler Drive, Brampton, ON',
    // The same address in parts, for search engines.
    'office' => [
        '@type' => 'PostalAddress',
        'streetAddress' => '20-470 Chrysler Drive',
        'addressLocality' => 'Brampton',
        'addressRegion' => 'ON',
        'addressCountry' => 'CA',
    ],
    'office_phone' => '905-454-4000',
    'office_phone_link' => '+19054544000',
    'recognition' => 'Multi award winner',

    'phone' => '647-454-0751',
    'phone_link' => '+16474540751',
    'email' => 'RealtorJP07@gmail.com', // shown on the site
    'inquiry_email' => env('AGENT_EMAIL', 'RealtorJP07@gmail.com'), // receives the contact form messages, never shown
    // Full profile addresses, e.g. 'Facebook' => 'https://facebook.com/…'. Shown in the footer.
    'social' => [
        'YouTube' => 'https://www.youtube.com/@jprandhawa-c7r',
        'Facebook' => 'https://www.facebook.com/JP.Randhawa.Realtor',
        'Instagram' => 'https://www.instagram.com/jp_randhawa_realtor/',
        'TikTok' => 'https://www.tiktok.com/@jprandhawa01',
        'LinkedIn' => 'https://www.linkedin.com/in/jp-randhawa-958a82224',
    ],
];
