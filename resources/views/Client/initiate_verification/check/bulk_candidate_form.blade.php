<div class="row">
    <div class="col-md-3 ">
        <div class="mb-3">
            <label class="form-label" for="name">Download Sample CSV:
            </label>
            <br/>
            <a href="{{url('/')}}/uploads/sample_file/candidate_upload_sample.csv" class="btn btn-sm btn-primary ">Download Sample CSV</a>


        </div>
    </div>
    <div class="col-md-4 ">
        <div class="mb-3">
            <label class="form-label" for="name">Upload Bulk Candidate CSV:
                <a  data-toggle="tooltip" id="customTooltip" data-placement="top" data-bs-original-title="" title="">
                    <i class="fas fa-info-circle"></i>
                </a>
            </label>
            <input type="file" id="upload_bulk_candidate" name="upload_bulk_candidate" class="form-control"   accept=".csv" >

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">Location : <span class="text-danger">*</span>
            </label>
            <select class="form-control" name="locations" id="locations" required>
                <option value="">--Select Location</option>
                @foreach($ClientLocation as $row)
                <option value="{{$row->id}}">{{$row->location_name}}</option>
                @endforeach

            </select>
        </div>
    </div>
    <div class="col-md-1 ">
        <div class="mb-3">
            <label class="form-label" for="name">Upload:
            </label>
            <a href="javascript:;" class="btn btn-sm btn-success" id="upload_button">Upload</a>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card w-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="card-title fw-semibold">Candidate List</h4>
                        <p class="card-subtitle">Registered Candidate history</p>
                    </div>
                    <div class="dropdown">
                        <select class="form-control" name="candidate_status" id="candidate_status">
                            <option value="">--All--</option>
                            <option value="0">Active</option>
                            <option value="1">Error</option>
                            <option value="2">Validation Error</option>
                            <option value="3">Already Exits</option>
                        </select>
                    </div>
                </div>
                <div class="card mt-4 mb-0 shadow-none">
                    <div class="table-responsive" style="overflow-x: auto;
                         overflow-y: auto;">
                        <table class="table mb-0 align-middle text-nowrap" id="candidate_datatable">
                            <thead>
                                <tr>

                                    <th>Name</th>
                                    <th>Father Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Client Ref</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Date Of Joining</th>
                                    <th>Remark</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-dark " id="load_bulk_upload_candidate">


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">

    @if($multiple_case_with_upload_document == 2)
    <div class="col-md-4 ">
        <div class="mb-3">
            <label class="form-label" for="name">Document Upload :
            </label>
            <input type="file" id="document_upload" name="document_upload" class="form-control"  >

        </div>
    </div>
    @endif

</div>