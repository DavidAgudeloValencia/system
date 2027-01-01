<?php

return [
    'common' => [
        'kicker' => 'LEGAL / SYSTEMFORMS',
        'updated_label' => 'LAST UPDATED',
        'updated' => 'JANUARY 1, 2027',
        'version' => 'VERSION 1.0',
        'back_home' => '← BACK TO HOME',
        'index_title' => 'CONTENTS',
        'other_docs' => 'LEGAL DOCUMENTS',
        'contact_fallback' => 'Questions about this document? Write to us at',
        'operator' => 'OPERATED BY DAVID AGUDELO VALENCIA · COLOMBIA',
        'labels' => [
            'terms' => 'TERMS',
            'privacy' => 'PRIVACY',
            'cookies' => 'COOKIES',
            'notice' => 'LEGAL NOTICE',
        ],
        'titles' => [
            'terms' => 'Terms and Conditions',
            'privacy' => 'Privacy Policy',
            'cookies' => 'Cookie Policy',
            'notice' => 'Legal Notice',
        ],
    ],

    'documents' => [
        'terms' => [
            'number' => '001',
            'label' => 'TERMS AND CONDITIONS',
            'title' => 'terms and conditions.',
            'summary' => 'These terms govern access to and use of SystemForms, a free platform to create, publish and analyze anonymous surveys. By creating an account or using the service you accept them.',
            'sections' => [
                [
                    'title' => 'Purpose and acceptance',
                    'paragraphs' => [
                        'SystemForms (“the Platform”) is a web application operated by David Agudelo Valencia (“SystemForms”, “we”), an individual based in Colombia, reachable at david.agudelo.valencia@gmail.com.',
                        'The service lets registered users create surveys, publish them through public links and review their results; respondents can answer without creating an account.',
                        'By registering, accessing or using the Platform you accept these Terms and Conditions together with the Privacy Policy and the Cookie Policy. If you do not agree, do not use the service. You must be at least 18 years old or have legal capacity; minors require authorization from their legal representative.',
                    ],
                ],
                [
                    'title' => 'Service description and limits',
                    'paragraphs' => [
                        'The service is free and provided “as is” and “as available”. We do not guarantee that it is error-free or uninterrupted.',
                        'To keep the service sustainable and secure we apply limits known in advance:',
                    ],
                    'items' => [
                        'Up to 10 active surveys per user.',
                        'Up to 30 questions per survey and 10 options per question.',
                        'Up to 500 responses per survey.',
                        'Maximum lifetime of 30 days per survey.',
                        'After expiry there is a 7-day grace period to review or export results; afterwards the survey and its responses are automatically deleted by a scheduled process that runs hourly.',
                    ],
                ],
                [
                    'title' => 'Account, security and deletion',
                    'paragraphs' => [
                        'You are responsible for keeping your credentials confidential and for all activity performed from your account. We recommend a strong password and enabling two-factor authentication when available.',
                        'You may delete your account from your profile settings. Deletion is irreversible and cascades to your surveys and their associated responses.',
                        'We may suspend or cancel accounts in case of abuse, fraud, impersonation or breach of these Terms, without prejudice to any legal actions available.',
                    ],
                ],
                [
                    'title' => 'Survey creator responsibilities',
                    'paragraphs' => [
                        'Whoever creates a survey is solely responsible for its content, purpose, legality and lawful basis, as well as for any processing of personal data carried out through its questions.',
                        'If a survey collects personal data (identification, contact, health, sensitive data, information about minors, etc.), the creator must inform respondents beforehand and obtain any authorizations required by applicable law. SystemForms acts only as a technology hosting and processing provider.',
                        'Creating surveys for phishing, impersonation, harassment, discrimination, sexual content involving minors, illegal activities or collection of sensitive data without legal compliance is prohibited.',
                    ],
                ],
                [
                    'title' => 'Anonymous responses and technical limitations',
                    'paragraphs' => [
                        'Responses are received through public links with hard-to-guess tokens. We do not request the respondent\'s name, email or account, and we do not associate the response with their identity.',
                        'We apply anti-bot and anti-duplicate measures without storing personal data (honeypot field, signed minimum fill time and HMAC hash of the submission token). However, we cannot guarantee that a person answers only once: they could do so from different browsers or devices.',
                        'Creators must not attempt to re-identify respondents or use responses for purposes other than those disclosed.',
                    ],
                ],
                [
                    'title' => 'Prohibited conduct',
                    'paragraphs' => [
                        'By using the Platform you agree not to:',
                    ],
                    'items' => [
                        'Access or attempt to access surveys, accounts or data belonging to other users.',
                        'Bypass, disable or circumvent security measures, rate limits or anti-bot controls.',
                        'Automate the mass creation of accounts, surveys or responses.',
                        'Introduce malware or harmful code, or interfere with the operation of the service.',
                        'Use the Platform for unlawful purposes or to infringe third-party rights.',
                    ],
                ],
                [
                    'title' => 'Intellectual property',
                    'paragraphs' => [
                        'The Platform (code, design, brand, texts, interface and graphic elements) is owned by David Agudelo Valencia or used with authorization. These Terms do not transfer any rights to you; we grant only a limited, non-exclusive, revocable and non-transferable license to use it as agreed herein.',
                        'Surveys and their responses belong to their respective creators and respondents. Creators grant SystemForms a limited technical license to host, process and display that content solely to provide the service.',
                    ],
                ],
                [
                    'title' => 'Availability and limitation of liability',
                    'paragraphs' => [
                        'We do not guarantee continuous availability, freedom from errors or indefinite retention of information: surveys and responses are automatically deleted according to the stated periods. We recommend exporting your results as CSV before expiry.',
                        'To the maximum extent permitted by law, we will not be liable for indirect damages, loss of profit, loss of data or responses, or for third-party use of the results.',
                        'Nothing in this section excludes liability for willful misconduct or gross negligence, nor affects non-waivable consumer rights.',
                    ],
                ],
                [
                    'title' => 'Third-party links and services',
                    'paragraphs' => [
                        'The Platform may link to external sites (for example LinkedIn) and relies on infrastructure providers such as Laravel Cloud and the fonts.bunny.net typography service. Some pages display ads served by Google AdSense (Google LLC), a third-party advertising service with its own policies. We do not control third-party content or policies; their use is governed by their own terms.',
                    ],
                ],
                [
                    'title' => 'Changes and service suspension',
                    'paragraphs' => [
                        'We may update these Terms by publishing the current version with its date on this page. Continued use of the service after a change implies acceptance; if you disagree, you must stop using it.',
                        'We may suspend or terminate the service, in whole or in part, for maintenance, security reasons, force majeure or operational decisions. As this is a free service, please keep copies of your results.',
                    ],
                ],
                [
                    'title' => 'Governing law and dispute resolution',
                    'paragraphs' => [
                        'These Terms are governed by the laws of the Republic of Colombia. Before resorting to courts, we invite you to write to us to seek an amicable solution.',
                        'Any dispute shall be submitted to the competent courts of Colombia. Where applicable, consumers may contact the Superintendence of Industry and Commerce (Superintendencia de Industria y Comercio).',
                    ],
                ],
                [
                    'title' => 'Contact',
                    'paragraphs' => [
                        'For questions about these Terms write to david.agudelo.valencia@gmail.com with the subject “Legal – Terms”, or reach the owner via LinkedIn (linkedin.com/in/david-agudelo-valencia).',
                    ],
                ],
            ],
        ],

        'privacy' => [
            'number' => '002',
            'label' => 'PRIVACY POLICY',
            'title' => 'privacy policy.',
            'summary' => 'We explain what data we process on SystemForms, for what purposes, with whom we share it, how long we keep it and how you can exercise your rights as a data subject.',
            'sections' => [
                [
                    'title' => 'Data controller',
                    'paragraphs' => [
                        'The data controller is David Agudelo Valencia, an individual domiciled in Colombia, operator of SystemForms. Contact and data protection channel: david.agudelo.valencia@gmail.com.',
                    ],
                ],
                [
                    'title' => 'Legal framework and principles',
                    'paragraphs' => [
                        'We process personal data in accordance with Colombian Law 1581 of 2012, Decree 1377 of 2013 (compiled in Decree 1074 of 2015) and other applicable Colombian data protection rules.',
                        'We apply the principles of purpose, necessity, proportionality, minimization, quality, security, transparency and demonstrated responsibility. For public surveys we apply strict minimization: we do not ask respondents for identifying data.',
                    ],
                ],
                [
                    'title' => 'Registered user data (creators)',
                    'paragraphs' => [
                        'When you create an account we process: name, email address, password stored as a hash, language preference, registration date and date of acceptance of the terms, and minimal technical session data (necessary cookies, IP address in security logs). If you enable optional features such as two-factor authentication, we process the data required for them.',
                        'Purposes: create and manage your account, authenticate you, keep the Platform secure, enforce usage limits, provide support, respond to legal requirements and send communications strictly related to the service.',
                        'Legal basis: performance of the contractual relationship arising from these Terms, your consent where applicable and compliance with legal obligations.',
                    ],
                ],
                [
                    'title' => 'Respondent data (responses)',
                    'paragraphs' => [
                        'Answering a survey does not require an account. We do not request name, email or phone number, and we do not link the response to the respondent\'s identity.',
                        'We store answers in JSON format, the submission date and time, and an HMAC hash of the random submission token used solely to prevent duplicate submissions; this hash is not reversible and does not identify the person.',
                        'We do not store your IP address together with responses. The IP is used transiently in the cache to limit abuse (maximum views and submissions per minute) and may appear in server technical logs for security and diagnostics for a limited period.',
                        'Questions are defined by each creator. Do not submit sensitive, financial or unnecessary data if you have not been informed of its purpose.',
                    ],
                ],
                [
                    'title' => 'Cookies and similar technologies',
                    'paragraphs' => [
                        'We use cookies necessary for the session, CSRF protection and language preference, as well as Google AdSense (Google LLC) advertising cookies and identifiers, which may use data such as your IP address, browser type and pages visited to display ads and measure their performance. Google AdSense does not receive the content of your responses and cannot access form fields. See the Cookie Policy for details and for how to opt out of ad personalization.',
                    ],
                ],
                [
                    'title' => 'Data retention',
                    'paragraphs' => [
                        'Account: while it remains active. If you delete your account, your surveys and associated responses are deleted in cascade.',
                        'Surveys and responses: maximum lifetime of 30 days plus a 7-day grace period for review and export. At the end of that period they are automatically deleted by the scheduled surveys:purge-expired task, which runs hourly.',
                        'Sessions and cache: the session expires after 120 minutes of inactivity and the public survey cache lasts up to 300 seconds.',
                        'Technical logs and operational copies of the infrastructure provider: retained for the limited time that provider handles them for security, availability and backup purposes.',
                    ],
                ],
                [
                    'title' => 'Processors and international transfers',
                    'paragraphs' => [
                        'To operate the service we rely on providers acting as data processors: Laravel Cloud (application and database hosting, with servers outside Colombia, typically in the United States), fonts.bunny.net (font delivery), GitHub (source code hosting) and the transactional email provider configured for notifications. Advertising is served by Google AdSense (Google LLC), which acts as an independent third party and processes technical and usage data under its own policies.',
                        'By using the Platform you authorize the international transfers strictly necessary to operate the service, pursuant to Article 26 of Law 1581 of 2012. We apply reasonable technical and contractual safeguards to protect the information.',
                    ],
                ],
                [
                    'title' => 'Security measures',
                    'paragraphs' => [
                        'We implement HTTPS on all communications, secure password hashing, per-user isolation through authorization policies, server-side validation, rate limiting, non-guessable public tokens, honeypot fields and request size controls. No system is completely secure, so we cannot guarantee absolute security.',
                    ],
                ],
                [
                    'title' => 'Your rights as a data subject',
                    'paragraphs' => [
                        'Under Law 1581 of 2012 you have the right to know, update and rectify your data; request proof of authorization; be informed about its use; revoke authorization or request suppression when processing does not comply with the law; access your data free of charge; and file complaints with the Superintendence of Industry and Commerce.',
                        'To exercise them, write to david.agudelo.valencia@gmail.com with the subject “Personal data”, stating your name, ID document, specific request and contact details. We will answer inquiries within 15 business days and claims within 15 business days, extendable by 8 additional business days with notice of the reason, in accordance with applicable law.',
                        'If you are not satisfied, you may file a complaint with the Superintendence of Industry and Commerce (www.sic.gov.co).',
                    ],
                ],
                [
                    'title' => 'Minors',
                    'paragraphs' => [
                        'Account creation is intended for persons 18 or older or with legal capacity. We do not knowingly collect data from minors. If a creator targets a survey at minors, they must have authorization from their legal representatives.',
                    ],
                ],
                [
                    'title' => 'Changes to this policy',
                    'paragraphs' => [
                        'We may update this policy to reflect legal or operational changes. We will publish the current version with its update date on this page; material changes will also be announced on the Platform.',
                        'For any privacy or data protection question, contact us at david.agudelo.valencia@gmail.com.',
                    ],
                ],
            ],
        ],

        'cookies' => [
            'number' => '003',
            'label' => 'COOKIE POLICY',
            'title' => 'cookie policy.',
            'summary' => 'Which cookies and technical storage SystemForms uses, what they are for and how you can control them. Includes technical cookies and Google AdSense advertising.',
            'sections' => [
                [
                    'title' => 'What cookies are',
                    'paragraphs' => [
                        'Cookies are small files stored by your browser when you visit a website. They allow information to be remembered between requests, such as whether you are logged in or the language you chose. Similar technologies also exist, such as browser local storage or server-side session cookies.',
                    ],
                ],
                [
                    'title' => 'Cookies we use',
                    'paragraphs' => [
                        'SystemForms uses only technical cookies necessary for its operation:',
                    ],
                    'items' => [
                        'systemforms_session — Laravel session cookie: keeps you logged in, temporary messages, language preference and security token. Expires after 120 minutes of inactivity unless you check “Remember me”.',
                        'XSRF-TOKEN — cross-site request forgery (CSRF) protection cookie used by forms. Approximate duration: 2 hours.',
                        'remember_web_* — optional cookie created only if you check “Remember me” when logging in; keeps the session for an extended period (up to 400 days) until you log out or delete it.',
                        'Language preference (ES/EN) — stored in the server session; no additional tracking cookie is set.',
                    ],
                ],
                [
                    'title' => 'Purposes and legal basis',
                    'paragraphs' => [
                        'These cookies are strictly necessary to provide the requested service (login, form protection, language memory) and to keep the Platform secure. Optional “Remember me” cookies are enabled only if you choose so.',
                    ],
                ],
                [
                    'title' => 'Third-party cookies and services',
                    'paragraphs' => [
                        'We use necessary technical cookies and, on pages that display ads, Google AdSense (Google LLC) cookies and identifiers. Typography is loaded from fonts.bunny.net, a service that does not set tracking cookies; like any external resource request, that provider may receive your IP address to deliver the fonts.',
                    ],
                ],
                [
                    'title' => 'Google AdSense advertising',
                    'paragraphs' => [
                        'On the home page and each public survey page we may display ads served by Google AdSense. To deliver and measure those ads, Google may use its own cookies (such as IDE or DoubleClick cookies), device identifiers and technical data such as your IP address, browser, language and pages visited. Ads appear in blocks separate from the content and never cover the form or prevent you from responding.',
                        'Google may show personalized ads based on your visits to this or other websites. You can opt out of ad personalization at https://adssettings.google.com and see how Google uses data at https://policies.google.com/technologies/partner-sites. If you block these cookies in your browser, ads may not be shown or may not be personalized.',
                        'Google AdSense cannot access the data you type inside a survey or the results stored by SystemForms; the advertising script only knows the public page you are viewing and technical data from your browser.',
                    ],
                ],
                [
                    'title' => 'How to manage or disable cookies',
                    'paragraphs' => [
                        'You can block or delete cookies from your browser settings (Chrome, Firefox, Safari, Edge or others). Note that disabling necessary cookies will prevent logging in and using the dashboard, although answering public surveys still works without logging in (it requires the form security cookie).',
                        'Logging out or clearing your browser cookies will remove the session information stored on your device.',
                    ],
                ],
                [
                    'title' => 'Changes and contact',
                    'paragraphs' => [
                        'We may update this Cookie Policy when the technologies used change; we will publish the current version with its date on this page. For questions write to david.agudelo.valencia@gmail.com.',
                    ],
                ],
            ],
        ],

        'notice' => [
            'number' => '004',
            'label' => 'LEGAL NOTICE',
            'title' => 'legal notice.',
            'summary' => 'General information about the owner and the SystemForms website, access conditions, intellectual property and responsibility for content and links.',
            'sections' => [
                [
                    'title' => 'Owner identification',
                    'paragraphs' => [
                        'Owner and operator of the site: David Agudelo Valencia, an individual domiciled in Colombia. Contact email: david.agudelo.valencia@gmail.com. Professional profile: linkedin.com/in/david-agudelo-valencia.',
                        'Service name: SystemForms.',
                    ],
                ],
                [
                    'title' => 'Purpose of the site',
                    'paragraphs' => [
                        'SystemForms is a web platform that allows creating anonymous surveys, publishing them through public links and reviewing results, with usage limits and automatic expiration. The site is informative and operational; use of the service is also governed by the Terms and Conditions and the Privacy Policy.',
                    ],
                ],
                [
                    'title' => 'Access and use of the site',
                    'paragraphs' => [
                        'Access to the site is free and does not require registration to view the home page or answer a public survey. You access at your own risk and agree to use the site lawfully and diligently, without actions that could damage it, overload it or prevent its normal operation.',
                    ],
                ],
                [
                    'title' => 'Intellectual property',
                    'paragraphs' => [
                        'Site content (texts, source code, design, interface, brand and graphic elements) belongs to David Agudelo Valencia or is used with authorization, and is protected by applicable intellectual property law. Reproduction, distribution, public communication or transformation without prior written authorization is prohibited, except for uses permitted by law.',
                        'Surveys and responses created by users belong to their respective owners and are not property of SystemForms, which only hosts and processes them to provide the service.',
                    ],
                ],
                [
                    'title' => 'Responsibility for content and links',
                    'paragraphs' => [
                        'The creator of each survey is responsible for its content and for any data processing carried out. SystemForms does not necessarily endorse opinions or data collected in third-party surveys and is not liable for damages arising from reliance on them.',
                        'The site may include links to external pages, such as LinkedIn. We are not responsible for the content, security or policies of third-party sites.',
                    ],
                ],
                [
                    'title' => 'Personal data protection',
                    'paragraphs' => [
                        'Processing of personal data is governed by the Privacy Policy and the Cookie Policy. For any related matter write to david.agudelo.valencia@gmail.com.',
                    ],
                ],
                [
                    'title' => 'Governing law',
                    'paragraphs' => [
                        'This site is governed by the laws of the Republic of Colombia. Any dispute shall be submitted to the competent courts of Colombia, without prejudice to rights granted to consumers by law.',
                    ],
                ],
            ],
        ],
    ],
];
