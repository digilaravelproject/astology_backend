@props([
    'html' => '',
    'formattedHtml' => null,
    'class' => '',
])

@php
    $displayHtml = $formattedHtml !== null
        ? (string) $formattedHtml
        : app(\App\Services\RichContentService::class)->formatForDisplay((string) $html, false)['html'];
@endphp

@once
<style>
    .sp-article-prose {
        font-size: 15.5px;
        line-height: 1.6;
        color: #2b2113;
        overflow-wrap: anywhere;
    }
    .dark .sp-article-prose { color: rgba(254, 243, 199, 0.9); }
    @media (min-width: 640px) {
        .sp-article-prose { font-size: 16px; }
    }
    .sp-article-prose h1 {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.22;
        letter-spacing: -0.015em;
        margin: 1.9rem 0 0.7rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h1 { color: #ffffff; }
    @media (min-width: 640px) {
        .sp-article-prose h1 { font-size: 30px; }
    }
    .sp-article-prose h2 {
        font-size: 22px;
        font-weight: 600;
        line-height: 1.25;
        letter-spacing: -0.01em;
        margin: 1.75rem 0 0.65rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h2 { color: #ffffff; }
    @media (min-width: 640px) {
        .sp-article-prose h2 { font-size: 26px; }
    }
    .sp-article-prose h3 {
        font-size: 18px;
        font-weight: 600;
        line-height: 1.3;
        margin: 1.35rem 0 0.5rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h3 { color: #fef3c7; }
    @media (min-width: 640px) {
        .sp-article-prose h3 { font-size: 20px; }
    }
    .sp-article-prose h4 {
        font-size: 16.5px;
        font-weight: 600;
        line-height: 1.35;
        margin: 1.2rem 0 0.45rem;
        color: #1a1208;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h4 { color: #fef3c7; }
    @media (min-width: 640px) {
        .sp-article-prose h4 { font-size: 18px; }
    }
    .sp-article-prose h5 {
        font-size: 15.5px;
        font-weight: 600;
        line-height: 1.4;
        margin: 1.05rem 0 0.4rem;
        color: #2b2113;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h5 { color: #fde68a; }
    .sp-article-prose h6 {
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin: 0.95rem 0 0.35rem;
        color: #6b5a42;
        scroll-margin-top: 100px;
    }
    .dark .sp-article-prose h6 { color: #d1a167; }
    .sp-article-prose p { margin: 0 0 0.75rem; }
    .sp-article-prose div { margin: 0 0 0.35rem; }
    .sp-article-prose div:empty { min-height: 0.35rem; margin-bottom: 0; }
    .sp-article-prose ul, .sp-article-prose ol { margin: 0 0 1.25rem; padding-left: 1.5rem; }
    .sp-article-prose ul { list-style: disc; }
    .sp-article-prose ol { list-style: decimal; }
    .sp-article-prose li { margin-bottom: 0.5rem; }
    .sp-article-prose li::marker { color: #C46A0A; font-weight: 600; }
    .sp-article-prose a { color: #C46A0A; text-decoration: underline; text-underline-offset: 3px; }
    .dark .sp-article-prose a { color: #D1A167; }
    .sp-article-prose img {
        display: block;
        max-width: 100%;
        height: auto;
        margin: 1.5rem auto;
        border-radius: 14px;
        border: 1px solid rgba(26,18,8,0.08);
    }
    .sp-article-prose figure { margin: 1.5rem auto; text-align: center; }
    .sp-article-prose figure img { margin: 0 auto; width: 100%; }
    .sp-article-prose figcaption { font-size: 13px; color: #6b5a42; text-align: center; margin-top: 8px; }
    .sp-article-prose .sp-img-sm { width: 35%; max-width: 100%; }
    .sp-article-prose .sp-img-md { width: 55%; max-width: 100%; }
    .sp-article-prose .sp-img-lg { width: 80%; max-width: 100%; }
    .sp-article-prose .sp-img-full { width: 100%; }
    .sp-article-prose .sp-align-left { margin: 1.25rem auto 1.25rem 0; }
    .sp-article-prose .sp-align-center { margin: 1.5rem auto; }
    .sp-article-prose .sp-align-right { margin: 1.25rem 0 1.25rem auto; }
    @media (max-width: 639px) {
        .sp-article-prose .sp-img-sm,
        .sp-article-prose .sp-img-md,
        .sp-article-prose .sp-img-lg,
        .sp-article-prose .sp-img-full { width: 100% !important; margin-left: auto !important; margin-right: auto !important; }
    }
    .sp-table-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 1.5rem 0;
        border-radius: 14px;
        border: 1px solid rgba(26, 18, 8, 0.12);
        background: #ffffff;
    }
    .dark .sp-table-scroll {
        border-color: rgba(209, 161, 103, 0.25);
        background: #220f18;
    }
    .sp-article-prose table {
        width: 100%;
        border-collapse: collapse;
        min-width: 420px;
        font-size: 14.5px;
        line-height: 1.5;
        margin: 0;
    }
    .sp-article-prose thead th,
    .sp-article-prose th {
        background: #fdf6ec;
        color: #1a1208;
        font-weight: 600;
        text-align: left;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(26, 18, 8, 0.12);
        border-right: 1px solid rgba(26, 18, 8, 0.08);
    }
    .sp-article-prose td {
        padding: 11px 16px;
        border-bottom: 1px solid rgba(26, 18, 8, 0.08);
        border-right: 1px solid rgba(26, 18, 8, 0.06);
        vertical-align: top;
        color: #2b2113;
    }
    .sp-article-prose th:last-child,
    .sp-article-prose td:last-child { border-right: none; }
    .sp-article-prose tbody tr:last-child td { border-bottom: none; }
    .sp-article-prose tbody tr:nth-child(even) td { background: rgba(253, 246, 236, 0.45); }
    .dark .sp-article-prose th { background: rgba(209, 161, 103, 0.15); color: #fef3c7; border-color: rgba(209, 161, 103, 0.2); }
    .dark .sp-article-prose td { color: rgba(254, 243, 199, 0.9); border-color: rgba(255, 255, 255, 0.08); }
    .dark .sp-article-prose tbody tr:nth-child(even) td { background: rgba(255, 255, 255, 0.03); }
    .sp-quick-answer-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0.75rem 0 0.4rem;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(196, 106, 10, 0.12);
        color: #9a4f04;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .dark .sp-quick-answer-label { background: rgba(209, 161, 103, 0.2); color: #fde68a; }
    .sp-article-prose blockquote {
        margin: 1.5rem 0;
        padding: 1rem 1.25rem;
        border-left: 3px solid #D1A167;
        background: rgba(209, 161, 103, 0.08);
        border-radius: 0 12px 12px 0;
    }
</style>
@endonce

<div class="sp-article-prose {{ $class }}">
    {!! $displayHtml !!}
</div>
