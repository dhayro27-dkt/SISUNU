<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function getDataEnable()
    {
        $permissions = Permission::get();
        $data = [];

        foreach($permissions as $p){
            $data[] = [
                'id' => $p->id,
                'name' => $p->name,
                'description' => $p->description,
                'selected' => false,
            ];
        }

        return response()->json($data, 200);
    }
}
