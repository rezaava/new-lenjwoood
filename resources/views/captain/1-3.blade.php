@extends('layout.master')

@section('li')

<li>
  <a @if (Route::is('bank')) class="active" @endif href="#" style="color: blue;">کابینت</a>
</li>

<li>
  <a href="/project">اسم پروژه انتخاب شده</a>
</li>


@endsection

@section('content')
<style>
  .card {
    width: 30%;

    border: none;

    margin: 10px;
    margin-top: 3rem;
    margin-right: 2rem;
  }

  p {
    text-align: right;
    color: blue;
  }

  .btn {
    height: 50px;
    width: 100%;
    background-color: #3f4cc8;
    color: #fff;
  }
</style>

<div class="card bg-transparent">
  <p> اندازه گیری</p>
  <a href="/measurement"><button class="btn"> ثبت درخواست جدید +</button></a>
</div>

@endsection