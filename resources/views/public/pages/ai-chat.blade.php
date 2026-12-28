@include('ai.workspace', [
    'scope' => 'tourist',
    'heading' => __('Nashmi · Visit Jordan AI'),
    'subtitle' => __('Your Jordan travel companion'),
    'welcome' => __('Where would you like to go?'),
    'backUrl' => route('home'), 'backLabel' => __('Visit Jordan'),
    'sendUrl' => route('ai.chat.send'),
    'suggestions' => [__('Plan a trip to Petra'), __('What can I do with 200 JOD?'), __('Suggest hotels in Amman')],
])
