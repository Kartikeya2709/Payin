<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class Setting extends Controller
{
    public function slags(Request $request) {
        if($request->has('search_key')) {
            $slags = DB::table('role_permission')->where('name', 'LIKE', '%'.$request->get('search_key').'%')
                ->orWhere('slag', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $slags = DB::table('role_permission')->paginate(10);
        }
        $slag_list = DB::table('role_permission')->where('is_visible', 1)->get();

        return view('backend.master.settings.slag', compact('slags', 'slag_list'));
    }
    public function add_slag(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'slag' => 'required|string|max:50',
            'icon' => 'nullable|string|max:50',
            'parent' => 'nullable|numeric',
            'is_visible' => 'required|numeric',
            'sort_order' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $status = DB::table('role_permission')->insert(
                [
                    'name' => $request->get('name'),
                    'slag' => $request->get('slag'),
                    'icon' => $request->get('icon'),
                    'parent_id' => $request->get('parent'),
                    'is_visible' => $request->get('is_visible'),
                    'sort_order' => $request->get('sort_order')
                ]
            );
            return back()->with('success', "Slag saved successfully");
        } catch(\Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_slag(Request $request, $slag_id) {
        try {
            if($request->method() == "GET") {
                $slag_data = DB::table('role_permission')->find($slag_id);
                $slag_list = DB::table('role_permission')->where('is_visible', 1)->whereNot('id', $slag_id)->get();
                if(!$slag_data) {
                    throw new \Exception("Slag Details not found");
                }
                $render_html = '<form action="'.url('backend/master/setting/slag/edit').'/'.$slag_id.'" class="pt-0 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="validate" method="post">
                        '.csrf_field().'
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="'.$slag_data->name.'" placeholder="Name" required>
                        </div>
                        <div class="mb-3">
                            <label for="slag" class="form-label">Slag</label>
                            <input type="text" name="slag" id="slag" class="form-control" value="'.$slag_data->slag.'" placeholder="Slag" required>
                        </div>
                        <div class="mb-3">
                            <label for="icon" class="form-label">Icon</label>
                            <input type="text" name="icon" id="icon" class="form-control" value="'.$slag_data->icon.'" placeholder="Icon" required>
                        </div>
                        <div class="mb-3">
                            <label for="parent" class="form-label">Parent</label>
                            <select name="parent" id="parent" class="form-select">
                            <option value="">Select Parent</option>';
                                foreach($slag_list as $list) {
                                    $render_html .= '<option value="'.$list->id.'" '.(($slag_data->parent_id == $list->id) ? 'selected' : '' ).'>'.$list->name.' ('.$list->slag.')</option>';
                                }
                            $render_html .= '</select>
                        </div>
                        <div class="mb-3">
                            <label for="is_visible" class="form-label">Is Visible</label>
                            <select name="is_visible" id="is_visible" class="form-select" required>
                                <option value="1" '.(($slag_data->is_visible == '1') ? 'selected' : '' ).'>Visible</option>
                                <option value="0" '.(($slag_data->is_visible == '0') ? 'selected' : '' ).'>Not Visible</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-control" value="'.$slag_data->sort_order.'" placeholder="Sort Order" required>
                        </div>
                        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                    </form>';
                    return $render_html;
            } else {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:50',
                    'slag' => 'required|string|max:50',
                    'icon' => 'nullable|string|max:50',
                    'parent' => 'nullable|numeric',
                    'is_visible' => 'required|numeric',
                    'sort_order' => 'required|numeric'
                ]);
                if ($validator->fails()) {
                    return back()->with([
                        'error' => implode(", ", $validator->errors()->all()),
                    ])->withInput();
                }
                $status = DB::table('role_permission')->where('id', $slag_id)->update(
                    [
                        'name' => $request->get('name'),
                        'slag' => $request->get('slag'),
                        'icon' => $request->get('icon'),
                        'parent_id' => $request->get('parent'),
                        'is_visible' => $request->get('is_visible'),
                        'sort_order' => $request->get('sort_order')
                    ]
                );
                return back()->with('success', "Slag updated successfully");
            }
        } catch(\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function destroy_slag(Request $request, $slag_id) {
        try {
            $status = DB::table('role_permission')->where('id', $slag_id)->update([
                'deleted_at' => Carbon::now()
            ]);
            return back()->with('success', "Slag deleted successfully");
        } catch(\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
