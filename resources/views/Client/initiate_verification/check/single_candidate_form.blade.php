
<div class="row">
    <div class="col-md-12 mb-3">
        <h5 class="mb-1 badge  bg-secondary-subtle text-secondary" style="padding: 10px 10px 10px 10px;font-size:20px;">
            General Info
        </h5>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">User Title : <span class="text-danger">*</span>
            </label>
            <select class="form-control" name="candidate_title" id="candidate_title" >
                <option value="Mr.">Mr.</option>
                <option value="Mrs.">Mrs.</option>
                <option value="Miss.">Miss.</option>
            </select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="email">Candidate Name <span class="text-danger">*</span></label>
            <input type="text" id="candidate_name" name="candidate_name" class="form-control required" placeholder="Candidate Name" required maxlength="30">
        </div>
    </div>
    <!--/span-->
    <div class="col-md-4">
        <div class="mb-3 "> <!--has-danger-->
            <label class="form-label">Candidate Mobile <span class="text-danger">*</span></label>
            <input type="text" id="candidate_mobile_number" name="candidate_mobile_number" class="form-control number_allowed_only" placeholder="Ex:XXXXXXXXX" required maxlength="10">

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3 "> <!--has-danger-->
            <label class="form-label">Candidate Email <span class="text-danger">*</span></label>
            <input type="email" id="candidate_email" name="candidate_email" class="form-control" placeholder="Ex:xyz@xy.com" required>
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

    @if($single_case_with_upload_document == 1)
    <div class="col-md-4 ">
        <div class="mb-3">
            <label class="form-label" for="name">Document Upload :
            </label>
            <input type="file" id="document_upload" name="document_upload" class="form-control"  >

        </div>
    </div>
    @endif
</div>
<hr/>
<div class="row">
    <div class="col-md-12 mb-3">
        <h5 class="mb-1 badge  bg-secondary-subtle text-secondary" style="padding: 10px 10px 10px 10px;font-size:20px;">
            Optional Info
        </h5>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">Date Of Joining :
            </label>
            <input type="date" id="date_of_joining" name="date_of_joining" class="form-control"  >

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">EmployeeId / RefId :
            </label>
            <input type="text" id="employee_id" name="employee_id" class="form-control" >

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">Department :
            </label>
            <input type="text" id="department" name="department" class="form-control" >

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">Designation :
            </label>
            <input type="text" id="designation" name="designation" class="form-control" >

        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label" for="name">Remark :
            </label>
            <input type="text" id="remark" name="remark" class="form-control" >
        </div>
    </div>
</div>