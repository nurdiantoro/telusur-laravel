@verbatim
    <?xml version="1.0" encoding="UTF-8"?>
@endverbatim
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($posts as $post)
        <url>
            <loc>{{ url('/' . $post->category->slug . '/' . $post->slug) }}</loc>
            @if ($post->updated_at)
                <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
