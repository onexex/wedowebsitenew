<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = [
            ['icon' => '🎧', 'title' => 'Customer Support',      'description' => 'Omnichannel support across voice, email, live chat, and social media. Our agents become the friendly face of your brand 24/7.'],
            ['icon' => '🗂️', 'title' => 'Back-Office Operations', 'description' => 'Data entry, document processing, claims management, and workflow administration — handled with precision at scale.'],
            ['icon' => '📊', 'title' => 'Finance & Accounting',   'description' => 'Bookkeeping, accounts payable and receivable, payroll processing, and financial reporting by certified professionals.'],
            ['icon' => '💻', 'title' => 'IT & Tech Support',      'description' => 'Level 1–3 helpdesk, infrastructure monitoring, software support, and SLA-driven incident resolution for your users.'],
            ['icon' => '👥', 'title' => 'HR Solutions',           'description' => 'End-to-end HR outsourcing: recruitment, onboarding, payroll administration, and compliance management.'],
            ['icon' => '📣', 'title' => 'Sales & Lead Gen',       'description' => 'Outbound sales campaigns, appointment setting, and lead qualification delivered by trained agents who understand conversion.'],
        ];

        $process = [
            ['title' => 'Discovery call',   'description' => 'A 30-minute consultation to understand your goals, team structure, and pain points.'],
            ['title' => 'Custom proposal',  'description' => 'We design a tailored solution — team size, shift coverage, KPIs, and pricing — within 48 hours.'],
            ['title' => 'Talent selection', 'description' => 'You review candidate profiles and optionally interview finalists before anyone is onboarded.'],
            ['title' => 'Go live',          'description' => 'Your dedicated team is trained, tooled up, and ready to deliver — typically within two weeks.'],
        ];

        $testimonials = [
            ['quote' => 'Wedo transformed our customer service operation. Response times dropped by 40% in the first month and our CSAT scores have never been higher.', 'name' => 'Sarah Reyes',  'role' => 'COO, Manila FinTech',              'initials' => 'SR', 'color' => '#E8291C'],
            ['quote' => 'The back-office team handles 2,000+ documents a day with near-zero error rates. I genuinely forget they\'re not sitting in our office.',        'name' => 'Mark Donovan', 'role' => 'CEO, Sydney Logistics Co.',         'initials' => 'MD', 'color' => '#1A1A1A'],
            ['quote' => 'Our account manager sends a weekly performance report before we even ask. That kind of proactiveness is rare.',                                  'name' => 'Lisa Tanaka',  'role' => 'VP Operations, Tokyo Retail Group', 'initials' => 'LT', 'color' => '#C0200F'],
        ];

        /*
        |──────────────────────────────────────────────
        | CLIENTS
        | logo      = filename inside public/images/
        |             set to null if no logo available
        | logoBg    = background color for the logo box
        |             'white' for logos with white bg
        |             'dark'  for logos with dark bg
        |             'color' for colored bg logos (like accu.jpg)
        |──────────────────────────────────────────────
        */
        $clientGroups = [
            [
                'icon'     => '🏥',
                'category' => 'Healthcare & Medical',
                'clients'  => [
                    [
                        'name'     => 'Alagaan Natin ang Ating Kalusugan',
                        'logo'     => 'akcircle.png',
                        'logoBg'   => 'white',
                        'location' => 'Philippines',
                        'services' => ['Health & Wellness Program', 'IT Solutions'],
                    ],
                    [
                        'name'     => 'Accuteqs Diagnostics',
                        'logo'     => 'accu.jpg',
                        'logoBg'   => 'color',
                        'location' => '257 A. Bonifacio Ave., Brgy. San Jose, Quezon City',
                        'services' => ['Website Development', 'Laboratory System', 'Water Testing System'],
                    ],
                    [
                        'name'     => 'Hamilton Pet Medics Plus Veterinary Clinic and Grooming Inc.',
                        'logo'     => 'Hamilton_full_logo.png',
                        'logoBg'   => 'white',
                        'location' => 'Philippines',
                        'services' => ['Website Development', 'Booking System'],
                    ],
                ],
            ],
            [
                'icon'     => '🏛️',
                'category' => 'Government & Public Sector',
                'clients'  => [
                    [
                        'name'     => 'The City Government of Lipa, Province of Batangas',
                        'logo'     => null,
                        'initials' => 'LG',
                        'logoBg'   => 'red',
                        'location' => 'New City Hall, Marawoy, Lipa City, Batangas',
                        'services' => ['Real Property Tax System', 'Business Permits & Licenses', 'Revenue Collection'],
                    ],
                    [
                        'name'     => 'The Philippine Charity Sweepstakes Office',
                        'logo'     => null,
                        'initials' => 'PCSO',
                        'logoBg'   => 'red',
                        'location' => 'Mandaluyong City, Metro Manila',
                        'services' => ['IT Solutions', 'System Development'],
                    ],
                    [
                        'name'     => 'The Municipal Government of Sto. Tomas, Province of Batangas',
                        'logo'     => null,
                        'initials' => 'MG',
                        'logoBg'   => 'red',
                        'location' => 'Sto. Tomas, Batangas',
                        'services' => ['Government IT System', 'Records Management'],
                    ],
                ],
            ],
            [
                'icon'     => '🏢',
                'category' => 'Hospitality & Private Sector',
                'clients'  => [
                    [
                        'name'     => 'Bauan Plaza Hotel',
                        'logo'     => null,
                        'initials' => 'BP',
                        'logoBg'   => 'dark',
                        'location' => 'Bauan, Batangas',
                        'services' => ['Hotel Management System', 'Website Development'],
                    ],
                    [
                        'name'     => 'Hacienda Buenretiro Inc.',
                        'logo'     => null,
                        'initials' => 'HB',
                        'logoBg'   => 'dark',
                        'location' => 'Philippines',
                        'services' => ['Property Management System', 'IT Solutions'],
                    ],
                    [
                        'name'     => 'Grand Sierra Pines Baguio Hotel',
                        'logo'     => null,
                        'initials' => 'GSP',
                        'logoBg'   => 'dark',
                        'location' => 'Baguio City, Benguet',
                        'services' => ['Hotel Management System', 'Website Development'],
                    ],
                    [
                        'name'     => 'Shawarma Bros',
                        'logo'     => null,
                        'initials' => 'SB',
                        'logoBg'   => 'red',
                        'location' => 'Philippines',
                        'services' => ['POS System', 'Inventory Management'],
                    ],
                ],
            ],
            [
                'icon'     => '🌐',
                'category' => 'Technology & Business',
                'clients'  => [
                    [
                        'name'     => 'Networx Frontier International Inc.',
                        'logo'     => null,
                        'initials' => 'NFI',
                        'logoBg'   => 'dark',
                        'location' => 'Philippines',
                        'services' => ['Network Solutions', 'IT Infrastructure'],
                    ],
                    [
                        'name'     => 'La Herlegui Inc.',
                        'logo'     => null,
                        'initials' => 'LH',
                        'logoBg'   => 'dark',
                        'location' => 'Philippines',
                        'services' => ['Business IT System', 'Website Development'],
                    ],
                ],
            ],
        ];

        return view('home', compact('services', 'process', 'testimonials', 'clientGroups'));
    }
}
