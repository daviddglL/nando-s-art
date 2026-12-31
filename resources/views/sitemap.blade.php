{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('landing') }}</loc></url>
    <url><loc>{{ route('galeria') }}</loc></url>
    <url><loc>{{ route('clases') }}</loc></url>
    <url><loc>{{ route('sorteo') }}</loc></url>
@foreach ($paginas as $pagina)
    <url><loc>{{ $pagina->url() }}</loc></url>
@endforeach
@foreach ($obras as $obra)
    <url>
        <loc>{{ $obra->url() }}</loc>
@if ($obra->modificada())
        <lastmod>{{ date(DATE_ATOM, $obra->modificada()) }}</lastmod>
@endif
    </url>
@endforeach
</urlset>
