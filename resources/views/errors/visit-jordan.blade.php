@php
$messages = [
'en' => [400=>'Invalid request',401=>'Sign in required',403=>'Access denied',404=>'Page not found',405=>'Method not allowed',410=>'This page or offer has expired',419=>'Your session has expired',422=>'Invalid information',429=>'Too many requests',500=>'Something went wrong',502=>'Service temporarily unavailable',503=>'Service temporarily unavailable',504=>'Service temporarily unavailable'],
'ar' => [400=>'طلب غير صالح',401=>'يرجى تسجيل الدخول',403=>'ليس لديك صلاحية الوصول',404=>'الصفحة غير موجودة',405=>'طريقة الطلب غير مسموحة',410=>'انتهت صلاحية الصفحة أو العرض',419=>'انتهت صلاحية الجلسة',422=>'البيانات غير صالحة',429=>'طلبات كثيرة، حاول لاحقاً',500=>'حدث خطأ غير متوقع',502=>'الخدمة غير متاحة مؤقتاً',503=>'الخدمة غير متاحة مؤقتاً',504=>'الخدمة غير متاحة مؤقتاً'],
'fr' => [400=>'Requête invalide',401=>'Connexion requise',403=>'Accès refusé',404=>'Page introuvable',405=>'Méthode non autorisée',410=>'Cette page ou offre a expiré',419=>'Votre session a expiré',422=>'Informations invalides',429=>'Trop de requêtes',500=>'Une erreur est survenue',502=>'Service temporairement indisponible',503=>'Service temporairement indisponible',504=>'Service temporairement indisponible'],
];
$copy = [
'en'=>['Visit Jordan','Return home','Search hotels again','This hotel offer is no longer valid. Search again for current prices and availability.','Please try again later or return to the homepage.'],
'ar'=>['زور الأردن','العودة للرئيسية','البحث عن الفنادق مجدداً','انتهت صلاحية عرض الفندق. ابحث مجدداً للحصول على الأسعار والتوفر الحاليين.','يرجى المحاولة لاحقاً أو العودة إلى الصفحة الرئيسية.'],
'fr'=>['Visit Jordan','Retour à l’accueil','Rechercher des hôtels','Cette offre a expiré. Relancez la recherche pour vérifier les tarifs et disponibilités.','Réessayez plus tard ou revenez à l’accueil.'],
][$locale];
$title = $messages[$locale][$status] ?? $messages[$locale][500];
@endphp
<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $title }} | {{ $copy[0] }}</title>
<link rel="stylesheet" href="{{ asset('css/visit-errors.css') }}">
</head>
<body>
<main class="vj-error">
<header>{{ $copy[0] }}</header>
<div class="vj-error-code">{{ $status }}</div>
<h1>{{ $title }}</h1>
<p>{{ $hotelOffer ? $copy[3] : $copy[4] }}</p>
<div class="vj-error-actions">
@if($hotelOffer)
<a href="{{ url('/hotels') }}">{{ $copy[2] }}</a>
@endif
<a href="{{ url('/') }}">{{ $copy[1] }}</a>
</div>
</main>
</body>
</html>
