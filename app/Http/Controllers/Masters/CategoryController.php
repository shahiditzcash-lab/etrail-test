<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\CategoryMasters;
use App\Models\ProductTypeMasters;

class CategoryController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

         $data['results'] = ProductTypeMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();


        return view('Category.index', $data);
    }

    public function list(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        if ($request->ajax()) {
            $type = $request->type;

            $draw = $request->draw;
            $row = $request->start ? $request->start : 0;
            $rowperpage = $request->length ? $request->length : 10; // Rows display per page
            $columnIndex = $request->order[0]['column']; // Column index
            $columnName = $request->columns[$columnIndex]['data']; // Column name
            $columnSortOrder = $request->order[0]['dir'] ? $request->order[0]['dir'] : "ASC"; // asc or desc
            $searchValue = $request->search['value']; // Search value

            $order_by_coumn = "";
            if (!empty($columnName)) {
                $order_by_coumn = " order by " . $columnName . " " . $columnSortOrder;
            }
            $searchQuery = " where category_masters.status =  1 and category_masters.user_id =$user_id and category_masters.company_id =$company_id ";

            if (!empty($searchValue)) {
                $searchQuery .= " and ";
                $searchQuery .= " ( `category_masters`.`category_name` like '%" . $searchValue . "%' ";
                $searchQuery .= " OR  product_type_masters.product_type_name like '%" . $searchValue . "%' ";
                $searchQuery .= " )";
            }
            $sql = " select category_masters.*,product_type_masters.product_type_name "
                    . " from `category_masters` join product_type_masters on product_type_masters.id = category_masters.product_type_id "
                    . $searchQuery . "  "
                    . $order_by_coumn . " limit " . $row . "," . $rowperpage;

            $data = DB::connection()->select($sql);

            $totalRecords = 0;

            ## Total number of records with filtering
            $sql = " select count(*)  as allcount  "
                    . " from `category_masters`  join product_type_masters on product_type_masters.id = category_masters.product_type_id  "
                    . " $searchQuery ";

            $totalRecordwithFilter = collect(DB::connection()->select($sql))->first();
            $totalRecordwithFilter = $totalRecordwithFilter->allcount;

            return array(
                "draw" => intval($draw),
                "iTotalRecords" => $totalRecords,
                "iTotalDisplayRecords" => $totalRecordwithFilter,
                "aaData" => $data
            );
        }
    }

    public function save(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $category_name = $request->category_name;
        $product_type_id = $request->product_type_id;
        $edit_id = $request->edit_id;

        $checkExits = CategoryMasters::where('user_id', $user_id)
                ->where('company_id', $company_id)
                ->where('category_name', $category_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The product type you entered already exists");
        }

        if (!empty($edit_id)) {
            $dataObject = CategoryMasters::find($edit_id);
        } else {
            $dataObject = new CategoryMasters();
        }
        $dataObject->user_id = $user_id;
        $dataObject->company_id = $company_id;
        $dataObject->product_type_id = $product_type_id;
        $dataObject->category_name = $category_name;
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function delete(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $id = $request->id;

        CategoryMasters::where('user_id', $user_id)->where('company_id', $company_id)->where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
