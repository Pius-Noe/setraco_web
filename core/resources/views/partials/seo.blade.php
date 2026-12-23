@php
$socialImageSize = explode('x', getFileSize('seo'));
$merged = [];

if ($seo) {
    $merged = (array) json_decode(json_encode($seo), true);
    $merged['image'] = getImage(getFilePath('seo') . '/' . ($seo->image ?? ''), getFileSize('seo'));
}

if (isset($seoContents) && is_array($seoContents) && count($seoContents)) {
    if (!empty($seoContents['image_size'])) {
        $socialImageSize = explode('x', $seoContents['image_size']);
    }
    $merged = array_merge($merged, $seoContents);
}

$seoContents = count($merged) ? (object) $merged : null;
$seoBag = $seoContents ? get_object_vars($seoContents) : [];
$keywords = !empty($seoBag['keywords']) ? (array) $seoBag['keywords'] : [];
$pageMetaTitle = $general->sitename(__($pageTitle ?? ''));
$ogTitle = isset($seoBag['social_title']) ? __($seoBag['social_title']) : $pageMetaTitle;
$rawOgDescription = $seoBag['social_description']
    ?? $seoBag['meta_description']
    ?? $seoBag['description']
    ?? '';
$rawMetaDescription = $seoBag['meta_description']
    ?? $seoBag['description']
    ?? $rawOgDescription;
$ogDescription = __($rawOgDescription);
$metaDescription = __($rawMetaDescription);
$seoImage = $seoBag['image'] ?? '';
$ogLocale = str_starts_with(app()->getLocale(), 'fr') ? 'fr_BI' : 'en_US';
@endphp

<meta name="title" content="{{ $pageMetaTitle }}">
<link rel="canonical" href="{{ url()->current() }}">
<link type="image/x-icon" href="{{ getImage(getFilePath('logoIcon') . '/favicon.png') }}" rel="shortcut icon">
<link href="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" rel="apple-touch-icon">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="{{ $pageMetaTitle }}">

@if ($seoContents)
    <meta name="description" content="{{ $metaDescription }}">
    @if (count($keywords))
        <meta name="keywords" content="{{ implode(',', $keywords) }}">
    @endif

    <meta itemprop="name" content="{{ $pageMetaTitle }}">
    <meta itemprop="description" content="{{ $metaDescription }}">
    <meta itemprop="image" content="{{ $seoImage }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $general->site_name }}">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:type" content="{{ @pathinfo(parse_url($seoImage, PHP_URL_PATH) ?? '')['extension'] ?? 'png' }}">
    <meta property="og:image:width" content="{{ $socialImageSize[0] ?? '1180' }}">
    <meta property="og:image:height" content="{{ $socialImageSize[1] ?? '600' }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
@endif
