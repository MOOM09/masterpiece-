@extends('admin.layout')
@section('content')
<div class="page-heading"><div><span class="eyebrow">{{ __('MANAGEMENT') }}</span><h1 id="page-title">{{ __($label) }}</h1><p>{{ __('View and manage records in this section.') }}</p></div><button class="primary" id="add-record" hidden>{{ __('+ Add new') }}</button></div>
<div id="notice" role="status"></div>
<section class="panel"><form id="filters" class="toolbar"><label class="search-field"><span>{{ __('Search') }}</span><input id="search" type="search" placeholder="{{ __('Search records…') }}" maxlength="200"></label><div id="filter-fields" class="filter-fields"></div><button class="primary" type="submit">{{ __('Apply') }}</button><button id="reset" class="secondary" type="button">{{ __('Reset') }}</button></form><div class="table-wrap"><table><thead id="table-head"></thead><tbody id="table-body"><tr><td>{{ __('Loading…') }}</td></tr></tbody></table></div><div class="pagination"><span id="page-info"></span><div><button id="previous" class="secondary">{{ __('Previous') }}</button> <button id="next" class="secondary">{{ __('Next') }}</button></div></div></section>
<dialog id="record-dialog"><div class="dialog-head"><h2 id="dialog-title"></h2><button id="close-dialog" class="secondary" type="button" aria-label="{{ __('Close') }}">×</button></div><div id="dialog-body"></div></dialog>
@endsection
