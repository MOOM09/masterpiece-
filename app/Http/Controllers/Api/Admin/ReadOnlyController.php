<?php

namespace App\Http\Controllers\Api\Admin;

abstract class ReadOnlyController extends BaseCrudController
{
    public function store(\Illuminate\Http\Request $request)
    {
        abort(405);
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        abort(405);
    }

    public function destroy($id)
    {
        abort(405);
    }
}