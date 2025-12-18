@extends('layouts.admin')
@section('content')

    @include('partials.backend.admin-breadcrum')

    <!-- Main content -->
    <div id="orders" class="content" >
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between p-0 ">
                            <ul class="nav nav-pills p-2">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->query('status') == null && request()->routeIs('admin.orders.index') ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null]) }}">
                                        All {{ ucfirst( request()->segment(2) ) }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body table-responsive">
                            <table id="order-data-table" class="table table-striped table-hover datatable">
                                <thead class="text-center">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Patch Type</th>
                                        <th>Coverage</th>
                                        <th>Quantity</th>
                                        <th>Backing</th>
                                        <th>Border Type</th>
                                        <th>Thread Type</th>
                                        <th>Design Name</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody" class="text-center"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
       </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>

@endsection
@section('scripts')
    @parent
    <script>
        $( document ).ready(function() {

            const url = ('{{route('admin.orders.get', ['status' => request()->query('status') ?? '' ] )}}').replace('&amp;', '&');

            $('#order-data-table').DataTable( {
                "serverSide" : false,
                "processing" : true,
                'language': {
                    'loadingRecords': '&nbsp;',
                    'processing': 'Loading...'
                },
                "pageLength": 10,
                 "order": [[0, "desc"]],
                "ajax"       : {
                    "headers"    : {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    'url' : url,
                     'dataSrc': function(json) {
                        // Log the received data to the console
                        console.log(json);

                        // Return the data for DataTables to display
                        return json.data;
                    }
                },
                "columns"   : [
                    {
                        "data": "id",
                        "render": function (data, type, row) {
                            var html =  '<a href="'+('{{route('admin.orders.show', ':id')}}').replace(':id', data)+'">';
                                html += '<strong>#'+ data +'</strong>';
                                html += '</a>';
                            return html;
                        }
                    },
                    {
                        "data": "patch_type",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "coverage",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "quantity",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "backing",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "border_type",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "thread_type",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                     {
                        "data": "design_name",
                        "class" : "text-left",
                        "render": function (data, type, row) {
                            return data;
                        }
                    },
                    {
                        "data": "user",
                        "render": function (data, type, row) {
                            return data && data.name ? data.name : "N/A";
                        }
                    },

                    {
                        "data": "status",
                        "render": function (data, type, row) {
                            return '<span class="badge '+data.css_class+'">'+data.name+'</span>';
                        }
                    },
                ],
                "columnDefs": [
                    { "width": "20%", "targets": 1 }
                ]
            });


            $(function() {
                let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

                $.extend(true, $.fn.dataTable.defaults, {
                    orderCellsTop: true,
                });

                $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e) {
                    $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
                });
            })
        });
    </script>
@endsection
