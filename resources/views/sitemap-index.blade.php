@verbatim
    <?xml version="1.0" encoding="UTF-8"?>
@endverbatim
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @if ($totalPages > 0)
        @for ($page = 1; $page <= $totalPages; $page++)
            <sitemap>
                <loc>{{ url('/sitemap-posts-' . $page . '.xml') }}</loc>
            </sitemap>
        @endfor
    @endif
</sitemapindex>
