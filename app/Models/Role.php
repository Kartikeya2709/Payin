<?php

namespace App\Models;

use Illuminate\Contracts\Session\Session;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Role extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'user_roles';
    public static function getRole($id) {
        return self::find($id);
    }
    public static function rolePermissions() {
        // Use Auth::user() instead of Auth::getUser() for better Laravel compatibility
        $loggedInUser = Auth::user();
        
        // Check if user is authenticated
        if (!$loggedInUser) {
            return [];
        }
        
        // Check if user has a role
        if (empty($loggedInUser->role)) {
            return [];
        }
        
        // Find the role and get permissions
        $role = self::find($loggedInUser->role);
        if (!$role || empty($role->access_and_pemissions)) {
            return [];
        }
        
        // Set active menu if not set
        if (!Session()->has('active_menu')) {
            Session()->put('active_menu', 'backend');
        }
        
        // Handle menu highlighting based on current URL
        $slug = str_replace(url('')."/", '', url()->current());
        $getSlug = RolePermission::where('slag', $slug)->first();
        
        if ($getSlug) {
            Session()->put('active_menu', $getSlug->slag);
        }
        
        // Return permissions as array keys
        $permissions = json_decode($role->access_and_pemissions, true);
        return is_array($permissions) ? array_keys($permissions) : [];
    }
    public static function getMenus() {
        $parent_menu = RolePermission::whereNull('parent_id')->where('is_visible', 1)->get();
        foreach($parent_menu as $level1) {
            $menu = array();
            $menu = array_merge($menu, $level1->toArray());
            //check its child element
            $sub_menus = RolePermission::where('parent_id', $level1->id)->where('is_visible', 1)->get();
            $sun_menu['child'] = array();
            if($sub_menus->isNotEmpty()) {
                foreach($sub_menus as $level2) {
                    $sun_menu['child'][$level2->id] = $level2->toArray();
                    //check its child element
                    $sub_menu2 = RolePermission::where('parent_id', $level2->id)->where('is_visible', 1)->get();
                    if($sub_menu2->isNotEmpty()) {
                        foreach($sub_menu2 as $level3) {
                            $sun_menu['child'][$level2->id]['child'][$level3->id] = $level3->toArray();
                        }
                    }
                }
                $menu = array_merge($menu, $sun_menu);
            }
            $menus[$level1->id] = $menu;
        }
        return $menus;
    }
    public static function getAccessAndPermissions() {
        $parent_menu = DB::table('role_permission')->whereNull('parent_id')->get();
        foreach($parent_menu as $level1) {
            $menu = array();
            $menu = array_merge($menu, (array)$level1);
            //check its child element
            $sub_menus = DB::table('role_permission')->where('parent_id', $level1->id)->get();
            $sun_menu['child'] = array();
            if($sub_menus->isNotEmpty()) {
                foreach($sub_menus as $level2) {
                    $sun_menu['child'][$level2->id] = (array)$level2;
                    //check its child element
                    $sub_menu2 = DB::table('role_permission')->where('parent_id', $level2->id)->get();
                    if($sub_menu2->isNotEmpty()) {
                        foreach($sub_menu2 as $level3) {
                            $sun_menu['child'][$level2->id]['child'][$level3->id] = (array)$level3;
                        }
                    }
                }
                $menu = array_merge($menu, $sun_menu);
            }
            $menus[$level1->id] = $menu;
        }
        return $menus;
    }

}
