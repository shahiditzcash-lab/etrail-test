<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\CategoryMasters;
use App\Models\ProductTypeMasters;
use App\Models\Products;

class ProductsController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware('auth:admin');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index() {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        $data['ProductTypeMasters'] = ProductTypeMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        $data['CategoryMasters'] = CategoryMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();

        return view('Product.index', $data);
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
            $searchQuery = " where products.status =  1 and products.user_id =$user_id and products.company_id =$company_id ";

            if (!empty($searchValue)) {
                $searchQuery .= " and ";
                $searchQuery .= " ( `products`.`category_name` like '%" . $searchValue . "%' ";
                $searchQuery .= " OR  product_type_masters.product_type_name like '%" . $searchValue . "%' ";
                $searchQuery .= " )";
            }
            $sql = " select products.*,product_type_masters.product_type_name "
                    . " from `products` join product_type_masters on product_type_masters.id = products.product_type_id "
                    . $searchQuery . "  "
                    . $order_by_coumn . " limit " . $row . "," . $rowperpage;

            $data = DB::connection()->select($sql);

            $totalRecords = 0;

            ## Total number of records with filtering
            $sql = " select count(*)  as allcount  "
                    . " from `products`  join product_type_masters on product_type_masters.id = products.product_type_id  "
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

    public function edit(Request $request) {
        $id = $request->id;
        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        $data['ProductsDetails'] = Products::where('user_id', $user_id)
                ->where('company_id', $company_id)
                ->where('id', $id)
                ->first();
        if (empty($data['ProductsDetails'])) {
            return redirect('/products');
        }
        $data['ProductTypeMasters'] = ProductTypeMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        $data['CategoryMasters'] = CategoryMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();

        return view('Product.edit', $data);
    }
    public function add(Request $request) {
        $id = $request->id;
        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        $data['ProductsDetails'] =  [];
        $data['ProductTypeMasters'] = ProductTypeMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();
        $data['CategoryMasters'] = CategoryMasters::where('user_id', $user_id)->where('company_id', $company_id)->orderBy('id', 'desc')->get();

        return view('Product.edit', $data);
    }

    public function save(Request $request) {


        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $product_name = $request->product_name;
        $category_master_id = $request->category_master_id;
        $product_type_id = $request->product_type_id;
        $packing_material = $request->packing_material;
        $weight = $request->weight;
        $cost_price = $request->cost_price;
        $selling_price = $request->selling_price;

        $edit_id = $request->edit_id;

        $checkExits = Products::where('user_id', $user_id)
                ->where('company_id', $company_id)
                ->where('product_name', $product_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The product you entered already exists");
        }

        if (!empty($edit_id)) {
            $dataObject = Products::find($edit_id);
        } else {
            $dataObject = new Products();
            $dataObject->user_id = $user_id;
            $dataObject->company_id = $company_id;
        }

        $dataObject->product_type_id = $product_type_id;
        $dataObject->category_master_id = $category_master_id;
        $dataObject->product_name = $product_name;
        $dataObject->packing_material = $packing_material;
        $dataObject->weight = $weight;
        $dataObject->cost_price = $cost_price;
        $dataObject->selling_price = $selling_price;
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function delete(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $id = $request->id;

        Products::where('user_id', $user_id)->where('company_id', $company_id)->where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
