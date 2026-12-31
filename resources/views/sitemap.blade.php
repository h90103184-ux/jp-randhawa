{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach (['home', 'properties.index', 'contact'] as $name)
<url><loc>{{ route($name) }}</loc></url>
@endforeach
@foreach ($properties as $property)
<url><loc>{{ route('properties.show', $property) }}</loc><lastmod>{{ $property->updated_at->toDateString() }}</lastmod>@foreach ($property->images as $image)<image:image><image:loc>{{ $image->url }}</image:loc></image:image>@endforeach</url>
@endforeach
</urlset>
