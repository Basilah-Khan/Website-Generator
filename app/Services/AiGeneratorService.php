<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * AI Generator Service
 *
 * Enhanced generation for parsing natural language prompts and creating website data.
 */
class AiGeneratorService
{
    private const COLORS = [
        'red'     => '#ef4444',
        'blue'    => '#3b82f6',
        'green'   => '#22c55e',
        'yellow'  => '#eab308',
        'orange'  => '#f97316',
        'purple'  => '#a855f7',
        'pink'    => '#ec4899',
        'teal'    => '#14b8a6',
        'indigo'  => '#6366f1',
        'cyan'    => '#06b6d4',
        'lime'    => '#84cc16',
        'emerald' => '#10b981',
        'rose'    => '#f43f5e',
        'amber'   => '#f59e0b',
        'slate'   => '#64748b',
        'violet'  => '#8b5cf6',
        'gold'    => '#ffd700',
        'silver'  => '#c0c0c0',
        'navy'    => '#000080',
    ];

    private const TEMPLATES = ['modern', 'dark', 'corporate'];

    public function generate(string $businessName, string $businessType, string $description): array
    {
        $styles = $this->extractStyleInfo($description);
        $template = $this->chooseTemplate($businessType, $styles['theme'], $description);
        $content = $this->generateContent($businessName, $businessType, $description, $template, $styles);

        return [
            'template'      => $template,
            'styles'        => $styles,
            'website_title' => $content['website_title'],
            'tagline'       => $content['tagline'],
            'about_section' => $content['about_section'],
            'services'      => $content['services'],
        ];
    }

    public function generateFromChat(string $prompt): array
    {
        $info = $this->extractBusinessInfo($prompt);
        $generated = $this->generate($info['business_name'], $info['business_type'], $info['description']);

        return [
            'business_name' => $info['business_name'],
            'business_type' => $info['business_type'],
            'description'   => $info['description'],
            ...$generated,
        ];
    }

    private function extractBusinessInfo(string $prompt): array
    {
        $lowercasePrompt = strtolower($prompt);

        // Extract Business Name
        $name = 'My Business';
        if (preg_match('/(?:called|named|for)\s+([a-z0-9\s]+?)(?:\s+(?:with|for|a|an|is)|$)/i', $prompt, $matches)) {
            $name = trim($matches[1]);
        }

        // Extract Business Type
        $types = ['restaurant', 'tech', 'retail', 'healthcare', 'education', 'fitness', 'real estate', 'legal', 'gym', 'startup', 'store', 'clinic', 'spa', 'portfolio', 'agency', 'bakery', 'cafe'];
        $type = 'service';
        foreach ($types as $t) {
            if (str_contains($lowercasePrompt, $t)) {
                $type = $t;
                break;
            }
        }

        return [
            'business_name' => ucwords($name),
            'business_type' => ucfirst($type),
            'description'   => "A professional {$type} business providing top-tier solutions.",
        ];
    }

    private function extractStyleInfo(string $prompt): array
    {
        $lowercasePrompt = strtolower($prompt);

        $theme = 'light';
        if (str_contains($lowercasePrompt, 'dark')) $theme = 'dark';
        if (str_contains($lowercasePrompt, 'minimal')) $theme = 'minimal';
        if (str_contains($lowercasePrompt, 'colorful')) $theme = 'colorful';

        // Extract Primary Color
        $primaryColor = null;
        foreach (self::COLORS as $name => $hex) {
            if (str_contains($lowercasePrompt, $name)) {
                $primaryColor = $hex;
                break;
            }
        }
        
        // Fallback or default colors based on theme
        if (!$primaryColor) {
            $primaryColor = ($theme === 'dark') ? '#6366f1' : '#4f46e5';
        }

        $navbarColor = ($theme === 'dark') ? '#111827' : 'white';
        if (preg_match('/([a-z]+)\s+navbar/i', $prompt, $matches)) {
            $colorName = strtolower($matches[1]);
            $navbarColor = self::COLORS[$colorName] ?? $colorName;
        }

        $footerColor = ($theme === 'dark') ? '#030712' : '#f8fafc';
        if (preg_match('/([a-z]+)\s+footer/i', $prompt, $matches)) {
            $colorName = strtolower($matches[1]);
            $footerColor = self::COLORS[$colorName] ?? $colorName;
        }

        return [
            'theme'         => $theme,
            'primary_color' => $primaryColor,
            'navbar_color'  => $navbarColor,
            'footer_color'  => $footerColor,
            'accent_color'  => $this->getAccentColor($primaryColor),
        ];
    }

    private function getAccentColor(string $primary): string
    {
        // Simple logic to provide a contrast or complementary color
        return $primary === '#ef4444' ? '#f97316' : '#a855f7';
    }

    private function chooseTemplate(string $type, string $theme, string $prompt): string
    {
        $type = strtolower($type);
        $prompt = strtolower($prompt);
        
        // Specific triggers
        if (str_contains($prompt, 'modern')) return 'modern';
        if (str_contains($prompt, 'corporate')) return 'corporate';
        if (str_contains($prompt, 'dark')) return 'dark';

        // Type based defaults with some randomness for variety
        if (str_contains($type, 'gym') || str_contains($type, 'fitness') || str_contains($type, 'startup')) {
            return collect(['dark', 'modern'])->random();
        }
        
        if (str_contains($type, 'legal') || str_contains($type, 'healthcare') || str_contains($type, 'clinic')) {
            return collect(['corporate', 'modern'])->random();
        }

        // Randomly pick for generic types to ensure variety
        return collect(self::TEMPLATES)->random();
    }

    private function generateContent(string $name, string $type, string $description, string $template, array $styles): array
    {
        $variations = [
            'taglines' => [
                "Empowering your future with elite {$type} expertise.",
                "The gold standard for {$type} in your area.",
                "Innovating the {$type} industry, one client at a time.",
                "Your trusted partner for all things {$type}.",
                "Where quality meets passion in {$type}.",
            ],
            'about_headers' => [
                "Our Journey",
                "Why Choose {$name}?",
                "Professional Excellence",
                "About Our Mission",
            ]
        ];

        return [
            'website_title' => "{$name} | Professional {$type}",
            'tagline'       => collect($variations['taglines'])->random(),
            'about_header'  => collect($variations['about_headers'])->random(),
            'about_section' => "At {$name}, we specialize in {$type}. {$description} We pride ourselves on delivering exceptional results through innovation, integrity, and a deep commitment to our clients' success.",
            'services'      => $this->inferServices($type),
        ];
    }

    private function inferServices(string $businessType): array
    {
        $type = strtolower($businessType);

        $map = [
            'restaurant'   => ['Award-Winning Menu', 'Exclusive Terrace', 'Private Events', 'Artisanal Cocktails'],
            'tech'         => ['Next-Gen Software', 'AI Integration', 'Cloud Platforms', 'Cyber Security'],
            'gym'          => ['Elite Training', 'Crossfit Zone', 'Nutritional Planning', 'Spa & recovery'],
            'healthcare'   => ['Specialist Care', 'Advanced Screening', 'Holistic Wellness', '24/7 Support'],
            'legal'        => ['Strategic Advice', 'Dispute Resolution', 'Asset Protection', 'Legal Audits'],
            'portfolio'    => ['Brand Identity', 'Product Design', 'Visual Storytelling', 'User Experience'],
        ];

        foreach ($map as $keyword => $services) {
            if (str_contains($type, $keyword)) {
                return $services;
            }
        }

        return ['Strategic Planning', 'Operational Excellence', 'Customer Success', 'Digital Transformation'];
    }
}
