@extends('admin.layout')
@section('content')
<div class="page-heading"><div><span class="eyebrow">MANAGEMENT</span><h1 id="page-title">{{ $label }}</h1><p>View and manage records in this section.</p></div><button class="primary" id="add-record" hidden>+ Add new</button></div>
<div id="notice" role="status"></div>
<section class="panel"><form id="filters" class="toolbar"><label class="search-field"><span>Search</span><input id="search" type="search" placeholder="Search records…" maxlength="200"></label><div id="filter-fields" class="filter-fields"></div><button class="primary" type="submit">Apply</button><button id="reset" class="secondary" type="button">Reset</button></form><div class="table-wrap"><table><thead id="table-head"></thead><tbody id="table-body"><tr><td>Loading…</td></tr></tbody></table></div><div class="pagination"><span id="page-info"></span><div><button id="previous" class="secondary">Previous</button> <button id="next" class="secondary">Next</button></div></div></section>
<dialog id="record-dialog"><div class="dialog-head"><h2 id="dialog-title"></h2><button id="close-dialog" class="secondary" type="button" aria-label="Close">×</button></div><div id="dialog-body"></div></dialog>
@endsection
