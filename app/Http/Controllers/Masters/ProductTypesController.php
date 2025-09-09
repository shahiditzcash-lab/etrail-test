<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\ProductTypeMasters;

class ProductTypesController extends Controller {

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

        return view('ProductTypes.index', $data);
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
            $searchQuery = " where status =  1 and user_id =$user_id and company_id =$company_id ";

            if (!empty($searchValue)) {
                $searchQuery .= " and ";
                $searchQuery .= " ( `product_type_masters`.`product_type_name` like '%" . $searchValue . "%' ";
                $searchQuery .= " )";
            }
            $sql = " select * "
                    . " from `product_type_masters` "
                    . $searchQuery . "  "
                    . $order_by_coumn . " limit " . $row . "," . $rowperpage;

            $data = DB::connection()->select($sql);

            $totalRecords = 0;

            ## Total number of records with filtering
            $sql = " select count(*)  as allcount  "
                    . " from `product_type_masters` "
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
        $product_type_name = $request->product_type_name;
        $edit_id = $request->edit_id;

        $checkExits = ProductTypeMasters::where('user_id', $user_id)
                ->where('company_id', $company_id)
                ->where('product_type_name', $product_type_name)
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
            $dataObject = ProductTypeMasters::find($edit_id);
        } else {
            $dataObject = new ProductTypeMasters();
        }
        $dataObject->user_id = $user_id;
        $dataObject->company_id = $company_id;
        $dataObject->product_type_name = $product_type_name;
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function delete(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $id = $request->id;

        ProductTypeMasters::where('user_id', $user_id)->where('company_id', $company_id)->where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
