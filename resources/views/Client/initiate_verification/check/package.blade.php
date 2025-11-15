@foreach($ClientPackagesSelected as $row)
                                <?php
                                $case_package_name = ucfirst($row->case_package_name);
                                $id = $row->id;
                                ?>
                                <div class="col-sm-6 col-lg-4 choose_plan_{{$id}} " >
                                    <div class="card">
                                        <div class="card-body highlight_{{$id}} box_choose_plan">
                                          <!--<span class="fw-bolder text-uppercase fs-2 d-block mb-7">Silver</span>-->
                                            <div class="my-1">
                                                <center>  <img src="{{url('/')}}/uploads/pricing/silver.png" alt="modernize-img" class="img-fluid" width="80" height="80"></center>
                                            </div>
                                            <h4 class="fw-bolder mb-1">{{$case_package_name}}</h4>
                                            <ul class="list-unstyled mt-2">
                                                @if(!empty($row->access))
                                                @foreach($row->access as $row)
                                                <li class="d-flex align-items-center gap-2 py-2">
                                                    <i class="ti ti-check text-primary fs-4"></i>
                                                    <span class="text-dark">{{$row->case_check_name}}</span>
                                                </li>
                                                @endforeach
                                                @endif
                                            </ul>

                                            <a class="btn btn-primary fw-bolder py-6 w-100 text-capitalize mt-3 choose_plan" data-id="{{$id}}">Choose {{$case_package_name}}</a>
                                        </div>
                                    </div>
                                </div>


                                @endforeach