@extends('Backend.AdminLayout.main')
@section('centerContent')
    <!-- begin app-main -->
    <div class="app-main" id="main">
        <!-- begin container-fluid -->
        <div class="container-fluid">
            <!-- begin row -->
            <div class="row">
                <div class="col-md-12 m-b-30">
                    <!-- begin page title -->
                    <div class="d-block d-lg-flex flex-nowrap align-items-center">
                        <div class="page-title mr-4 pr-4 border-right">
                            <h1>COntact info</h1>
                        </div>
                        <div class="breadcrumb-bar align-items-center">
                            <nav>
                                <ol class="breadcrumb p-0 m-b-0">
                                    <li class="breadcrumb-item">
                                        <a href="index.html"><i class="ti ti-home"></i></a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        Dashboard
                                    </li>
                                    <li class="breadcrumb-item active text-primary" aria-current="page">Default</li>
                                </ol>
                            </nav>
                        </div>
                        <div class="ml-auto d-flex align-items-center secondary-menu text-center">
                            <a href="javascript:void(0);" class="tooltip-wrapper" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="Todo list">
                                <i class="fe fe-edit btn btn-icon text-primary"></i>
                            </a>
                            <a href="javascript:void(0);" class="tooltip-wrapper" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="Projects">
                                <i class="fa fa-lightbulb-o btn btn-icon text-success"></i>
                            </a>
                            <a href="javascript:void(0);" class="tooltip-wrapper" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="Task">
                                <i class="fa fa-check btn btn-icon text-warning"></i>
                            </a>
                            <a href="javascript:void(0);" class="tooltip-wrapper" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="Calendar">
                                <i class="fa fa-calendar-o btn btn-icon text-cyan"></i>
                            </a>
                            <a href="javascript:void(0);" class="tooltip-wrapper" data-toggle="tooltip" data-placement="top"
                                title="" data-original-title="Analytics">
                                <i class="fa fa-bar-chart-o btn btn-icon text-danger"></i>
                            </a>
                        </div>
                    </div>
                    <!-- end page title -->
                </div>
            </div>

            <!-- begin row -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-statistics">
                        <div class="row no-gutters">
                            <div class="col-xxl-3 col-lg-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Subject</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($contacts as $item)
                                            <tr>
                                                <td>{{ $item->id }}</td>
                                                <td>{{ $item->name }}</td>
                                              <td>{{ $item->email }}</td>
                                                <td>{{ $item->subject }}</td>
                                                <td>{{ $item->Message }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5">No messages found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- end row -->
            <!-- event Modal -->
            <div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="verticalCenterTitle"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="verticalCenterTitle">Add New Event</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-group">
                                    <label for="modelemail">Event Name</label>
                                    <input type="email" class="form-control" id="modelemail">
                                </div>
                                <div class="form-group">
                                    <label>Choose Event Color</label>
                                    <select class="form-control">
                                        <option>Primary</option>
                                        <option>Warning</option>
                                        <option>Success</option>
                                        <option>Danger</option>
                                    </select>
                                </div>

                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end container-fluid -->
    </div>
    <!-- end app-main -->
@endsection
