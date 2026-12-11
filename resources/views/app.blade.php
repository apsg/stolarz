<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Schody i Drzwi Piotr Jędrzejewski to rodzinna pracownia stolarska w Lnianie. Wykonujemy drewniane schody, drzwi, kuchnie i meble na wymiar.">
        <meta name="author" content="Schody i Drzwi Piotr Jędrzejewski">
        <meta name="robots" content="index, follow">
        <link rel="alternate" type="text/plain" href="/llms.txt" title="Informacje o firmie dla agentów AI">
        <script type="application/ld+json">
            {
                "@@context": "https://schema.org",
                "@type": "HomeAndConstructionBusiness",
                "name": "Schody i Drzwi Piotr Jędrzejewski",
                "url": "https://stolarzpj.pl",
                "description": "Rodzinna pracownia stolarska w Lnianie. Wykonanie i montaż drewnianych schodów, drzwi, kuchni oraz mebli na wymiar.",
                "telephone": "+48 664 014 532",
                "email": "stolarzpj@wp.pl",
                "foundingDate": "2016",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Sportowa 24",
                    "postalCode": "86-141",
                    "addressLocality": "Lniano",
                    "addressCountry": "PL"
                },
                "knowsAbout": [
                    "schody drewniane",
                    "drzwi drewniane",
                    "kuchnie na wymiar",
                    "meble na wymiar",
                    "stolarstwo"
                ]
            }
        </script>

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
        <link rel="shortcut icon" href="/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="Stolarz Piotr Jędrzejewski" />
        <link rel="manifest" href="/site.webmanifest" />

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
