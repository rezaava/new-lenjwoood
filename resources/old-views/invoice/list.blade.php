@extends('layout.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
                لیست فاکتورها
            </div>

            <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">ترتیب جدید به قدیم</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">شناسه</th>
                                    <th scope="col">مشتری</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($invoices as $key=>$item)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>{{$item->id}}</td>
                                    <td>{{$item->fullname}}</td>
                                    <td><a class="btn btn-info" href="/invoice/show/{{$item->id}}">مشاهده فاکتور</a></td>

                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            </div>

        </div>
    </div>

@endsection
