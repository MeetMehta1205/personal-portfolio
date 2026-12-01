<?php
/**
 * ALL PORTFOLIO PROJECTS LIVE HERE.
 * Edit this one file to change both the home-page grid and each details page.
 *
 * Fields (leave a field empty '' / [] and it is simply hidden on the page):
 *   title        Project name
 *   category     technology | business | education   (drives the filter buttons)
 *   thumb        Image used in the grid
 *   images       Slider images on the details page (add more screenshots here)
 *   heading      Big heading above the description
 *   description  Array of paragraphs
 *   client       Client / company
 *   date         Project date, e.g. 'March 2024'
 *   url          Live site, e.g. 'https://example.com'
 *   role         Your role
 *   tech         Array of technologies used
 *   highlights   Array of bullet points (what you built / achieved)
 */
// return [

//   'ghe' => [
//     'title'       => 'Global House Estates (GHE)',
//     'category'    => 'business',
//     'thumb'       => 'assets/img/portfolio/ghe.png',
//     'images'      => ['assets/img/portfolio/ghe.png'],
//     'heading'     => 'Global House Estates | London\'s Premium Independent Estate Agent',
//     'description' => ['People-first property services across London, Manchester and Hong Kong. Sales, lettings, management, investments and sourcing since 2009.'],
//     'client'      => 'Global House Estates (GHE)',
//     'date'        => 'August 2023',
//     'url'         => 'https://globalhouseestates.com/',
//     'role'        => 'Developer',
//     'tech'        => ['HTML', 'CSS', 'JavaScript', 'PHP', 'WordPress'],
//     'highlights'  => ['Analysed the existing website and made some design improvements.', 'Improved the homepage search functionality.'],
//   ],

//   'ultimate-player' => [
//     'title'       => 'Ultimate Player',
//     'category'    => 'education',
//     'thumb'       => 'assets/img/portfolio/ultimateplayer.png',
//     'images'      => ['assets/img/portfolio/ultimateplayer.png'],
//     'heading'     => 'Ultimate Player HQ | The Ultimate Football Training Platform',
//     'description' => ['Level up your skills with Ultimate Football Training Platform. Access expert training, drills, and resources designed for every player.'],
//     'client'      => 'Ultimate Player',
//     'date'        => 'May 2023',
//     'url'         => 'https://ultimateplayerhq.com/',
//     'role'        => 'Full Stack Developer',
//     'tech'        => ['HTML', 'CSS', 'JavaScript', 'PHP', 'WordPress'],
//     'highlights'  => ['Developed new features for the training session platform.', 'Improved user experience for the multilingual site and currency handling.'],
//   ],

//   'multicollab' => [
//     'title'       => 'Multicollab',
//     'category'    => 'technology',
//     'thumb'       => 'assets/img/portfolio/multicollab.png',
//     'images'      => ['assets/img/portfolio/multicollab.png'],
//     'heading'     => 'Multicollab — Google Docs Style Editorial Commenting & Suggestions for WordPress and Gutenberg',
//     'description' => ['Discover seamless real-time WordPress editorial collaboration with Multicollab. Explore its collaborative features that elevate editorial workflows and maximize efficiency.'],
//     'client'      => 'Multidots',
//     'date'        => 'April 2022',
//     'url'         => 'https://www.multicollab.com/',
//     'role'        => 'Plugin Developer',
//     'tech'        => ['PHP', 'WordPress', 'JavaScript', 'React', 'Gutenberg', 'Plugin Development'],
//     'highlights'  => ['Worked on the development of the enhancing the suggestions and comments features.', 'Improved the translation and multilingual support for the plugin.'],
//   ],

//   'choice' => [
//     'title'       => 'CHOICE',
//     'category'    => 'business',
//     'thumb'       => 'assets/img/portfolio/choice.png',
//     'images'      => ['assets/img/portfolio/choice.png'],
//     'heading'     => 'CHOICE | Independent Product Reviews & Consumer Advocacy',
//     'description' => ['Independent product tests, expert reviews and practical buying advice from CHOICE. Explore our consumer rights advice and advocacy to help you buy confidently and get a fair deal.'],
//     'client'      => 'CHOICE',
//     'date'        => 'June 2026',
//     'url'         => 'https://www.choice.com.au/',
//     'role'        => 'Sr. Web Engineer',
//     'tech'        => ['PHP', 'WordPress VIP', 'WooCommerce', 'Accessibility', 'Google Analytics', 'Google Tag Manager'],
//     'highlights'  => ['Worked on the development of new features and improvements for the CHOICE website.', 'Improved the performance and accessibility of the website.', 'Improvement for the google analytics and tag manager implementation for better tracking and reporting.'],
//   ],

