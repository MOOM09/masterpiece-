<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;

abstract class ReadOnlyController extends BaseCrudController
{
    public function store(Request $request)
    {
        abort(405);
    }

    public function update(Request $request, $id)
    {
        abort(405);
    }

    public function destroy($id)
    {
        abort(405);
    }
}
