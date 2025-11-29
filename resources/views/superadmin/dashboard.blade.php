@include('superadmin.layouts.header')
<div class="container-fluid mt-3">
    <div class="row">
        <div class="col-sm-6 col-lg-4 col-xxl-2 order--1-lg">
            <div class="row">
                <div class="col-12">
                    <div class="card orders-provided-card">
                        <div class="card-body">
                            <i class="ph-bold  ph-circle circle-bg-img"></i>
                            <div>
                                <p class="f-s-18 f-w-600 text-dark txt-ellipsis-1">📈 Total Users </p>
                                <h2 class="text-secondary-dark mb-0">2.36k</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card bg-primary-300 product-sold-card">
                        <div class="card-body">
                            <div>
                                <h5 class="text-primary-dark f-w-600">Total Amount</h5>
                                <p class="text-dark f-w-600 mb-0 mt-2 txt-ellipsis-1"><i
                                        class="iconoir-calendar f-s-16 align-text-top me-2"></i>Oct 1 -
                                    Oct 15, 2024</p>
                            </div>
                            <div class="my-4">
                                <h4 class="text-primary-dark">2,450</h4>
                            </div>
                            <div class="custom-progress-container">
                                <div class="progress-bar productive"></div>
                                <div class="progress-bar middle"></div>
                                <div class="progress-bar idle"></div>
                            </div>
                            

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-4 col-xxl-2 order--1-lg">
            <div class="row">
                <div class="col-12">
                    <div class="card bg-danger-300 product-sold-card">
                        <div class="card-body">
                            <div>
                                <h5 class="text-danger-dark f-w-600 ">Total Appointment</h5>
                                <div id="productSold"></div>
                            </div>
                            <div>
                                <h4>6.56k</h4>
                                <p class="mb-0 text-dark f-w-500 txt-ellipsis-1">Last Week<span
                                        class="badge bg-white-300 text-danger-dark ms-2">-45%</span>
                                </p>
                            </div>
                            <a class="bg-danger h-35 w-35 d-flex-center b-r-50 product-sold-icon"
                                href="orders_details.html">
                                <i class="iconoir-arrow-right f-w-600 f-s-18 animate__pulse animate__fadeOutRight  animate__infinite animate__slower"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card product-store-card">
                        <div class="card-body">
                            <i class="ph-bold  ph-circle circle-bg-img"></i>
                            <div>
                                <p class="text-success f-s-18 f-w-600 txt-ellipsis-1">📝 Total Store
                                    </p>
                                <h2 class="text-success-dark mb-0">6,876</h2>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7 col-lg-5">
            <div class="card">
                <div class="card-body p-0">
                    <div>
                        <div id="productOverview"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 col-lg-4 col-xxl-3 order--1-lg">
            <div class="card order-detail-card">
                <div class="pt-3">
                    <h5 class="pa-s-20">Recent appointments</h5>
                </div>
                <div class="card-body">
                    <ul class="order-content-list">
                        <li class="bg-success-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-success-dark f-w-600 mb-0"> 📦#P98056745</h6>
                                <span class="badge text-light-success me-2">Completed</span>
                            </div>
                            <div>
                                <p class="text-success mb-0 txt-ellipsis-2"> Appointment with [Name] Has Been Successfully Completed.
                                    October 10, 2024. </p>
                            </div>
                        </li>
                        <li class="bg-info-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-info-dark f-w-600 mb-0"> 📦#78JY45672</h6>
                                <span class="badge text-light-info me-2">Rescheduled</span>
                            </div>
                            <div>
                                <p class="text-info mb-0 txt-ellipsis-2">Appointment with [Name] Has Been Rescheduled. December 3, 2024.</p>
                            </div>
                        </li>
                        <li class="bg-
                        <li class="bg-danger-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-danger-dark f-w-600 mb-0"> 📦#84O5L6715</h6>
                                <span class="badge text-light-danger me-2"> Canceled</span>
                            </div>
                            <div>
                                <p class="text-danger-dark f-w-600 mb-0 txt-ellipsis-1">Appointment with [Name] Has Been Canceled.</p>
                                <p class="text-danger mb-0 txt-ellipsis-1"><span class="f-w-600">Date Ordered</span>:
                                    October 14, 2024</p>
                            </div>
                        </li>
                        <li class="bg-success-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-success-dark f-w-600 mb-0"> 📦#P98056745</h6>
                                <span class="badge text-light-success me-2">Completed</span>
                            </div>
                            <div>
                                <p class="text-success mb-0 txt-ellipsis-2"> Appointment with [Name] Has Been Successfully Completed.
                                    October 10, 2024. </p>
                            </div>
                        </li>
                        <li class="bg-info-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-info-dark f-w-600 mb-0"> 📦#78JY45672</h6>
                                <span class="badge text-light-info me-2">Rescheduled</span>
                            </div>
                            <div>
                                <p class="text-info mb-0 txt-ellipsis-2">Appointment with [Name] Has Been Rescheduled. December 3, 2024.</p>
                            </div>
                        </li>
                        <li class="bg-danger-300">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="text-danger-dark f-w-600 mb-0"> 📦#45QRT9823</h6>
                                <span class="badge text-light-danger me-2">Canceled</span>
                            </div>
                            <div>
                                <p class="text-danger-dark f-w-600 mb-0 txt-ellipsis-1">Appointment with [Name] Has Been Canceled.</p>
                                <p class="text-danger mb-0 txt-ellipsis-1"><span class="f-w-600">Date Ordered</span>:
                                    November 28, 2024</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-xxl-6">
            <div class="p-3">
                <h5>Top 10 Agents List </h5>
            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive app-scroll">
                        <table class="table align-middle top-products-table mb-0">
                            <thead>
                            <tr>
                                <th scope="col">Agent Name</th>
                                <th scope="col">Appointment</th>
                                <th scope="col">Sales</th>
                                <th scope="col">Rating</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <h6 class="mb-0">Aarav Sharma</h6>
                                    </div>
                                </td>
                                <td><span class="badge text-light-success f-s-12 f-w-700">250</span>
                                </td>
                                <td class="f-w-600 text-dark">Rs 5,000</td>
                                <td class="text-warning-dark f-w-600"><i
                                        class="iconoir-star-solid text-warning me-1"></i>4.8
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Rohan Kumar</h6>
                                </td>
                                <td><span class="badge text-light-success f-s-12 f-w-700">210</span>
                                </td>
                                <td class="f-w-600 text-dark">Rs  5,000</td>
                                <td class="text-warning-dark f-w-600"><i
                                        class="iconoir-star-solid text-warning me-1"></i>4
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Priya Patel</h6>
                                </td>
                                <td><span class="badge text-light-primary f-s-12 f-w-700">190</span>
                                </td>
                                <td class="f-w-600 text-dark">Rs  4,200</td>
                                <td class="text-warning-dark f-w-600"><i
                                        class="iconoir-star-solid text-warning me-1"></i>4.5
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Ananya Gupta</h6>
                                </td>
                                <td><span class="badge text-light-danger f-s-12 f-w-700">175</span></td>
                                <td class="f-w-600 text-dark">Rs 3,800</td>
                                <td class="text-warning-dark f-w-600"><i
                                        class="iconoir-star-solid text-warning me-1"></i>4.9
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 col-xxl-6">
            <div class="p-3">
                <h5>Lates 10 Users List </h5>
            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive app-scroll">
                        <table class="table align-middle top-products-table mb-0">
                            <thead>
                            <tr>
                                <th scope="col">Users Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Mobile</th>
                                <th scope="col">Store Name</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <h6 class="mb-0">Vikram Singh</h6>
                                    </div>
                                </td>
                                <td>Vikram@gmail.com
                                </td>
                                <td class="f-w-600 text-dark">+91 9876543210</td>
                                    <td class="text-warning-dark f-w-600">Sparsh
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Neha Verma</h6>
                                </td>
                                <td>Neha@gmail.com
                                </td>
                                <td class="f-w-600 text-dark">+91 9876543210</td>
                                <td class="text-warning-dark f-w-600">Sparsh
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Karan Desai</h6>
                                </td>
                                <td>Karan@gmail.com
                                </td>
                                <td class="f-w-600 text-dark">+91 9876543210</td>
                                <td class="text-warning-dark f-w-600">Sparsh
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <h6 class="mb-0">Simran Kaur</h6>
                                </td>
                                <td>simran@gmail.com</td>
                                <td class="f-w-600 text-dark">+91 9876543210</td>
                                <td class="text-warning-dark f-w-600">Sparsh
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

@include('superadmin.layouts.footer')
          