//   'saucal' => [
//     'title'       => 'Saucal',
//     'category'    => 'technology',
//     'thumb'       => 'assets/img/portfolio/saucal.png',
//     'images'      => ['assets/img/portfolio/saucal.png'],
//     'heading'     => 'Saucal - Your Expert WooCommerce Developers',
//     'description' => ['Saucal is a certified WooCommerce development agency. We develop, support, and maintain the largest stores and extensions powered by WooCommerce.'],
//     'client'      => 'Saucal',
//     'date'        => 'March 2024',
//     'url'         => 'https://saucal.com/',
//     'role'        => 'Web Developer',
//     'tech'        => ['HTML', 'CSS', 'PHP', 'WordPress', 'JavaScript', 'React'],
//     'highlights'  => ['Worked on the development of the website and improved the user experience.', 'Improved the code quality and performance of the website.', 'Followed the coding standards and best practices for the development.'],
//   ],

//   'cyberlessons' => [
//     'title'       => 'CyberLessons',
//     'category'    => 'education',
//     'thumb'       => 'assets/img/portfolio/cyberlessons.png',
//     'images'      => ['assets/img/portfolio/cyberlessons.png'],
//     'heading'     => 'Cyber Security Online Learning Platform - Cyber Lessons',
//     'description' => ['Discover cyber security online learning platform. Join now to learn safely with expert guidance. Ideal for beginners and pros alike! Visit Cyber Security.'],
//     'client'      => 'CyberLessons',
//     'date'        => 'October 2023',
//     'url'         => 'https://cyberlessons.net/',
//     'role'        => 'Web Developer',
//     'tech'        => ['JavaScript', 'PHP', 'Theme Development', 'WordPress', 'LearnDash LMS'],
//     'highlights'  => ['Worked on the development of the website and improved the user experience.', 'Created custom LearnDash LMS features for the quizzes and it\'s results.', 'Improved the code quality and performance of the website.'],
//   ],

//   'bid-solutions' => [
//     'title'       => 'Bid Solutions',
//     'category'    => 'business',
//     'thumb'       => 'assets/img/portfolio/bidsolutions.png',
//     'images'      => ['assets/img/portfolio/bidsolutions.png'],
//     'heading'     => 'Bid Solutions',
//     'description' => ['The pioneers of bid and proposal recruitment since 2002. Permanent hires, next-day contract bid support, bid writing, training and global salary data.'],
//     'client'      => 'Bid Solutions',
//     'date'        => 'April 2025',
//     'url'         => 'https://bidsolutions.com/',
//     'role'        => 'Team Lead & Full Stack Developer',
//     'tech'        => ['PHP', 'WordPress', 'JavaScript', 'Gutenberg', 'SEO', 'Accessibility'],
//     'highlights'  => ['Worked on the bidding vendor profile management and algorithm for the bid matching and recommendations.', 'Improved the performance and accessibility of the website.'],
//   ],

//   'angelleye' => [
//     'title'       => 'AngellEYE',
//     'category'    => 'technology',
//     'thumb'       => 'assets/img/portfolio/angelleye.png',
//     'images'      => ['assets/img/portfolio/angelleye.png'],
//     'heading'     => 'Certified PayPal Developer | Official PayPal Partner',
//     'description' => ['Angell EYE is a certified PayPal developer, official PayPal partner, 3-time star developer award winner, and a PayPal Ambassador.'],
//     'client'      => 'AngellEYE',
//     'date'        => 'September 2025',
//     'url'         => 'https://www.angelleye.com/',
//     'role'        => 'Backend Developer',
//     'tech'        => ['PHP', 'PayPal API', 'PayPal SDK', 'Payment Gateway Integration'],
//     'highlights'  => ['Worked on the PayPal Library and SDK for the PayPal API integration.', 'Improved the code quality and performance of the library.', 'Followed the coding standards and best practices for the development.'],
//   ],

//   'discovery-sage' => [
//     'title'       => 'Discovery Sage',
//     'category'    => 'education',
//     'thumb'       => 'assets/img/portfolio/discovery-sage.png',
//     'images'      => ['assets/img/portfolio/discovery-sage.png'],
//     'heading'     => 'Discovery Sage',
//     'description' => ['Efficient problem-solving, insightful market analysis, and actionable plans made the consulting invaluable to our business\'s success.'],
//     'client'      => 'Discovery Sage',
//     'date'        => 'July 2024',
//     'url'         => 'https://discoverysage.com/',
//     'role'        => 'Team Lead',
//     'tech'        => ['HTMl', 'CSS', 'JavaScript', 'PHP', 'WordPress'],
//     'highlights'  => ['Managed the development team and improved the project management process.', 'Ensured code quality and maintainability.'],
//   ],

// ];
