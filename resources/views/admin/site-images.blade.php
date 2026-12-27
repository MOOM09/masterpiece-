@extends('admin.layout', ['section' => 'dashboard'])
@section('content')
<h1>Site images</h1>
<p>Replace an existing site image without changing its original reference.</p>
@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
@foreach($images as $image)
<section style="padding:16px;border-bottom:1px solid #ddd">
    <img src="{{ \App\Support\SiteImage::url($image->key) }}" alt="" loading="lazy" style="width:160px;height:100px;object-fit:contain">
    <p style="overflow-wrap:anywhere">{{ $image->key }}</p>
    <form method="POST" action="{{ route('admin.site-images.update', $image->id) }}" enctype="multipart/form-data">
        @csrf
        <label for="image-{{ $image->id }}">Replacement image (max 5 MB)</label>
        <input id="image-{{ $image->id }}" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
        <button type="submit">Replace image</button>
    </form>
</section>
@endforeach
@include('public.partials.pagination',['paginator'=>$images])
@endsection
