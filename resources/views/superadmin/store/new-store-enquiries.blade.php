@include('superadmin.layouts.header')
<div class="container-fluid mt-3">
    <div class="row">
            <div class="col-12">
            <div class="card">
                <div class="card-body ps-0 pe-0">
                    <div class="table-responsive app-scroll app-datatable-default project-table">
                        <table class="display table-bottom-border app-data-table table-box-hover"
                                id="projectTable">
                            <thead>
                            <tr>
                                <th>
                                    <label class="check-box">
                                        <input id="select-all" type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </th>
                                <th>Images</th>
                                <th>Details</th>
                                <th>Date</th>
                                <th>Store Create</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                                <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                                <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                                <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                                <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                                <tr>
                                <td>
                                    <label class="check-box">
                                        <input type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </td>
                                <td>
                                    <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                            <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2 mb-1">
                                            <img alt="" class="img-fluid"
                                                src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        
                                    
                                </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+918955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">gooZXxzxzgle@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        
                                        <p class="sub-text"><b> Business </b>- shop</p>
                                        <p class="sub-text"><b> GST</b> - WDDA</p>
                                        <p class="sub-text"><b>PAN Number</b>- ADDD</p>
                                        <p class="sub-text"><b>City</b> - ZXzxxz</p>
                                        <p class="sub-text"><b> State</b>- Rajasthan</p>
                                        <p class="sub-text"><b>Instagram</b> -Zxxz</p>
                                        <p class="sub-text"><b> Facebook</b> -ADSD</p>
                                        <p class="sub-text"><b>Color Theme</b> - N/A</p>
                                        <p class="sub-text"><b>Domain Name </b>- N/A </p>
                                        <p class="sub-text"> <b>Address</b> - Zxxxz</p>
                                    </div>
                                </td>
                                    <td class="text-success f-w-500">Dec 07, 2024</td>
                                <td>
                                    <a href="#" class="badge bg-primary">Create Store</a>
                                </td>
                                <td><span class="badge bg-warning">Inprogress</span></td>
                                
                                
                                <td>
                                    <button class="btn btn-danger icon-btn b-r-4 delete-btn"
                                            type="button">
                                        <i class="iconoir-trash"></i>
                                    </button>
                                    <!-- <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button> -->
                                </td>
                            </tr>
                            
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


<div aria-hidden="true" class="modal fade" id="apiDeleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <!-- <img alt="" class="img-fluid" src="../assets/images/icons/delete-icon.png"> -->
                        <div class="text-center">
                            <h4 class="text-danger f-w-600">Are You Sure?</h4>
                            <p class="text-secondary f-s-16">You won't Delete this!</p>
                        </div>

                        <div class="text-center mt-3">
                            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">
                                Close
                            </button>
                            <button class="btn btn-primary" id="confirmDelete" type="button">Yes, Delete
                                it
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@include('superadmin.layouts.footer')
          