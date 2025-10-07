<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\CategoryMasters;
use App\Models\CasePackage;
use App\Models\CaseCheckMasters;
use App\Models\CasePackageAccess;

class CasePackageController extends Controller {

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

        $data = [];
        return view('CasePackage.index', $data);
    }

    public function add(Request $request) {


        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

//        if (empty($request->id)) {
//            return redirect('/');
//        }
//        $id = decrypt_data($request->id);
//        if (empty($id)) {
//            return redirect('/');
//        }
        $results = CasePackage::orderBy('id', 'desc')->first();
        $data['results'] = [];

        $case_package_id = !empty($results->id) ? $results->id : 0;

        $CaseCheckMasters = CaseCheckMasters::select(
                        'case_check_masters.*',
                        DB::raw('0 as price'),
                        DB::raw('0 as is_checked')
                )->orderByDesc('price')->get();

        $grouped = [];
        foreach ($CaseCheckMasters as $item) {
            $catId = $item['category_name'];
            $grouped[$catId][] = $item;
        }

        $data['CaseCheckMasters'] = $grouped;
        return view('CasePackage.edit', $data);
    }

    public function edit(Request $request) {


        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        if (empty($request->id)) {
            return redirect('/');
        }
        $id = decrypt_data($request->id);
        if (empty($id)) {
            return redirect('/');
        }
        $results = CasePackage::where('id', $id)->orderBy('id', 'desc')->first();
        $data['results'] = $results;

        $case_package_id = !empty($results->id) ? $results->id : 0;

        $CaseCheckMasters = CaseCheckMasters::leftJoin('case_package_access', function ($join) use ($case_package_id) {
                    $join->on('case_package_access.case_check_masters_id', '=', 'case_check_masters.id')
                    ->where('case_package_access.case_package_id', $case_package_id);
                })
                ->select(
                        'case_check_masters.*',
                        'case_package_access.price',
                        'case_package_access.is_checked'
                )
                ->orderByDesc('case_package_access.price')
                ->get();

        $grouped = [];
        foreach ($CaseCheckMasters as $item) {
            $catId = $item['category_name'];
            $grouped[$catId][] = $item;
        }

        $data['CaseCheckMasters'] = $grouped;
        return view('CasePackage.edit', $data);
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
            $columnSortOrder = $request->order[0]['dir'] ? $request->order[0]['dir'] : "DESC"; // asc or desc
            $searchValue = $request->search['value']; // Search value

            $order_by_coumn = "";
            if (!empty($columnName)) {
                $order_by_coumn = " order by " . $columnName . " " . $columnSortOrder;
            }
            $searchQuery = " where   case_package.id != 0   ";

            if (!empty($searchValue)) {
                $searchQuery .= " and ";
                $searchQuery .= " ( `case_package`.`case_package_name` like '%" . $searchValue . "%' ";
                $searchQuery .= " OR  case_package.complete_price like '%" . $searchValue . "%' ";
                $searchQuery .= " )";
            }
            $sql = " select case_package.* "
                    . " from `case_package`   "
                    . $searchQuery . "  "
                    . $order_by_coumn . " limit " . $row . "," . $rowperpage;

            $data = DB::connection()->select($sql);

            foreach ($data as $row) {
                $row->encrypt_id = encrypt_data($row->id);
            }


            $totalRecords = 0;

            ## Total number of records with filtering
            $sql = " select count(*)  as allcount  "
                    . " from `case_package`     "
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
        $complete_price = $request->complete_price;
        $case_package_name = $request->case_package_name;
        $status = $request->status;
        $edit_id = $request->edit_id;



        $checkExits = CasePackage::where('case_package_name', $case_package_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Name you entered already exists");
        }

        if (!empty($edit_id)) {
            $dataObject = CasePackage::find($edit_id);
        } else {
            $dataObject = new CasePackage();
        }

        $dataObject->case_package_name = $case_package_name;
        $dataObject->complete_price = $complete_price;
        $dataObject->status = $status;

        $dataObject->save();

        $case_check_ids = $request->case_check_ids;
        $completed_price = $request->completed_price;

        $edit_id = $dataObject->id;

        $CasePackageAccess = CasePackageAccess::where('case_package_id', $edit_id)->delete();

        foreach ($case_check_ids as $key => $value) {
            if (!empty($value)) {
                $CasePackageAccess = new CasePackageAccess();
                $CasePackageAccess->case_package_id = $edit_id;
                $CasePackageAccess->case_check_masters_id = $value;
                $CasePackageAccess->price = $completed_price[$value];
                $CasePackageAccess->is_checked = 1;
                $CasePackageAccess->save();
            }
        }

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function delete(Request $request) {

        $user_id = Auth::user()->id;
        $company_id = Auth::user()->company_id;
        $id = $request->id;

        CasePackage::where('id', $id)->delete();
        CasePackageAccess::where('case_package_id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
