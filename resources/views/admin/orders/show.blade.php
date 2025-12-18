@extends('layouts.admin')
@section('content')

    @include('partials.backend.admin-breadcrum')

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title"> Order Summary </h3>
                            <span class="float-sm-right">
                                <strong>Status:</strong>

                                @switch($order->status_id)
                                    @case(1)
                                        <span class="badge {{$order->status->css_class}}">{{$order->status->name}}</span>
                                        @break
                                    @case(2)
                                        <span class="badge {{$order->status->css_class}}">{{$order->status->name}}</span>
                                        @break
                                    @case(3)
                                        <span class="badge {{$order->status->css_class}}">{{$order->status->name}}</span>
                                        @break
                                    @default
                                        <span class="badge badge-default"> Default </span>
                                @endswitch

                            </span>
                        </div>
                        <div class="card-body">

                            <dl class="row text-muted mb-0">
                                <dt class="col-sm-3 text-right mb-0">Customer Name:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->user->name ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Email:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->user->email ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Phone:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->phone ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Patch Type:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->patch_type ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Border Type:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->border_type ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Thread Type:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->thread_type ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Backing Type:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->backing ?? '-'}}</dd>
                                
                                <dt class="col-sm-3 text-right mb-0">Unit:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->unit ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Width:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->width ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Height:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->height ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Coverage:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->coverage ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Quantity:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->quantity ?? '-'}}</dd>
                                <dt class="col-sm-3 text-right mb-0">Delivery:</dt>
                                <dd class="col-sm-9 mb-0">{{$order->delivery ?? '-'}}</dd>
                            
                                <dt class="col-sm-3 text-right mb-0">Date:</dt>
                                <dd class="col-sm-9 mb-0">{{ showDate($order->created_at) }}</dd>
                            </dl>

                            <hr>

                            <dl class="row text-muted mb-0">
                                <dt class="col-sm-3 text-right mb-0">Details:</dt>
                                <dd class="col-sm-9 mb-0">{!! $order->details !!}</dd>
                            </dl>

                        </div>
                    </div>
                    <div class="card card-default" style="display: none;" id="invoice">
                        <div class="card-header">
                            <h3 class="card-title">Generate Invoice</h3>
                        </div>
                        <div class="card-body">
                            <form class="row" method="post" action="{{ route('admin.invoice', $order->id) }}">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $order->user_id }}">
                                <div class="col-lg-12">
                                    <label for="staticEmail2" class="visually-hidden">Total Amount</label>
                                </div>
                                <div class="col-lg-8">
                                    <input type="number" name="amount" class="form-control" id="staticEmail2" value="" placeholder="Enter total amount" required>
                                </div>
                                <div class="col-lg-4">
                                    <button type="submit" class="btn btn-primary mb-3">Send Quotation</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @if(!empty($order->invoice->ref_no))
                        <div class="card card-default">
                            <div class="card-header">
                                <h3 class="card-title">Invoices</h3>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>Reference No.</th>
                                            <th>Gateway</th>
                                            <th>Amount</th>
                                            <th>Currency</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <a href="{{route('admin.invoices.show', $order->invoice->ref_no)}}">
                                                    <strong>{{ \Illuminate\Support\Str::limit(strip_tags(@$order->invoice->ref_no), 15) }}</strong>
                                                </a>
                                            </td>
                                            <td>{{ @$order->invoice->gateway }}</td>
                                            <td>{{ addCurrency(@$order->invoice->amount) }}</td>
                                            <td>{{ @$order->invoice->currency ?? '--' }}</td>
                                            <td>{{ showDate(@$order->invoice->created_at) }}</td>
                                            <td>
                                                @switch(@$order->invoice->status_id)
                                                    @case(4)
                                                        <span class="badge {{$order->invoice->status->css_class}}">{{@$order->invoice->status->name}}</span>
                                                        @break
                                                    @case(5)
                                                        <span class="badge {{$order->invoice->status->css_class}}">{{@$order->invoice->status->name}}</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-default"> Default </span>
                                                @endswitch
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
    
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-3">

                    {{-- <div class="card card-dark">
                        <div class="card-header">
                            <h3 class="card-title">Profile</h3>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li>{{ auth()->user()->name }}</li>
                                <li>{{ auth()->user()->email }}</li>
                                
                                <li></li>
                            </ul>
                        </div>
                    </div> --}}

                    <div class="card card-dark">
                        <div class="card-header">
                            <h3 class="card-title">Attachments</h3>
                        </div>
                        <div class="card-body">
                            <div style="margin-left: 10px">
                                <div><strong>files</strong>
                                    <br> 

                                 {{-- @dd($files)    --}}
                               @if ($files)
                                    {{-- @dd(true) --}}
                                    @foreach ( $files as $file )
                                <a href="{{ asset('storage/'.$file->file_path) }}"  target="_blank">{{ trim($file->file_path,'uploads/') }}</a>      
                                <br>
                                <br>
                                @endforeach      
                                    
                                @else
                                <p>No files Attached</p>
                                @endif   
                                </div>
                               
                            </div>
                        </div>
                    </div>
                    @if(empty($order->invoice->ref_no))
                        <div class="card card-dark">
                            <button class="btn btn-primary py-2" onclick="showForm()">Generate Invoice</button>      
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /.content -->
    <script>
        function showForm() {
            var invoiceDiv = document.getElementById("invoice");
            invoiceDiv.style.display = "block";
            invoiceDiv.scrollIntoView({ behavior: "smooth" });
        }
    </script>
@endsection
