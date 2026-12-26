@php
    $siteImageCss = [
        'admin/petra.jpg' => '--vj-admin-petra',
        'images/bole.webp' => '--vj-image-af546c6a66c0944d',
        'images/dead.webp' => '--vj-image-830ecec8c2a4a2f7',
        'images/petra.webp' => '--vj-image-4075227651ff499c',
        'images/royal.webp' => '--vj-image-f9bf6ec5c16ad410',
        'visit-jordan/landingPageImage/bole.png' => '--vj-image-2ad194efd32bc6f4',
        'visit-jordan/landingPageImage/petra.png' => '--vj-image-d8519460eecca1c1',
        'visit-jordan/landingPageImage/royal.png' => '--vj-image-463f249f91f082c3',
        'visit-jordan/pages/about/aboutImage/historyImage/historyAinGhazal.jpg' => '--vj-image-28974af4b22ac76f',
        'visit-jordan/pages/about/aboutImage/historyImage/historyAmmon.jpg' => '--vj-image-25008a42c6215a3e',
        'visit-jordan/pages/about/aboutImage/historyImage/historyBread.jpg' => '--vj-image-9640d1844be25c55',
        'visit-jordan/pages/about/aboutImage/historyImage/historyDesertCastles.jpg' => '--vj-image-5177395889347e83',
        'visit-jordan/pages/about/aboutImage/historyImage/historyIndependence.jpg' => '--vj-image-97755b493df568b7',
        'visit-jordan/pages/about/aboutImage/historyImage/historyJerash.jpg' => '--vj-image-fae228aa2e4b3005',
        'visit-jordan/pages/about/aboutImage/historyImage/historyKarakCastle.jpg' => '--vj-image-ba568e392e27b06b',
        'visit-jordan/pages/about/aboutImage/historyImage/historyOttoman.jpg' => '--vj-image-0da6d51ca5a5c748',
        'visit-jordan/pages/about/aboutImage/historyImage/historyPetra.jpg' => '--vj-image-bf780bb4f74c586a',
        'visit-jordan/pages/currencyConverter/imageCurrencyConverter/navPhoto.png' => '--vj-image-01e462863764c102',
        'visit-jordan/pages/plan/planImage/gettingAround/navBar.png' => '--vj-image-5eaf4cd1cda31eea',
        'visit-jordan/pages/plan/planImage/gettingAround/royal.png' => '--vj-image-763e09018b4281ca',
        'visit-jordan/pages/plan/planImage/gettingHere/aliaAirPort.png' => '--vj-image-6afa2dc6c90c1ae0',
        'visit-jordan/pages/plan/planImage/guides/Guide.png' => '--vj-image-c6113fb6a1244242',
    ];
@endphp
<style>
:root {
@foreach ($siteImageCss as $key => $variable)
    {!! $variable !!}: url({!! json_encode(\App\Support\SiteImage::url($key), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!});
@endforeach
}
</style>
