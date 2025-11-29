
@include('superadmin.layouts.header')
<div class="container-fluid mt-3">
    <div class="row">
            <div class="col-12">
            <div class="card  main-switch main-switch-color switch-unchecked switch_border">
                <div class="card-body ps-0 pe-0">
                    <div class="table-responsive app-scroll app-datatable-default project-table">
                        <table class="display table-bottom-border app-data-table table-box-hover"
                                id="allstore">
                            <thead>
                            <tr>
                                <th>
                                    <label class="check-box">
                                        <input id="select-all" type="checkbox">
                                        <span class="checkmark outline-light ms-2"></span>
                                    </label>
                                </th>
                                <th>Store ID</th>
                                <th>Store Details</th>                                
                                <th>Payment Option</th>
                                <th>Store Status</th>
                                <th>Settings</th>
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
                                <td><p class="sub-text"><b>Store ID : 78 </b> </p>
                                    <p><b>Current Plan</b>: 7-Days Free Trial</p>
                                
                            <a href="#" class="badge bg-primary">Create Store</a>
                            </td>
                                <td class="text-dark f-w-500">

                                        <div class="d-flex justify-content-left align-items-center">
                                        <div class="h-30 w-30 d-flex-center b-r-50 overflow-hidden me-2">
                                            <img alt="" class="img-fluid"
                                                    src="{{ asset('assets/images/14.png') }}">
                                        </div>
                                        <div>
                                            <h6 class="f-s-15 mb-0">Full Name</h6>
                                            <p class="text-secondary f-s-13 mb-0">+91 8955303094</p>
                                            <p class="text-secondary f-s-13 mb-0">Sanwariya@gmail.com</p>
                                        </div>
                                    </div>
                                    <div class="sen_details" style="padding: 10px;">
                                        <p class="sub-text"><b>Store Name :</b> Sanwariya mobile shop</p>
                                        
                                        <p class="sub-text"><b>Contact Phone :</b> +91 9461277522</p>
                                        <p class="sub-text"><b> Contact Email :</b> sunilvishnoi1129@gmail.com</p>
                                        <p class="sub-text"><b>Sub Domain :</b> sanwariyamobile</p>
                                        <p class="sub-text"><b>Domain :</b> sanwariyamobile.in</p>

                                        
                                    </div>
                                </td>
                                    <td>
                                    <div class="switch-dark switch-unchecked-dark switch-border-dark my-3">
                                        <input checked class="toggle m-3" id="pyop" type="checkbox">
                                        <label for="pyop">&nbsp;</label>
                                    </div>
                                </td>
                                    <td>
                                    <div class="switch-dark switch-unchecked-dark switch-border-dark my-3">
                                        <input  class="toggle m-3" id="sett" type="checkbox">
                                        <label for="sett">&nbsp;</label>
                                    </div>
                                </td>
                                
                                <!-- <td><span class="badge bg-warning">Inprogress</span></td> -->
                                
                                <td><a href="#" data-bs-target="#Settings" data-bs-toggle="modal" class="badge bg-primary">Settings</a></td>
                                <td>
                                    <button class="btn btn-primary icon-btn b-r-4 "
                                            type="button">
                                        <i class="iconoir-eye"></i>
                                    </button>
                                    <button class="btn btn-success icon-btn b-r-4"
                                            data-bs-target="#editCardModal"
                                            data-bs-toggle="modal"
                                            type="button">
                                        <i class="iconoir-edit"></i>
                                    </button>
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




<div aria-hidden="true" aria-labelledby="Settings" class="modal fade"
        id="Settings"
        tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h1 class="modal-title fs-5 text-white" id="editCardModalLabel">Store Settings</h1>
                <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"
                        type="button"></button>
            </div>
            <div class="modal-body">
                <div class="ticket-form">
                    <label class="check-box">
                                <input type="checkbox">
                                <span class="checkmark outline-light ms-2">Payment Option</span>
                            </label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-light-secondary" data-bs-dismiss="modal" type="button">
                    Close
                </button>
                <button class="btn btn-light-primary" data-bs-dismiss="modal" type="button">Save
                    changes
                </button>
            </div>

        </div>
    </div>
</div>
@include('superadmin.layouts.footer')
          