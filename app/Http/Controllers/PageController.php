<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'pageTitle' => 'Wear Fusion',
            'hero' => [
                'heading' => 'Shop smarter with AI-powered clothing selection.',
                'subheading' => 'Wear Fusion helps online shoppers choose the best outfit by comparing looks, analyzing fit, and recommending the styles that suit them.',
                'actionText' => 'Go to Blog',
                'actionUrl' => route('blog.index'),
            ],
            'features' => [
                ['title' => 'AI outfit suggestions', 'text' => 'Upload a photo and let our AI recommend clothes that look great on you.'],
                ['title' => 'Personal fit confidence', 'text' => 'Choose the right styles with smart guidance instead of guesswork.'],
                ['title' => 'Fast online checkout', 'text' => 'Shop, select, and order with a smooth online experience designed for fashion.'],
                ['title' => 'Style streaks', 'text' => 'Discover looks that match your taste, season, and mood in seconds.'],
            ],
            'menuItems' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Contact us', 'route' => 'contact'],
                ['label' => 'Help', 'route' => 'help'],
            ],
            'footerText' => 'Wear Fusion — AI-powered fashion shopping for confident choices.',
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'pageTitle' => 'About Wear Fusion',
            'menuItems' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Contact us', 'route' => 'contact'],
                ['label' => 'Help', 'route' => 'help'],
            ],
            'content' => [
                'heading' => 'AI-first online clothing shopping.',
                'paragraphs' => [
                    'Wear Fusion is creating a fashion shopping experience with AI that helps customers choose the best clothes for their look and lifestyle.',
                    'Upload an image, explore curated outfit suggestions, and let smart recommendations guide your order so you aren’t guessing what fits or looks best.',
                    'Our platform blends style signals, fit suggestions, and trend intelligence so shoppers can buy faster and feel more confident in every choice.',
                ],
                'stats' => [
                    ['label' => 'AI looks reviewed', 'value' => '200K+'],
                    ['label' => 'Fast matches', 'value' => '3 sec'],
                    ['label' => 'Confidence score', 'value' => 'High'],
                ],
            ],
            'footerText' => 'Wear Fusion — bringing AI to online fashion discovery.',
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'pageTitle' => 'Contact Wear Fusion',
            'menuItems' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Contact us', 'route' => 'contact'],
                ['label' => 'Help', 'route' => 'help'],
            ],
            'contact' => [
                'heading' => 'Start your Wear Fusion demo',
                'paragraph' => 'Have a fashion shopping idea or want to see our AI clothing finder in action? Contact Faheem Raza and we’ll help you bring the online shopping experience to life.',
                'email' => 'hello@wearfusion.example',
                'phone' => '+1 (555) 014-2100',
                'helpText' => 'Whether you need product styling, brand strategy, or onboarding support, our team is here to help you launch with clarity and speed.',
            ],
            'footerText' => 'Reach out to Wear Fusion for an AI shopping preview.',
        ]);
    }

    public function help(): View
    {
        return view('pages.help', [
            'pageTitle' => 'Help & Support',
            'menuItems' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Contact us', 'route' => 'contact'],
                ['label' => 'Help', 'route' => 'help'],
            ],
            'help' => [
                'heading' => 'Need help with Wear Fusion?',
                'paragraph' => 'Whether you need styling guidance, account support, or product feedback, our team is ready to assist.',
                'email' => 'support@wearfusion.example',
                'phone' => '+1 (555) 014-2101',
                'description' => 'Use this page for general help requests and support inquiries. The contact page remains focused on demos and sales support.',
            ],
            'footerText' => 'Get support from Wear Fusion and keep your fashion shopping moving forward.',
        ]);
    }
}
