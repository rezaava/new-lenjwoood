@extends('layout.master')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex justify-content-between align-items-center">
                ثبت کاربر جدید
            </div>
            <form class="" action="/UserAdd" method="get" id="invoice">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="mobile">شماره تماس</label>
                        <input name="mobile" type="text" class="form-control" id="mobile" placeholder="شماره تماس" value=""
                            autofocus >
                        @error('mobile')
                            <small style="color: red;">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
                <button class="btn " type="submit" style="background-color: #249720; color: white;    border: none;">اضافه
                    کردن </button>
            </form>
        </div>
    </div>

@endsection