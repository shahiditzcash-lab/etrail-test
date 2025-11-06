<div class="row">
    <div class="col-lg-12">
        <h4>Check</h4>
        <hr>
    </div>

    @foreach($CaseCheckMasters as $key=>$value)

    <div class="col-md-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-header text-bg-primary">
                <h4 class="mb-0 text-white card-title">{{ucfirst($key)}}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($value as $row)
                    <?php
                     $price = !empty($row->price) ? $row->price : 0;
                     $prices = !empty($row->prices) ? $row->prices : 0;
                    $is_checked = !empty($row->is_checked) ? $row->is_checked : 0;
                    $is_display = '';
                    $checkbox_class_name = 'input-group-text';
                    if(in_array($row->category_name, ['Reference','Employment','Education'])){
                        $is_display = '';
                    }else{
                        $prices =$price= 0;
                        $is_display = 'display:none';
                        $checkbox_class_name = '';
                    }

                    $case_check_name = $row->case_check_name;
$limit = 35;

if (strlen($case_check_name) > $limit) {
    $limitedString = substr($case_check_name, 0, $limit) . '...';
} else {
    $limitedString = $case_check_name;
}


                    ?>
                    <div class="col-lg-4">
                        <label class="form-label" title="{{ucfirst($row->case_check_name)}}">
                            {{ucfirst($limitedString)}}
                        </label>
                        <div class="bg-primary-subtle text-primary badge"  style="float:right;">
                        <p class="fs-3 fw-semibold mb-0">₹ {{$prices}}</p>
                      </div>

                        <div class="input-group mb-2">
                            <div class="{{$checkbox_class_name}}">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="case_check_ids[]"  id="checkbox{{$row->id}}" value="{{$row->id}}"
                                           @if($is_checked == 1) checked @endif
                                           >
                                    <label class="form-check-label" for="checkbox{{$row->id}}"></label>
                                </div>
                            </div>
                            <input type="text" class="form-control number_allowed_only" name="completed_price[{{$row->id}}]"  value="{{$price}}" aria-label="Text input with checkbox" style="{{$is_display}}">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!--                                        -->
    @endforeach



</div>