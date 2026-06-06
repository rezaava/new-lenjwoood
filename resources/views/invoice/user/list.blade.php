@extends('layout.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
    کاربران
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
                                    <th scope="col">شناسه</th>
                                    <th scope="col">نام</th>
                                    <th scope="col">موبایل</th>
                                    <th scope="col">توضیح</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($users as $key=>$item)
                                <tr
                                @if($item->show==1) class="bg-success" @else   class="bg-warning" @endif                              >
                                    <td>{{$item->id}}</td>
                                    <td>{{$item->name}} {{$item->family}}</td>
                                    <td>{{$item->mobile}} </td>
                                    <td>{{$item->explain}} </td>
                                    <td>
                                    <a
                                    class="btn btn-info"
                                    href="/show/{{$item->id}}">
                                         @if($item->show==1) 
                                         غیر فعال کردن
                                         @else
                                         فعال کردن
                                         @endif
                                    </a>
                                    </td>
                                   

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
